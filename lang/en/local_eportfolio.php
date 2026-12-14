<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Plugin strings are defined here.
 *
 * @package     local_eportfolio
 * @category    string
 * @copyright   2024 weQon UG <support@weqon.net>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'ePortfolio';
$string['navbar'] = 'ePortfolio';

$string['actions:header'] = 'Perform action';

// Set db/access - permissions.
$string['eportfolio:view_eport'] = 'View ePortfolio';

$string['error:noguestaccess'] = 'You are logged in as a guest. Guest access is not allowed for this plugin!';
$string['error:missingcapability'] = 'You do not have the necessary capability to access the “eportfolio” plugin!';

$string['error:missingconfig'] = 'Please contact your Moodle administrator.';
$string['error:missingconfig:description'] = 'The ePortfolio has not been fully configured yet. Please follow the installation instructions for the plugin.';
$string['error:missingconfig:gradingteacher'] = 'Role for grading not configured.';
$string['error:missingconfig:studentroles'] = 'Role for students not configured.';
$string['error:missingconfig:h5pcapability'] = 'Capability for H5P not configured.';

// Overview.
$string['overview:header'] = 'ePortfolio - Overview';

$string['overview:shareoption:share'] = 'Shared';
$string['overview:shareoption:grade'] = 'Grading';
$string['overview:shareoption:template'] = 'Template';
$string['overview:helpfaq:title'] = 'Help & FAQ';

$string['navbar:tab:myeportfolios'] = 'My ePortfolios';
$string['navbar:tab:mysharedeportfolios'] = 'My shared ePortfolios';
$string['navbar:tab:mysharedeportfoliosgrade'] = 'My shared ePortfolios for grading';
$string['navbar:tab:sharedeportfolios'] = 'ePortfolios shared with me';
$string['navbar:tab:sharedeportfoliosgrade'] = 'ePortfolios shared for grading';
$string['navbar:tab:sharedtemplates'] = 'ePortfolio templates';

$string['overview:table:actions'] = 'Actions';
$string['overview:table:actions:share'] = 'Share ePortfolio';
$string['overview:table:actions:edit'] = 'Edit file';
$string['overview:table:actions:delete'] = 'Delete file';
$string['overview:table:actions:view'] = 'View file';
$string['overview:table:actions:viewgradeform'] = 'View grading form';
$string['overview:table:actions:undo'] = 'Undo share';
$string['overview:table:actions:undo:template'] = 'Undo file sharing as template';
$string['overview:table:actions:template'] = 'Use template';
$string['overview:table:actions:feedbackfile'] = 'Download feedback file';

$string['overview:table:viewfile'] = 'View file';
$string['overview:table:viewcourse'] = 'View course';
$string['overview:table:viewgradeform'] = 'View grading form';
$string['overview:table:selection'] = 'Select';
$string['overview:table:filename'] = 'Filename';
$string['overview:table:filetimecreated'] = 'Created/Uploaded';
$string['overview:table:filetimemodified'] = 'Last modified';
$string['overview:table:filesize'] = 'Filesize';
$string['overview:table:coursefullname'] = 'Shared in course';
$string['overview:table:instancename'] = 'Course module';
$string['overview:table:sharedby'] = 'Shared by';
$string['overview:table:participants'] = 'Shared with';
$string['overview:table:sharestart'] = 'Shared on';
$string['overview:table:shareend'] = 'Shared until';
$string['overview:table:grading'] = 'Grade';
$string['overview:table:graded'] = 'Graded?';
$string['overview:table:graded:pending'] = 'Pending';
$string['overview:table:graded:done'] = 'Graded with:';
$string['overview:table:istemplate'] = 'This file was uploaded or shared as template for other users.';
$string['overview:table:filedeleted'] = 'You have deleted the ePortfolio from your personal overview.
 The file shared for grading must be permanently deleted in the course.';

