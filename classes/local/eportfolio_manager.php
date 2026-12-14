<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace local_eportfolio\local;

/**
 * Deleting ePortfolios and withdrawing shares.
 *
 * Used by actions.php (page request) and by the external functions (AJAX), so both follow the same rules.
 * The logic is the one of actions.php before it was moved here.
 *
 * @package     local_eportfolio
 * @copyright   2026 weQon UG <support@weqon.net>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class eportfolio_manager {

    /**
     * Get one of the personal ePortfolios of a user.
     *
     * @param int $id id in local_eportfolio
     * @param int $userid owner
     * @return \stdClass
     * @throws \moodle_exception if the entry does not exist or belongs to someone else
     */
    public static function get_own_eportfolio(int $id, int $userid): \stdClass {
        global $DB;

        $eport = $DB->get_record('local_eportfolio', ['id' => $id, 'usermodified' => $userid]);
        if (empty($eport)) {
            throw new \moodle_exception('view:eportfolio:filenotfound', 'local_eportfolio');
        }
        return $eport;
    }

    /**
     * Get one of the shares of a user.
     *
     * @param int $shareid id in local_eportfolio_share
     * @param int $userid owner
     * @return \stdClass
     * @throws \moodle_exception if the share does not exist or belongs to someone else
     */
    public static function get_own_share(int $shareid, int $userid): \stdClass {
        global $DB;

        $share = $DB->get_record('local_eportfolio_share', ['id' => $shareid, 'usermodified' => $userid]);
        if (empty($share)) {
            throw new \moodle_exception('view:eportfolio:filenotfound', 'local_eportfolio');
        }
        return $share;
    }

    /**
     * Number of shares that are removed together with the ePortfolio (shared for viewing and as template).
     *
     * Shares for grading stay in the course.
     *
     * @param int $eportid
     * @return int
     */
    public static function count_removable_shares(int $eportid): int {
        global $DB;

        return $DB->count_records_select('local_eportfolio_share', 'eportid = :eportid AND shareoption <> :grade',
                ['eportid' => $eportid, 'grade' => 'grade']);
    }

    /**
     * Delete one of my ePortfolios including the copies shared for viewing or as template.
     *
     * Copies shared for grading belong to the activity and are kept, only the reference to the original is removed.
     *
     * @param int $id id in local_eportfolio
     * @param int $userid owner
     * @return int number of removed shares
     * @throws \moodle_exception if the entry does not exist, belongs to someone else or could not be deleted
     */
    public static function delete(int $id, int $userid): int {
        global $DB;

        $eport = self::get_own_eportfolio($id, $userid);

        $fs = get_file_storage();
        $removedshares = 0;

        $eportshared = $DB->get_records('local_eportfolio_share', ['eportid' => $eport->id]);

        foreach ($eportshared as $es) {
            if ($es->shareoption === 'grade') {
                // Shared files for grading can only be deleted in the activity by the grading teacher.
                $updatedata = $es;
                $updatedata->fileid = '0';
                $updatedata->eportid = '0';

                $DB->update_record('local_eportfolio_share', $updatedata);
            } else {
                // Delete the shared file from course context. It might be gone already.
                $sharedfile = (!empty($es->fileidcontext)) ? $fs->get_file_by_id($es->fileidcontext) : false;
                if ($sharedfile) {
                    $sharedfile->delete();
                }

                $DB->delete_records('local_eportfolio_share', ['id' => $es->id]);
                $removedshares++;
            }
        }

        // Now delete the main file. It might be gone already, the entry is removed anyway.
        $file = (!empty($eport->fileid)) ? $fs->get_file_by_id($eport->fileid) : false;

        // Keep the name for the event before the file is deleted.
        $filename = (!empty($eport->title)) ? $eport->title : '';

        if ($file) {
            if ($filename === '') {
                $filename = $file->get_filename();
            }

            // If H5P, delete it from the H5P table as well.
            // Note: H5P will create an entry when the file was viewed for the first time.
            $h5pfile = $DB->get_record('h5p', ['pathnamehash' => $file->get_pathnamehash()]);

            if ($h5pfile) {
                $DB->delete_records('h5p', ['id' => $h5pfile->id]);
                // Also delete from files where context = 1, itemid = h5p id component core_h5p, filearea content.
                $fs->delete_area_files('1', 'core_h5p', 'content', $h5pfile->id);
            }

            $file->delete();
        }

        if (!$DB->delete_records('local_eportfolio', ['id' => $eport->id])) {
            throw new \moodle_exception('delete:error', 'local_eportfolio');
        }

        \local_eportfolio\event\eportfolio_deleted::create([
                'objectid' => $eport->fileid,
                'other' => [
                        'description' => get_string('event:eportfolio:deleted', 'local_eportfolio',
                                ['userid' => $userid, 'filename' => $filename, 'itemid' => $eport->fileid]),
                ],
        ])->trigger();

        return $removedshares;
    }

    /**
     * Withdraw one of my shares: the copy in the course is deleted.
     *
     * @param int $shareid id in local_eportfolio_share
     * @param int $userid owner
     * @return void
     * @throws \moodle_exception if the share does not exist, belongs to someone else or could not be deleted
     */
    public static function unshare(int $shareid, int $userid): void {
        global $DB;

        $eport = self::get_own_share($shareid, $userid);

        // The file might be gone already (e.g. the course was deleted), the share entry is removed anyway.
        $fs = get_file_storage();
        $file = (!empty($eport->fileidcontext)) ? $fs->get_file_by_id($eport->fileidcontext) : false;

        // Keep the name for the event before the file is deleted.
        $filename = (!empty($eport->title)) ? $eport->title : '';

        if ($file) {
            if ($filename === '') {
                $filename = $file->get_filename();
            }

            $h5pfile = $DB->get_record('h5p', ['pathnamehash' => $file->get_pathnamehash()]);

            if ($h5pfile) {
                $DB->delete_records('h5p', ['id' => $h5pfile->id]);
            }

            $file->delete();
        }

        if (!$DB->delete_records('local_eportfolio_share', ['id' => $eport->id])) {
            throw new \moodle_exception('undo:error', 'local_eportfolio');
        }

        \local_eportfolio\event\eportfolio_shared::create([
                'objectid' => $eport->fileid,
                'other' => [
                        'description' => get_string('event:eportfolio:undo', 'local_eportfolio',
                                ['userid' => $userid, 'filename' => $filename, 'fileid' => $eport->fileid]),
                ],
        ])->trigger();
    }
}
