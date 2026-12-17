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

use core\output\html_writer;

/**
 * Index page for the Dashboard Manager plugin.
 *
 * @package    local_dashboard_manager
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class local_dashboard_manager_renderer extends plugin_renderer_base {

    /**
     * Renders a Bootstrap modal dialog for the dashboard manager UI.
     *
     * @return string HTML output of the modal.
     */
    public function custom_modal(): string {
        $out = '';
        $out .= html_writer::start_tag('form', ['id' => 'tabdata']);
        $out .= html_writer::start_tag('div', [
            'class' => 'modal',
            'id' => 'basicModal',
            'tabindex' => '-1',
            'role' => 'dialog',
            'aria-labelledby' => 'basicModal',
            'aria-hidden' => 'true',
        ]);
        $out .= html_writer::start_tag('div', ['class' => 'modal-dialog']);
        $out .= html_writer::start_tag('div', ['class' => 'modal-content']);
        $out .= html_writer::start_tag('div', ['class' => 'modal-header']);

        $out .= html_writer::tag('h4',
            get_string('popuptitle', 'local_dashboard_manager'),
            ['class' => 'modal-title', 'id' => 'myModalLabel']
        );
        $out .= html_writer::tag('button', '', [
            'type' => 'button',
            'class' => 'close',
            'data-dismiss' => 'modal',
            'aria-hidden' => 'true',
        ]);
        $out .= html_writer::end_tag('div');

        $out .= html_writer::tag('div', '', ['class' => 'modal-body']);

        $out .= html_writer::start_tag('div', ['class' => 'modal-footer']);
        $out .= html_writer::tag('button', 'Close', [
            'type' => 'button',
            'id' => 'btnClose',
            'class' => 'btn btn-default',
            'data-dismiss' => 'modal',
        ]);
        $out .= html_writer::tag('button', 'Save changes', [
            'type' => 'button',
            'id' => 'btnSave',
            'class' => 'btn btn-primary',
            'value' => 'save',
        ]);
        $out .= html_writer::end_tag('div');
        $out .= html_writer::end_tag('div');
        $out .= html_writer::end_tag('div');
        $out .= html_writer::end_tag('div');
        $out .= html_writer::end_tag('form');

        return $out;
    }


    /**
     * Generates the tabbed navigation interface for course categories based on roles.
     *
     * @param array $tabs Array of tab data.
     * @param int $roleid The role ID to filter courses by.
     * @return string HTML for the tabs and their content.
     */
    public function tabs($tabs, $roleid): string {
        global $DB, $USER;

        $defaulttab = 0;
        $tabsheading = '';
        $roletabs = false;
        $topnav = '';
        $topnav .= html_writer::start_tag('ul', [
            'class' => 'nav more-nav nav-tabs',
            'id' => 'moremenu-tile-nav-tabs',
            'role' => 'tablist',
        ]);

        $tabcontent = '<div class="tab-content" id="tileTabContent">';

        foreach ($tabs as $tab) {
            $showtabs = is_tabshave_role_restriction($tab->categoryid, $tab->courseid, $roleid);
            if ($showtabs || $roleid == 0) {
                $roletabs = $roleid != 0;

                $tabclass = ($defaulttab === 0) ? 'nav-link active' : 'nav-link';
                $liclass = 'nav-item';

                $topnav .= html_writer::tag('li',
                    html_writer::link(
                        '#link' . $tab->id,
                        $tab->name,
                        [
                            'class' => $tabclass,
                            'id' => 'tab' . $tab->id . '-tab',
                            'data-toggle' => 'tab',
                            'role' => 'tab',
                            'aria-controls' => 'link' . $tab->id,
                            'aria-selected' => ($defaulttab === 0) ? 'true' : 'false',
                            'tabindex' => ($defaulttab === 0) ? '0' : '-1',
                        ]
                    ),
                    ['class' => $liclass]
                );

                $courseids = unserialize($tab->courseid);
                $paneclass = ($defaulttab === 0) ? 'tab-pane fade in active' : 'tab-pane fade';

                $tabcontent .= html_writer::start_tag('div', [
                    'class' => $paneclass,
                    'id' => 'link' . $tab->id,
                    'role' => 'tabpanel',
                    'aria-labelledby' => 'tab' . $tab->id . '-tab',
                ]);

                $content = html_writer::start_tag('div', ['class' => 'coursebox-container']);
                $content .= html_writer::start_tag('div', ['class' => 'row']);

                $courseonrole = true;
                foreach ($courseids as $cid) {
                    $course = get_course($cid);
                    $restriction = $DB->get_field('course_roleconfiguration', 'roleids', [
                        'courseid' => $course->id,
                        'categoryid' => $tab->categoryid,
                        'allowrole' => 1,
                    ]);

                    if ($restriction && $roleid != 0) {
                        $roles = json_decode($restriction);
                        if (in_array($roleid, $roles)) {
                            $content .= $this->course_display($course);
                            $courseonrole = false;
                        }
                    } else {
                        if ($roleid == 0) {
                            $content .= $this->course_display($course);
                            $courseonrole = false;
                        }
                    }
                }

                $content .= html_writer::end_tag('div');
                $content .= html_writer::end_tag('div');
                $tabcontent .= $content . html_writer::end_tag('div');

                $defaulttab++;
            }
        }

        if (!$roletabs && $roleid != 0) {
            $tabcontent .= html_writer::tag('p',
                get_string('nocourse', 'local_dashboard_manager'),
                ['class' => 'alert alert-info mt-2']
            );
        }

        $tabcontent .= html_writer::end_tag('div'); 
        $topnav .= html_writer::end_tag('ul') . $tabcontent;

        return html_writer::tag('div', $topnav, ['class' => 'tile-tab-container']);
    }

    /**
     * Display all courses if tabs are not created.
     *
     * @param int $id Category ID.
     * @param int $roleid Role ID.
     * @return string HTML output.
     */
    public function all_courses($id, $roleid) {
        global $USER, $DB;

        $contenturl = '';
        $courseonrole = true;
        $courses = get_courses($id);

        if ($courses) {
            $contenturl .= html_writer::start_tag('div', ['class' => 'coursebox-container']);
            $contenturl .= html_writer::start_tag('div', ['class' => 'row']);

            foreach ($courses as $course) {
                $restriction = $DB->get_field('course_roleconfiguration', 'roleids', [
                    'courseid' => $course->id,
                    'categoryid' => $id,
                    'allowrole' => 1,
                ]);

                if ($restriction && $roleid != 0) {
                    $roles = json_decode($restriction);
                    if (in_array($roleid, $roles)) {
                        $contenturl .= $this->course_display($course);
                        $courseonrole = false;
                    }
                } else {
                    if ($roleid == 0) {
                        $contenturl .= $this->course_display($course);
                        $courseonrole = false;
                    }
                }
            }

            if ($courseonrole) {
                $contenturl .= html_writer::div(get_string('nocourse', 'local_dashboard_manager'), 'alert alert-info mt-3');
            }

            $contenturl .= html_writer::end_tag('div'); // Row.
            $contenturl .= html_writer::end_tag('div'); // Coursebox container.
        } else {
            $contenturl .= html_writer::tag('p', get_string('nocourse', 'local_dashboard_manager'), [
                'class' => 'alert alert-info mt-2',
            ]);
        }

        return $contenturl;
    }

    /**
     * Display the list of dashboard tiles for each category.
     *
     * @param array $categorynames List of category objects.
     * @return void
     */
    public function tile_list($categorynames) {
        global $CFG;

        $strunsuspend = 'Suspended';
        $strsuspend = 'Suspend';
        $nooftiles = 0;

        if (!empty($categorynames)) {
            $dashboardurl = $CFG->wwwroot . '/local/dashboard_manager/index.php';
            $gotodash = html_writer::link(
                $dashboardurl,
                html_writer::tag('b', get_string('gotodashbord', 'local_dashboard_manager')),
                ['class' => 'gotod']
            );

            echo $this->output->heading(
                count($categorynames) . ' ' . get_string('tilelist', 'local_dashboard_manager') . $gotodash
            );

            $table = new html_table();
            $table->head = [
                get_string('name', 'local_dashboard_manager'),
                get_string('tabsname', 'local_dashboard_manager'),
                get_string('actions'),
            ];
            $table->align = ['left', 'left', 'left', 'center'];
            $table->width = '95%';
            $table->id = 'testid';

            foreach ($categorynames as $category) {
                $issuspended = $category->suspended;
                $category->name .= $issuspended ? ' (S)' : '';

                $edit = $issuspended ? '' : html_writer::link(
                    new moodle_url('dashboard_manager.php', ['editid' => $category->id]),
                    html_writer::empty_tag('img', [
                        'src' => $this->output->image_url('t/edit'),
                        'alt' => get_string('edit'),
                        'title' => get_string('edit'),
                        'class' => 'icon',
                    ])
                );

                $suspendurl = new moodle_url(
                    'dashboard_manager.php',
                    [$issuspended ? 'unsuspend' : 'suspend' => $category->id, 'sesskey' => sesskey()]
                );
                $suspendicon = $issuspended ? 't/show' : 't/hide';
                $suspendtitle = $issuspended ? 'Show' : 'Hide';
                $suspendalt = $issuspended ? $strunsuspend : $strsuspend;
                $suspendbutton = html_writer::link(
                    $suspendurl,
                    html_writer::empty_tag('img', [
                        'src' => $this->output->image_url($suspendicon),
                        'alt' => $suspendalt,
                        'title' => $suspendtitle,
                        'class' => 'icon',
                    ])
                );

                $dlink = new moodle_url(
                    '/local/dashboard_manager/dashboard_manager.php',
                    ['delete' => $category->id, 'catid' => $category->categoryid]
                );
                $deletebutton = html_writer::link(
                    $dlink,
                    html_writer::empty_tag('img', [
                        'src' => $this->output->image_url('t/delete'),
                        'alt' => get_string('delete'),
                        'title' => get_string('delete'),
                        'class' => 'icon',
                    ]),
                    ['class' => 'deletetab']
                );

                $icon = $this->output->pix_icon('t/add', get_string('addnew', 'local_dashboard_manager'));

                if ($issuspended) {
                    $tabs = tabs_created($category, true);
                    $button = html_writer::label(
                        $icon . get_string('addnew', 'local_dashboard_manager'),
                        ''
                    );
                    $catname = html_writer::label($category->name, '');
                } else {
                    $tabs = tabs_created($category);
                    $url = new moodle_url(
                        '/local/dashboard_manager/dashboard_manager.php',
                        ['categoryid' => $category->categoryid]
                    );
                    $button = html_writer::link(
                        $url,
                        $icon . get_string('addnew', 'local_dashboard_manager'),
                        [
                            'class' => 'addtabs',
                            'catid' => $category->categoryid,
                            'tilename' => $category->name,
                            'data-toggle' => 'modal',
                        ]
                    );
                    $caturl = new moodle_url(
                        '/local/dashboard_manager/courses.php',
                        ['catid' => $category->categoryid]
                    );
                    $catname = html_writer::link($caturl, $category->name);
                }

                $moveup = '';
                $down = '';

                if ($nooftiles > 0) {
                    $moveup = html_writer::link(
                        new moodle_url('/local/dashboard_manager/dashboard_manager.php', [
                            'moveup' => $category->sortorder,
                            'id' => $category->id,
                        ]),
                        html_writer::empty_tag('img', [
                            'src' => $this->output->image_url('t/up'),
                            'alt' => get_string('up'),
                            'title' => get_string('up'),
                            'class' => 'icon',
                        ])
                    );
                }

                if ($nooftiles < count($categorynames) - 1) {
                    $down = html_writer::link(
                        new moodle_url('/local/dashboard_manager/dashboard_manager.php', [
                            'down' => $category->sortorder,
                            'id' => $category->id,
                        ]),
                        html_writer::empty_tag('img', [
                            'src' => $this->output->image_url('t/down'),
                            'alt' => get_string('down'),
                            'title' => get_string('down'),
                            'class' => 'icon',
                        ])
                    );
                }

                $table->data[] = [$catname, $tabs . $button, $edit . $suspendbutton . $deletebutton . $moveup . $down];
                $nooftiles++;
            }

            echo html_writer::table($table);
        }
    }

    /**
     * Renderer to display the tiles.
     *
     * @param array $categorynames List of category objects.
     * @return void
     */
    public function tiles($categorylist) {

        // Start building the content.
        $content = '';
        $content .= html_writer::start_tag('div', ['class' => 'db-page-title text-center']);
        $content .= html_writer::tag('h2', get_string('browsecourse', 'local_dashboard_manager'));
        $content .= html_writer::end_tag('div');

        if ($categorylist) {
            $content .= html_writer::start_tag('div', ['class' => 'container']);
            $content .= html_writer::start_tag('div', ['class' => 'row db-tile-list']);

            foreach ($categorylist as $category) {
                if (!$category->suspended) {
                    $courses = get_courses($category->categoryid);
                    $optional = course_optional($category);
                    $iconimage = get_courseimage_url($category, 'local_dashboard_manager', 'core_description');
                    $imageurl = get_courseimage_url($category, 'local_dashboard_manager', 'cat_image');
                    $caturl = new moodle_url('/local/dashboard_manager/courses.php', ['catid' => $category->categoryid]);

                    $tile = html_writer::start_tag('div', ['class' => 'col-12 col-sm-6 col-md-4 db-tile justify-content-center align-items-center d-flex']);
                    $tile .= html_writer::start_tag('a', [
                        'href' => $caturl,
                        'alt' => $category->name,
                        'title' => $category->name,
                    ]);
                    $tile .= html_writer::start_tag('div', ['class' => 'tile-card']);
                    // $tile .= html_writer::start_tag('div', ['class' => 'caticon-container','style' => 'background:url(' . $imageurl . ')']);
                    $tile .= html_writer::start_tag('div', ['class' => 'caticon-container']);
                    $tile .= html_writer::empty_tag('img', ['src' => $iconimage, 'class' => 'caticon']);
                    $tile .= html_writer::end_tag('div');
                    $tile .= html_writer::tag('p', $category->name, ['class'=>'mt-2 text-left']);
                    $tile .= html_writer::end_tag('div');
                    $tile .= html_writer::end_tag('a');
                    $tile .= html_writer::end_tag('div');

                    $content .= $tile;
                }
            }

            $content .= html_writer::end_tag('div');
            $content .= html_writer::end_tag('div');
        } else {
            $content .= html_writer::tag(
                'p',
                get_string('notile', 'local_dashboard_manager'),
                ['class' => 'alert alert-info alert-block fade in']
            );
        }

        return $content;
    }

    /**
     * Render the course display box.
     *
     * @param stdClass $course The course object.
     * @return string HTML content for the course display.
     */
    public function course_display($course): string {
        $content = '';
        $url = course_images($course);

        if ($course->visible) {
            $linkurl = new moodle_url('/course/view.php', ['id' => $course->id]);
            $content .= html_writer::start_tag('div', ['class' => 'col-12 col-sm-6 col-md-4 d-flex justify-content-center my-5']);
            $content .= html_writer::start_tag('a', [ 'href' => $linkurl, 'alt' => $course->fullname, 'title' => $course->fullname ,'style' => 'width: 305px;']);
            $content .= html_writer::start_tag('div', ['class' => 'coursebox-item']);

            $enrolmenticons = '';
            // $icons = enrol_get_course_info_icons($course);
            // if ($icons) {
                $enrolmenticons .= html_writer::start_tag('div', ['class' => 'enrolmenticons']);
                // foreach ($icons as $pixicon) {
                    // $enrolmenticons .= $this->output->render($pixicon);
                // }
                $enrolmenticons .= html_writer::start_tag('img', ['src'=>'./pix/enrolmenticon.png']);
                $enrolmenticons .= html_writer::end_tag('div');
            // }

            // $coursestrip = html_writer::tag('div', $enrolmenticons, ['class' => 'coursestrip']);
            $uppercolor = html_writer::tag('div', '', ['class' => 'upper-color']);

            $courseimage = html_writer::tag(
                'div',
                html_writer::empty_tag('img', ['src' => $url]),
                ['class' => 'courseimage']
            );
            $coursetitle= html_writer::tag('h3', $course->fullname, ['class'=>'mx-3']);
            $context = context_system::instance();
            $completion = get_completion_status($course);
            $courseprogress = '';

            if (has_capability('local/dashboard_manager:progressviewsettinginfo', $context) && is_string($completion)) {
                $bar='';
                $courseprogress = html_writer::tag(
                    'div',
                     $completion. $bar,
                    ['class' => 'courseprogress mx-3 d-flex align-items-center mt-2']
                );
            } else if (!is_string($completion)) {
                $bar='<div class="progress-container-linear ms-3">
                                <div class="progress-bar-linear" id="progress-bar-linear" data-progress="'.$completion.'" style="width:'.$completion.'%'.'"></div>';
                if($completion==100){
                    $bar .="<span>Completed</span>";
                }else{
                    $bar .="<span>In-progress</span>";
                }
                $bar .='</div>';
                $courseprogress = html_writer::tag(
                    'div',
                    $completion.'%'. $bar,
                    ['class' => 'courseprogress mx-3 d-flex align-items-center mt-2']
                );
            }

            $courselink = $courseimage . $courseprogress . $enrolmenticons . $coursetitle ;
            $content .= $courselink;

            $content .= html_writer::end_tag('div');
            $content .= html_writer::end_tag('a');
            $content .= html_writer::end_tag('div');
        }

        return $content;
    }

    // Role based access.
    /**
     * Check if the user has access based on the given roles.
     *
     * @param array $roles List of allowed role shortnames or IDs.
     * @param array $userroles List of user role shortnames or IDs.
     * @return bool True if access is allowed, false otherwise.
     */
    public function hasrolebased_access($roles, $userroles) {
        $rolecode = [];
        foreach ($roles as $role) {
            $rolecode[] = trim($role);
        }
        if (!empty($rolecode) && !empty($userroles)) {
            foreach ($userroles as $value) {
                if (in_array($value, $rolecode)) {
                    return true;
                }
            }
        }
        return false;
    }

    /**
     * Displays available roles in a table with pagination and action buttons.
     *
     * @param array $roles List of role objects to display.
     * @param int $page Current page number.
     * @param int $perpage Number of records per page.
     * @param int $totalrecords Total number of roles.
     * @return string HTML output for the roles table.
     */
    public function available_roles(array $roles, int $page, int $perpage, int $totalrecords): string {
        $table = new html_table();
        $count = $page * $perpage;
        $table->attributes['class'] = 'table generaltable table-dark-header';
        $table->head = [
            'Si. No',
            get_string('name'),
            get_string('shortname', 'local_dashboard_manager'),
            get_string('roledescription', 'local_dashboard_manager'),
            get_string('action'),
        ];

        foreach ($roles as $role) {
            $count++;
            $data = [];
            $row = new html_table_row();
            $data[] = $count;
            $data[] = $role->fullname;
            $data[] = $role->shortname;
            $data[] = $role->description;

            $buttons = [];

            $params = ['page' => $page];
            if ($role->status) {
                $params['id'] = $role->id;
                $editurl = new moodle_url('/local/dashboard_manager/classes/addroles.php', $params);
                $buttons[] = html_writer::link(
                    $editurl,
                    html_writer::empty_tag('img', [
                        'src' => $this->output->image_url('t/edit'),
                        'alt' => get_string('edit'),
                        'title' => get_string('edit'),
                        'class' => 'smallicon',
                    ])
                );

                $params = ['hide' => $role->id, 'page' => $page];
                $suspendurl = new moodle_url('/local/dashboard_manager/classes/addroles.php', $params);
                $buttons[] = html_writer::link(
                    $suspendurl,
                    html_writer::empty_tag('img', [
                        'src' => $this->output->image_url('t/hide'),
                        'alt' => get_string('hide'),
                        'title' => get_string('hide'),
                        'class' => 'smallicon',
                    ])
                );
            } else {
                $params = ['show' => $role->id, 'page' => $page];
                $unsuspendurl = new moodle_url('/local/dashboard_manager/classes/addroles.php', $params);
                $buttons[] = html_writer::link(
                    $unsuspendurl,
                    html_writer::empty_tag('img', [
                        'src' => $this->output->image_url('t/show'),
                        'alt' => get_string('show'),
                        'title' => get_string('show'),
                        'class' => 'smallicon',
                    ])
                );
            }

            $params = ['delete' => $role->id, 'page' => $page];
            $deleteurl = new moodle_url('/local/dashboard_manager/classes/addroles.php', $params);
            $buttons[] = html_writer::link(
                $deleteurl,
                html_writer::empty_tag('img', [
                    'src' => $this->output->image_url('t/delete'),
                    'alt' => get_string('delete'),
                    'title' => get_string('delete'),
                    'class' => 'smallicon',
                ]),
                ['class' => 'deletetab']
            );

            $data[] = implode(' | ', $buttons);
            $row->cells = $data;

            if ((int)$role->status !== 1) {
                $row->attributes = ['class' => 'text-muted'];
            }

            $table->data[] = $row;
        }

        $out = '';
        if (!empty($table)) {
            $out .= html_writer::start_tag('div', ['class' => 'no-overflow']);
            $out .= html_writer::table($table);
            $out .= html_writer::end_tag('div');

            $url = new moodle_url('/local/dashboard_manager/classes/addroles.php');
            $out .= $this->output->paging_bar($totalrecords, $page, $perpage, $url);
        }

        return $out;
    }

    /**
     * Displays a list of configured categories associated with roles.
     *
     * @param array $roles List of role objects with category data.
     * @param int $page Current pagination page.
     * @param int $perpage Number of records per page.
     * @param int $totalrecords Total number of role records.
     * @return string HTML output for the configured categories table.
     */
    public function configured_category($roles, $page, $perpage, $totalrecords) {
        $table = new html_table();
        $count = $page * $perpage;
        $table->attributes['class'] = 'table generaltable table-dark-header';
        $table->head = ['Si. No' , get_string('name'),  get_string('action')];
        foreach ($roles as $role) {
            $count++;
            $data = [];
            $row = new html_table_row();
            $data[] = $count;
            $data[] = $role->name;
            $dlink = '';
            $params = [];
            $params['catid'] = $role->categoryid;
            $params['page'] = $page;
            if (isset($role->courseid)) {
                $params['tabid'] = $role->id;
            }
            $dlink = new moodle_url('/local/dashboard_manager/classes/courserestrictions.php', $params);
            $edit = html_writer::link($dlink,  'Edit');
            $data[] = $edit;
            $row = $data;
            $table->data[] = $row;
        }
        $out = '';
        if (!empty($table)) {
            $out .= html_writer::start_tag('div', ['class' => 'no-overflow']);
            $out .= html_writer::table($table);
            $out .= html_writer::end_tag('div');
        }
        return $out;
    }

}