$string['overview:table:participants:fullcourse'] = 'Shared with complete course';
$string['overview:table:participants:enrolled'] = 'Participants hidden';
$string['overview:table:participants:courserole'] = 'Course role: ';
$string['overview:table:participants:coursegroup'] = 'Course group: ';
$string['overview:table:participants:anonymous'] = 'Name hidden';

$string['overview:eportfolio:quickstart'] = 'Create new Portfolio';
$string['overview:eportfolio:fileselect'] = 'File selection';
$string['overview:eportfolio:uploadnewfile'] = 'Upload H5P file';
$string['overview:eportfolio:createnewfile'] = 'Create H5P file';
$string['overview:eportfolio:downloadfiles'] = 'Download selected ePortfolios';

$string['overview:eportfolio:nofiles:my'] = 'You have not yet created or uploaded any files to your ePortfolio.';
$string['overview:eportfolio:nofiles:myshared'] = 'You have not yet shared any files from your ePortfolio for viewing.';
$string['overview:eportfolio:nofiles:mygrade'] = 'You have not yet shared any files from your ePortfolio for grading.';
$string['overview:eportfolio:nofiles:shared'] = 'No ePortfolios have been shared with you for viewing yet.';
$string['overview:eportfolio:nofiles:grade'] = 'No ePortfolios have been shared with you for grading yet.';
$string['overview:eportfolio:nofiles:template'] = 'No templates have been shared with you yet.';

// Customfield.
$string['customfield:name'] = 'ePortfolio';
$string['customfield:description'] = 'Share this course for ePortfolios';

// View.
$string['view:header'] = 'View ePortfolio';
$string['view:eportfolio:button:backtoeportfolio'] = 'Back to overview';
$string['view:eportfolio:button:backtocourse'] = 'Back to course';
$string['view:eportfolio:button:edit'] = 'Edit H5P file';
$string['view:eportfolio:sharedby'] = 'Shared by';
$string['view:eportfolio:timecreated'] = 'Created at';
$string['view:eportfolio:timemodified'] = 'Last modified';
$string['view:eportfolio:filenotfound'] = 'The file you are looking for could not be found!';

// Sharing.
$string['sharing:header'] = 'Share ePortfolio';
$string['sharing:form:step:nocourseselection'] = 'Currently there is no course available to share your ePortfolio.';
$string['sharing:form:step:courseselection'] = 'Select course';
$string['sharing:form:step:activityselection'] = 'Select activity';
$string['sharing:form:step:shareoptionselection'] = 'Select share option';
$string['sharing:form:select:hint'] = 'Please select a course';
$string['sharing:form:step:userselection'] = 'Select participants';
$string['sharing:form:step:confirm'] = 'Share ePortfolio';
$string['sharing:form:courseselection'] = 'Select a course to share';
$string['sharing:form:courseselection:desc'] = 'Please select a course in which you would like to share your ePortfolio. You can only select courses that have been marked as an ePortfolio course and in which you are enrolled.';
$string['sharing:form:shareoptionselection'] = 'Select a sharing type';
$string['sharing:form:sharedcourses'] = 'Currently selected course';
$string['sharing:form:sharedcourses_help'] = 'You can only select courses in which you are enrolled.';
$string['sharing:form:select:allcourses'] = 'All courses';
$string['sharing:form:select:singlecourse'] = 'Select course';
$string['sharing:form:shareoption'] = 'Type of sharing';
$string['sharing:form:select:share'] = 'Share';
$string['sharing:form:select:grade'] = 'Grade';
$string['sharing:form:select:template'] = 'Template';
$string['sharing:form:enddate:enable'] = 'Set enddate';
$string['sharing:form:enddate:label'] = 'Activate date selection';
$string['sharing:form:enddate:select'] = 'Available until';
$string['sharing:form:sharedactivity'] = 'Select activity';
$string['sharing:form:sharedactivity:desc'] =
        'Please select the activity for which you would like to share your ePortfolio for grading.';
$string['sharing:form:sharedactivity:error'] = 'Please select a course module';
$string['sharing:form:sharedactivity:select'] = 'Select course module';
$string['sharing:form:sharedusers'] = 'Share ePortfolio with whole course or only selected participants';
$string['sharing:form:fullcourse'] = 'Share ePortfolio with';
$string['sharing:form:select:pleaseselect'] = 'Please select';
$string['sharing:form:select:fullcourse'] = 'Share with complete course';
$string['sharing:form:select:targetgroup'] = 'Share with selected participants';
$string['sharing:form:roles'] = 'Roles to share with';
$string['sharing:form:roles_help'] = 'Only participants with this role assignments are able to view/grade the ePortfolio';
$string['sharing:form:enrolledusers'] = 'Participants to share with';
$string['sharing:form:enrolledusers_help'] = 'Only selected participants are able to view/grade the ePortfolio';
$string['sharing:form:groups'] = 'Course groups to share with';
$string['sharing:form:groups_help'] = 'Only group members are able to view/grade the ePortfolio';
$string['sharing:form:nousersselected'] = 'Select at least one role, participant or group, or share the ePortfolio with the complete course.';

$string['sharing:alreadyshared:info'] = 'The ePortfolio has already been shared in the following courses:';
$string['sharing:alreadyshared:course'] = 'Course';
$string['sharing:alreadyshared:shareoption'] = 'Type of sharing';

$string['sharing:share:successful'] = 'You successfully shared your ePortfolio!';
$string['sharing:share:inserterror'] = 'An error occurred while sharing the ePortfolio. Please try again!';
$string['sharing:share:alreadyexists'] = 'The ePortfolio has already been shared under the same conditions!';

// Forms general.
$string['form:field:required'] = 'Please fill in this field!';
$string['form:cancelled'] = 'The operation has been cancelled!';

// Upload form.
$string['uploadform:header'] = 'Upload H5P file';
$string['uploadform:title'] = 'Title/Name';
$string['uploadform:description'] = 'Description';
$string['uploadform:file'] = 'Select a file';
$string['uploadform:save'] = 'Upload file';
$string['uploadform:template:header'] = 'Share this file as template';
$string['uploadform:template:check'] = 'This is a template file';
$string['uploadform:template:check_help'] = 'If you share the portfolio as a template, other users can copy and use it.';
$string['uploadform:template:checklabel'] = 'Upload as template';
$string['uploadform:successful'] = 'The file has been uploaded successfully.';
$string['uploadform:error'] = 'An error occurred while uploading the file! Please try again!';
$string['uploadform:cancelled'] = 'The operation has been cancelled!';

// Create new H5P File.
$string['create:header'] = 'ePortfolio - Create new H5P File';
$string['contenteditor'] = 'Content Editor';
$string['create:success'] = 'H5P Content has been created successfully.';
$string['create:error'] = 'There was a problem creating the new H5P Content.';
$string['create:library'] = 'Library Select';
$string['h5plibraries'] = 'H5P Libraries';

// Edit H5P file.
$string['edit:header'] = 'ePortfolio - edit';
$string['edit:saveandreturn'] = 'Save and leave';
$string['edit:success'] = 'The H5P content has been successfully updated.';
$string['edit:error'] = 'An error occurred while saving the changes!';
$string['edit:confirmcancel:title'] = 'Unsaved changes will be lost!';
$string['edit:confirmcancel:message'] = 'Are you sure you want to leave the form?';

// Delete files & Undo shared files.
$string['undo:header'] = 'Undo shared ePortfolio';
$string['undo:confirm'] = 'Confirm';
$string['undo:checkconfirm'] = 'Do you really want to undo the shared ePortfolio?';
$string['undo:success'] = 'The share has been withdrawn.';
$string['undo:error'] = 'There was an error while undo the sharing for this file! Please try again!';
$string['delete:header'] = 'Delete file';
$string['delete:confirm'] = 'Confirm';
$string['delete:nocourses'] = 'Not shared in any courses.';
$string['delete:checkconfirm'] = 'Do you really want to delete the selected ePortfolio?';
$string['delete:success'] = 'The selected file was deleted successfully!';
$string['delete:error'] = 'There was an error while deleting the file! Please try again!';
$string['use:template:header'] = 'Use ePortfolio template';
$string['use:template:confirm'] = 'Confirm';
$string['use:template:checkconfirm'] = 'Would you like to use the selected ePortfolio template?';
$string['use:template:success'] = 'The template was successfully copied to your ePortfolio for further use!';
$string['use:template:error'] = 'There was an error while copying the template file! Please try again!!';

// Events.
$string['event:eportfolio:viewed:name'] = 'ePortfolio viewed';
$string['event:eportfolio:shared:name'] = 'ePortfolio sharing';
$string['event:eportfolio:created:name'] = 'ePortfolio created';
$string['event:eportfolio:edited:name'] = 'ePortfolio edited';
$string['event:eportfolio:deleted:name'] = 'ePortfolio deleted';
$string['event:eportfolio:viewed'] =
        'The user with the id \'{$a->userid}\' viewed the ePortfolio {$a->filename} (fileid: \'{$a->fileid}\')';
$string['event:eportfolio:shared:share'] =
        'The user with the id \'{$a->userid}\' shared the ePortfolio {$a->filename} (fileid: \'{$a->fileid}\')';
$string['event:eportfolio:shared:grade'] =
        'The user with the id \'{$a->userid}\' shared the ePortfolio {$a->filename} for grading (fileid: \'{$a->fileid}\')';
$string['event:eportfolio:shared:template'] =
        'The user with the id \'{$a->userid}\' shared the ePortfolio {$a->filename} as template (fileid: \'{$a->fileid}\')';
$string['event:eportfolio:undo'] =
        'The user with the id \'{$a->userid}\' withdrawn the sharing of the ePortfolio {$a->filename} (fileid: \'{$a->fileid}\')';
$string['event:eportfolio:created'] =
        'The user with the id \'{$a->userid}\' created a new ePortfolio {$a->filename} (fileid: \'{$a->fileid}\')';
$string['event:eportfolio:edited'] =
        'The user with the id \'{$a->userid}\' edited the ePortfolio {$a->filename} (fileid: \'{$a->fileid}\')';
$string['event:eportfolio:deleted'] =
        'The user with the id \'{$a->userid}\' deleted ePortfolio {$a->filename} (fileid: \'{$a->fileid}\')';

// Message provider.
$string['messageprovider:sharing'] = 'Message about a shared ePortfolio';
$string['message:emailmessage'] =
        '<p>New ePortfolio shared with you. Type: {$a->shareoption}<br>Shared by {$a->userfrom}<br>
ePortfolio: {$a->filename}<br>URL: <a href="{$a->viewurl}">{$a->viewurl}</a></p>';
$string['message:smallmessage'] =
        '<p>New ePortfolio shared with you. Type: {$a->shareoption}<br>Shared by {$a->userfrom}<br>
ePortfolio: {$a->filename}<br>URL: <a href="{$a->viewurl}">{$a->viewurl}</a></p>';
$string['message:subject'] = 'Message about a shared ePortfolio';
$string['message:contexturlname'] = 'View shared ePortfolio';

// Download ePortfolio.
$string['download:error'] = 'No files found!';

// Settings.
$string['settings:general'] = 'Settings';
$string['settings:gradingteacher'] = 'Roles for grading';
$string['settings:gradingteacher:desc'] = 'Please select the roles that are allowed to grade shared
 ePortfolios in the “ePortfolio” activity.';
$string['settings:studentroles'] = 'Roles for students';
$string['settings:studentroles:desc'] = 'Please select the roles in which your students are
enrolled in the course.';
$string['settings:globalnavbar:enable'] = 'Main navigation entry';
$string['settings:globalnavbar:enable:desc'] = 'An entry for the ePortfolio is displayed in the main navigation.';
$string['settings:helpandfaq'] = 'Help & FAQ URL';
$string['settings:helpandfaq:desc'] = 'You can enter a different URL for the Help & FAQ page, e.g. to refer to your own help page.';
$string['settings:disableuserselection:disable'] = 'Disable student selection';
$string['settings:disableuserselection:disable:desc'] = 'If enabled, individual students cannot be selected when sharing an ePortfolio.';
$string['settings:maxuploadfilezise'] = 'Maximum file size';
$string['settings:maxuploadfilezise:desc'] = 'This setting sets the maximum file size allowed for uploading H5P files.';

// Privacy provider.
$string['privacy:metadata:myeportfolios'] = 'My ePortfolios';
$string['privacy:metadata:mysharedeportfolios'] = 'My shared ePortfolios';

$string['privacy:metadata:local_eportfolio'] = 'Data shared by the ePortfolio plugin';
$string['privacy:metadata:local_eportfolio:usermodified'] = 'The ID of the user who created/shared the ePortfolio data';
$string['privacy:metadata:local_eportfolio:title'] = 'File name/title of the ePortfolio';
$string['privacy:metadata:local_eportfolio:timecreated'] = 'Date on which the ePortfolio was created';
$string['privacy:metadata:local_eportfolio:timemodified'] = 'Date on which the ePortfolio was last edited';

$string['privacy:metadata:local_eportfolio_share'] = 'Information on shared ePortfolios';
$string['privacy:metadata:local_eportfolio_share:usermodified'] = 'User ID who created/shared the ePortfolio data';
$string['privacy:metadata:local_eportfolio_share:title'] = 'File name/title of the ePortfolio';
$string['privacy:metadata:local_eportfolio_share:shareoption'] = 'Type of sharing';
$string['privacy:metadata:local_eportfolio_share:enddate'] = 'Optional - End date until when the sharing is active';
$string['privacy:metadata:local_eportfolio_share:courseid'] = 'Course in which the ePortfolio was shared';
$string['privacy:metadata:local_eportfolio_share:timecreated'] = 'Date on which the ePortfolio was shared';
$string['privacy:metadata:local_eportfolio_share:timemodified'] = 'Date on which the shared ePortfolio was last edited';

// Appearance and redesigned pages (cards, sharing wizard, picker).
$string['na'] = 'Not specified';
$string['settings:appearance'] = 'Appearance';
$string['settings:appearance:desc'] = 'Colours and the default view of the ePortfolio pages, the activity and the block. Leave a colour empty to use the colours of the theme. The text colour on coloured areas is chosen automatically, so it is always readable.';
$string['settings:appearance:accentcolor'] = 'Accent colour';
$string['settings:appearance:accentcolor:desc'] = 'Main buttons, the active section, selected entries and highlights. Default: primary colour of the theme.';
$string['settings:appearance:colorshare'] = 'Colour "Shared for viewing"';
$string['settings:appearance:colorshare:desc'] = 'Marks shares for viewing. Default: #008196.';
$string['settings:appearance:colorgrade'] = 'Colour "Shared for grading"';
$string['settings:appearance:colorgrade:desc'] = 'Marks shares for grading. Default: #6f42c1.';
$string['settings:appearance:colortemplate'] = 'Colour "Template"';
$string['settings:appearance:colortemplate:desc'] = 'Marks templates. Default: #b35c00.';
$string['settings:appearance:defaultview'] = 'Default view';
$string['settings:appearance:defaultview:desc'] = 'View of the overview until a user switches it. Each user can switch between cards and list, the choice is remembered.';
$string['settings:appearance:invalidcolour'] = 'Please enter a colour as hex value, e.g. #0f6cbf, or leave the field empty.';
$string['settings:appearance:lowcontrast'] = 'This colour is very light. Highlights such as the line below the active section will be hard to see on a light background.';
$string['overview:pagetitle'] = '{$a} | ePortfolio';
$string['overview:greeting'] = 'Hello {$a}!';
$string['overview:stats'] = 'Your numbers';
$string['overview:stat:eportfolios'] = 'ePortfolios';
$string['overview:stat:shares'] = 'Shares';
$string['overview:stat:opengrades'] = 'To grade';
$string['overview:create:new'] = 'New';
$string['overview:create:more'] = 'More ways to create an ePortfolio';
$string['overview:create:fromtemplate'] = 'From a template';
$string['overview:nav'] = 'ePortfolio sections';
$string['overview:section:my'] = 'My ePortfolios';
$string['overview:section:myshares'] = 'My shares';
$string['overview:section:shared'] = 'Shared with me';
$string['overview:section:template'] = 'Templates';
$string['overview:section:grade'] = 'To grade';
$string['overview:count:open'] = '{$a} open';
$string['overview:search'] = 'Search';
$string['overview:search:placeholder'] = 'Search by title, person or course';
$string['overview:filter:type'] = 'Type of sharing';
$string['overview:filter:status'] = 'Status';
$string['overview:filter:all'] = 'All';
$string['overview:filter:open'] = 'Open';
$string['overview:filter:graded'] = 'Graded';
$string['overview:filter:apply'] = 'Apply';
$string['overview:filter:reset'] = 'Reset filter';
$string['overview:filter:course'] = 'Course: {$a}';
$string['overview:filter:removecourse'] = 'Show all courses';
$string['overview:sort'] = 'Sort by';
$string['overview:sort:modified'] = 'Last modified';
$string['overview:sort:created'] = 'Created';
$string['overview:sort:title'] = 'Title (A–Z)';
$string['overview:sort:shared'] = 'Recently shared';
$string['overview:view'] = 'View';
$string['overview:view:cards'] = 'Cards';
$string['overview:view:list'] = 'List';
$string['overview:results'] = '{$a->shown} of {$a->total} shown';
$string['overview:noresults:title'] = 'No matches';
$string['overview:noresults'] = 'Try another search term or reset the filter.';
$string['overview:empty:my:title'] = 'No ePortfolios yet';
$string['overview:empty:my'] = 'Create your first ePortfolio with the editor, upload an H5P file or start with a template.';
$string['overview:empty:myshares:title'] = 'Nothing shared yet';
$string['overview:empty:myshares'] = 'Share an ePortfolio in a course for viewing, for grading or as a template. Your shares are listed here.';
$string['overview:empty:shared:title'] = 'Nothing shared with you yet';
$string['overview:empty:shared'] = 'ePortfolios that others share with you in your courses appear here.';
$string['overview:empty:template:title'] = 'No templates yet';
$string['overview:empty:template'] = 'Templates shared in your courses appear here. You can copy them to your ePortfolios.';
$string['overview:empty:grade:title'] = 'Nothing to grade';
$string['overview:empty:grade'] = 'ePortfolios shared with you for grading appear here.';
$string['overview:meta:course'] = 'Course';
$string['overview:coursedeleted'] = 'Course deleted';
$string['overview:filemissing'] = 'File missing';
$string['overview:untitled'] = 'Untitled ePortfolio';
$string['overview:noenddate'] = 'No end date';
$string['overview:type:share'] = 'For viewing';
$string['overview:type:grade'] = 'For grading';
$string['overview:type:template'] = 'Template';
$string['overview:chip:share'] = 'Shared ({$a})';
$string['overview:chip:grade'] = 'Submitted ({$a})';
$string['overview:chip:template'] = 'Template ({$a})';
$string['overview:status:open'] = 'Open';
$string['overview:status:graded'] = 'Graded · {$a}';
$string['overview:status:expired'] = 'Expired';
$string['overview:status:expiring'] = 'Ends on {$a}';
$string['overview:status:originaldeleted'] = 'Original deleted';
$string['overview:audience:more'] = '+{$a} more';
$string['overview:select'] = 'Select {$a}';
$string['overview:actionsfor'] = 'Actions for {$a}';
$string['overview:action:open'] = 'Open';
$string['overview:action:share'] = 'Share';
$string['overview:action:edit'] = 'Edit';
$string['overview:action:download'] = 'Download';
$string['overview:action:delete'] = 'Delete';
$string['overview:action:unshare'] = 'Withdraw share';
$string['overview:action:unsharetemplate'] = 'Withdraw template from {$a}';
$string['overview:action:usetemplate'] = 'Use template';
$string['overview:action:preview'] = 'Preview';
$string['overview:action:grade'] = 'Grade';
$string['overview:action:regrade'] = 'Change grade';
$string['overview:action:viewgrade'] = 'View grade';
$string['overview:preview:title'] = 'Preview: {$a}';
$string['overview:selection:none'] = 'No ePortfolio selected';
$string['overview:selection:count'] = '{$a} selected';
$string['overview:selection:all'] = 'Select all';
$string['overview:selection:clear'] = 'Clear selection';
$string['overview:download:all'] = 'Download all ({$a})';
$string['overview:download:selected'] = 'Download selected ({$a})';
$string['delete:confirm:title'] = 'Delete "{$a}"?';
$string['delete:confirm:message'] = 'The ePortfolio "{$a}" will be deleted permanently.';
$string['delete:confirm:shares'] = 'It is also removed from {$a} share(s) for viewing or as template. Shares for grading stay in the course.';
$string['delete:success:title'] = '"{$a}" has been deleted.';
$string['undo:confirm:title'] = 'Withdraw share?';
$string['undo:confirm:message'] = 'The copy of "{$a->title}" is removed from the course {$a->course}. Participants can no longer open it.';
$string['use:template:confirm:message'] = 'A copy of the template "{$a}" is added to your ePortfolios and opened in the editor.';
$string['view:pagetitle'] = '{$a} | ePortfolio';
$string['sharing:pagetitle'] = 'Share {$a} | ePortfolio';
$string['sharing:progress'] = 'Progress';
$string['sharing:progress:done'] = 'done';
$string['sharing:form:step:options'] = 'Sharing options';
$string['sharing:changecourse'] = 'Change course';
$string['sharing:form:select:searchcourse'] = 'Search course';
$string['sharing:form:select:nousers'] = 'No participants selected';
$string['sharing:form:select:searchusers'] = 'Search participants';
$string['sharing:form:graders'] = 'Teachers to share with';
$string['sharing:form:graders_help'] = 'Only the selected teachers are able to view and grade the ePortfolio.';
$string['sharing:form:enddate:past'] = 'The end date must be in the future.';
$string['sharing:form:submit'] = 'Share ePortfolio';
$string['sharing:type:share'] = 'For viewing';
$string['sharing:type:share:desc'] = 'Course participants can view the ePortfolio.';
$string['sharing:type:grade'] = 'For grading';
$string['sharing:type:grade:desc'] = 'Teachers grade the ePortfolio in the activity.';
$string['sharing:type:template'] = 'As template';
$string['sharing:type:template:desc'] = 'Participants can copy and reuse it.';
$string['sharing:summary'] = 'Summary';
$string['sharing:summary:course'] = 'Course';
$string['sharing:summary:type'] = 'Type';
$string['sharing:summary:activity'] = 'Activity';
$string['sharing:summary:audience'] = 'Visible to';
$string['sharing:summary:until'] = 'Available until';
$string['sharing:summary:noenddate'] = 'No end date';
$string['sharing:summary:people'] = '{$a} participant(s)';
$string['sharing:summary:roles'] = '{$a} role(s)';
$string['sharing:summary:groups'] = '{$a} group(s)';
$string['sharing:summary:nobody'] = 'Nobody selected yet';
$string['sharing:alreadyshared:none'] = 'This ePortfolio has not been shared yet.';
$string['create:picker:title'] = 'Select a content type';
$string['create:picker:search'] = 'Search content types';
$string['create:picker:recommended'] = 'Recommended';
