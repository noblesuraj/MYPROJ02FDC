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

defined('MOODLE_INTERNAL') || die;
require_once($CFG->libdir . '/formslib.php');
/**
 *
 * @package    local_learningpointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class editruleset_form extends moodleform {
    /**
     * Defines the form elements.
     *
     * This method is typically used in Moodle forms to add form fields and structure.
     */
    public function definition() {
        $mform = $this->_form;
        $program = $this->_customdata['program'];
        $mform->addElement('button', 'addset', get_string('addset', 'local_learningpointsystem'));
        if ($program) {
            $mform->addElement('hidden', 'programid', $program);
            $mform->setType('programid', PARAM_INT);
        }
        $mform->addElement('html', '<hr>');
        $mform->addElement('html', '<div id="setcontainer">');
        $mform->addElement('html', '<div id="setaccordion" class="courseset-accordion">');
        $this->show_sets_data();
        $mform->addElement('html', '</div>');
        $mform->addElement('html', '</div>');
        $classarray = ['class' => 'form-submit'];
        $action[] = $mform->createElement('submit', 'previous', get_string('previous'), $classarray);
        $action[] = $mform->createElement('submit', 'save', get_string('save'), $classarray);
        $action[] = $mform->createElement('submit', 'submitbutton', get_string('saveandnext'), $classarray);
        $mform->addGroup($action, 'buttonar', '', [' '], false);
    }
    /**
     * Checks if the "Previous" button was clicked on the form.
     *
     * @return bool True if the previous button was clicked, false otherwise.
     */
    public function is_previous_clicked() {
        $mform = & $this->_form;
        if ($mform->isSubmitted()) {
            if (optional_param('previous', 0, PARAM_RAW)) {
                return true;
            }
        }
        return false;
    }
    /**
     * Displays the sets data for the given program.
     *
     * Retrieves and processes program sets using the `program_set` class,
     * and builds the form elements dynamically if sets exist.
     */
    public function show_sets_data() {

        $mform = $this->_form;
        $program = $this->_customdata['program'];
        $setclass = new program_set(null, $program);

        $sets = $setclass->get_program_sets();

        if ($sets) {
            $i = 0;
            $totalsets = count($sets);
            foreach ($sets as $set) {
                $i++;
                $setnamefield = 'set[' . $set->set_identity . '][name]';
                $mform->addElement('html', '<div id="setaccordion'.$i.'" class="courseset-accordion">');
                $mform->addElement('html', html_writer::start_div("card", ['id' => $set->set_identity]));
                if ($set->mandatory) {
                    $mandatoryset = '<input class="form-check-input" type="checkbox"
                    name="set[' . $set->set_identity . '][mandatory]"
                    id="' . $set->set_identity . '"
                    checked>';
                } else {
                    $mandatoryset = html_writer::empty_tag('input', [
                        'type'  => 'checkbox',
                        'class' => 'form-check-input',
                        'name'  => 'set[' . $set->set_identity . '][mandatory]',
                        'id'    => $set->set_identity,
                    ]);
                }
                $urlup = new moodle_url(
                    '/local/learningpointsystem/classes/editruleset.php',
                    [
                        'programid' => $program,
                        'moveup'    => $set->sortorder,
                        'setid'     => $set->id,
                    ]
                );
                $urldown = new moodle_url(
                    '/local/learningpointsystem/classes/editruleset.php',
                    [
                        'programid' => $program,
                        'down'      => $set->sortorder,
                        'setid'     => $set->id,
                    ]
                );
                $setup = "";
                $setdown = "";
                if ($i == 1 && $totalsets != 1) {
                        $setdown = '<a href="' . $urldown . '" set-id="' . $set->set_identity . '" ' .
                        'title="Down" class="setmove">' .
                        '<i class="fa fa-arrow-down" aria-hidden="true"></i></a>';
                } else if ($totalsets == $i && $totalsets != 1) {
                        $setup = '<a href="' . $urlup . '" set-id="' . $set->set_identity . '" ' .
                                'title="Moveup" class="setmove">' .
                                '<i class="fa fa-arrow-up" aria-hidden="true"></i></a>';
                } else if ($totalsets != 1) {
                        $setup = '<a href="' . $urlup . '" set-id="' . $set->set_identity . '" ' .
                                'title="Moveup" class="setmove uparrow">' .
                                '<i class="fa fa-arrow-up" aria-hidden="true"></i></a>';
                        $setdown = '<a href="' . $urldown . '" set-id="' . $set->set_identity . '" ' .
                                'title="Down" class="setmove">' .
                                '<i class="fa fa-arrow-down" aria-hidden="true"></i></a>';
                }
                $mform->addElement('html', html_writer::start_div("card-header", ['id' => 'heading-' . $set->set_identity]));
                $mform->addElement(
                        'html',
                        html_writer::start_tag('h5', [
                            "class" => "mb-0 collapsed",
                            "data-toggle" => "collapse",
                            "data-target" => '#collapse-' . $set->set_identity,
                            "aria-expanded" => "false",
                            "aria-controls" => 'collapse-' . $set->set_identity,
                        ])
                    );
                $mform->addElement('html', html_writer::start_div("form-inline"));
                $mform->addElement('html', html_writer::start_div("form-group"));
                $mform->addElement(
                    'html',
                    html_writer::tag(
                        "label",
                        get_string('set', 'local_learningpointsystem'),
                        ["for" => $setnamefield]
                    )
                );
                $mform->addElement(
                    'html',
                    html_writer::tag('input', '', [
                        'type'  => "text",
                        'class' => "form-control",
                        'name'  => $setnamefield,
                        'id'    => $setnamefield,
                        'value' => s($set->name),
                    ])
                );
                $mform->addElement('html', html_writer::end_div());
                $mform->addElement('html', html_writer::div("<label> $mandatoryset  Mandatory</label>", "checkbox"));
                $mform->addElement('html', html_writer::end_div());
                $mform->addElement(
                    'html',
                    html_writer::tag(
                        'a',
                        '<i class="fa fa-trash-o" aria-hidden="true"></i>',
                        [
                            "href"    => "#",
                            'set-id'  => $set->set_identity,
                            'title'   => get_string('removeset', 'local_learningpointsystem'),
                            "class"   => "removesetedit text-danger",
                        ]
                    )
                );
                $mform->addElement('html', $setup . $setdown);
                $mform->addElement('html', html_writer::end_div());

                $mform->addElement(
                    'html',
                    html_writer::start_div(
                        'collapse',
                        [
                            "id"              => 'collapse-' . $set->set_identity,
                            'aria-labelledby' => 'heading-' . $set->set_identity,
                            "data-parent"     => "#setaccordion" . $i,
                        ]
                    )
                );
                $mform->addElement('html', html_writer::start_div("card-body"));

                $mform->addElement(
                    'textarea',
                    'set[' . $set->set_identity . '][instruction]',
                    'Instruction: ',
                    ['class' => 'set-instruction']
                );
                $mform->setDefault('set[' . $set->set_identity . '][instruction]', $set->instruction);

                $mform->addElement(
                    'html',
                    html_writer::start_div(
                        'loadcourses' . $set->set_identity,
                        ["id" => $set->set_identity]
                    )
                );
                $mform->addElement(
                    'button',
                    'addsubset',
                    'Add subset',
                    [
                        'set-id' => $set->set_identity,
                        'id'     => "subsetadd",
                        'class'  => 'addsubset',
                    ]
                );
                $hiddensetidentity = '<input type="hidden" name="programsets[]" value=' . $set->set_identity . '>';
                $mform->addElement('html', $hiddensetidentity);
                $mform->addElement('html', '<div class="set_courses-'.$set->set_identity .' mb-3">');
                $rules = $setclass->get_rules($set->id);
                if ($rules) {
                    $coursecount = count($rules);
                    $mform->addElement('html', 'No of Courses: <b>' . $coursecount .'</b>');
                    if ($rules) {
                        $noofcourse = count($rules);
                        $j = 0;
                        foreach ($rules as $rule) {
                            $j++;
                            $mform->addElement('html', program_course_rule($rule, $noofcourse, $j));
                        }
                    }
                }
                $mform->addElement('html', '</div>');

                $mform->addElement(
                    'button',
                    'addcourse',
                    get_string('addcourses', 'local_learningpointsystem'),
                    [
                        'set-id'     => $set->set_identity,
                        'data-toggle' => "modal",
                    ]
                );
                $mform->addElement('html', '</div>');
                $subsets = $setclass->get_program_subsets($set->set_identity);
                $j = 0;
                foreach ($subsets as $subset) {
                    $j++;
                    $this->show_repeated_set($mform, $subset, $j, count($subsets));
                }
                $mform->addElement('html', html_writer::div('', 'subsetdata-'.$set->set_identity));
                $mform->addElement('html', '</div></div></div></div>');
            }
        }
    }
    /**
     * Displays the HTML and form elements for an individual set within a program.
     *
     * @param MoodleQuickForm $mform The Moodle form object.
     * @param stdClass $set The set object containing set data.
     * @param int $i The current index of the set.
     * @param int $totalsets The total number of sets.
     */
    public function show_repeated_set($mform, $set, $i, $totalsets) {
        $mform = $this->_form;
        $program = $this->_customdata['program'];
        $setclass = new program_set(null, $program);
        $setnamefield = 'set[' . $set->set_identity . '][name]';
        $mform->addElement('html', '<div id="subsetaccordion'.$i.'" class="courseset-accordion">');
        $mform->addElement('html', html_writer::start_div("card", ['id' => $set->set_identity]));
        if ($set->mandatory) {
                $mandatoryset = '<input class="form-check-input" type="checkbox" ' .
                'name="set[' . $set->set_identity . '][mandatory]" ' .
                'id="' . $set->set_identity . '" checked="">';
        } else {
                $mandatoryset = '<input class="form-check-input" type="checkbox" ' .
                'name="set[' . $set->set_identity . '][mandatory]" ' .
                'id="' . $set->set_identity . '">';
        }
        $urlup = new moodle_url(
            '/local/learningpointsystem/classes/editruleset.php',
            [
                'programid' => $program,
                'moveup'   => $set->sortorder,
                'setid'    => $set->id,
            ]
        );
        $urldown = new moodle_url(
            '/local/learningpointsystem/classes/editruleset.php',
            [
                'programid' => $program,
                'down'      => $set->sortorder,
                'setid'     => $set->id,
            ]
        );
        $setup = "";
        $setdown = "";
        if ($i == 1 && $totalsets != 1) {
            $setdown = '<a href="' . $urldown . '" set-id="' . $set->set_identity . '" ' .
                    'title="Down" class="setmove">' .
                    '<i class="fa fa-arrow-down" aria-hidden="true"></i></a>';
        } else if ($totalsets == $i && $totalsets != 1) {
            $setup = '<a href="' . $urlup . '" set-id="' . $set->set_identity . '" ' .
                    'title="Moveup" class="setmove">' .
                    '<i class="fa fa-arrow-up" aria-hidden="true"></i></a>';
        } else if ($totalsets != 1) {
            $setup = '<a href="' . $urlup . '" set-id="' . $set->set_identity . '" ' .
                    'title="Moveup" class="setmove uparrow">' .
                    '<i class="fa fa-arrow-up" aria-hidden="true"></i></a>';
            $setdown = '<a href="' . $urldown . '" set-id="' . $set->set_identity . '" ' .
                    'title="Down" class="setmove">' .
                    '<i class="fa fa-arrow-down" aria-hidden="true"></i></a>';
        }
        $mform->addElement('html', html_writer::start_div("card-header", ['id' => 'heading-' . $set->set_identity]));
        $mform->addElement(
                'html',
                html_writer::start_tag(
                    'h5',
                    [
                        "class"         => "mb-0 collapsed",
                        "data-toggle"   => "collapse",
                        "data-target"   => '#collapse-' . $set->set_identity,
                        "aria-expanded" => "false",
                        "aria-controls" => 'collapse-' . $set->set_identity,
                    ]
                )
            );
        $mform->addElement('html', html_writer::start_div("form-inline"));
        $mform->addElement('html', html_writer::start_div("form-group"));
        $mform->addElement(
            'html',
            html_writer::tag(
                "label",
                get_string('subset', 'local_learningpointsystem'),
                ["for" => $setnamefield]
            )
        );
        $mform->addElement(
            'html',
            html_writer::tag(
                'input',
                '',
                [
                    'type'  => "text",
                    'class' => "form-control",
                    'name'  => $setnamefield,
                    'id'    => $setnamefield,
                    'value' => s($set->name),
                ]
            )
        );
        $mform->addElement('hidden', 'subset['.$set->set_identity.'][parentsetid]', $set->parentsetidentity );
        $mform->setType('subset['.$set->set_identity.'][parentsetid]', PARAM_ALPHA);
        $mform->addElement('html', html_writer::end_div());
        $mform->addElement('html', html_writer::div("<label> $mandatoryset  Mandatory</label>", "checkbox"));
        $mform->addElement('html', html_writer::end_div());
        $mform->addElement(
            'html',
            html_writer::tag(
                'a',
                '<i class="fa fa-trash-o" aria-hidden="true"></i>',
                [
                    "href"    => "#",
                    'set-id'  => $set->set_identity,
                    'title'   => get_string('removeset', 'local_learningpointsystem'),
                    "class"   => "removesetedit text-danger",
                ]
            )
        );
        $mform->addElement('html', $setup . $setdown);
        $mform->addElement('html', html_writer::end_div());

        $mform->addElement(
            'html',
            html_writer::start_div(
                'collapse',
                [
                    "id"              => 'collapse-' . $set->set_identity,
                    'aria-labelledby' => 'heading-' . $set->set_identity,
                    "data-parent"     => "#subsetaccordion" . $i,
                ]
            )
        );
        $mform->addElement('html', html_writer::start_div("card-body"));

        $mform->addElement(
            'textarea',
            'set[' . $set->set_identity . '][instruction]',
            'Instruction: ',
            ['class' => 'set-instruction']
        );
        $mform->setDefault('set[' . $set->set_identity . '][instruction]', $set->instruction);

        $mform->addElement('html', html_writer::start_div('loadcourses' . $set->set_identity, ["id" => $set->set_identity]));
        $hiddensetidentity = '<input type="hidden" name="programsets[]" value=' . $set->set_identity . '>';
        $mform->addElement('html', $hiddensetidentity);
        $mform->addElement('html', '<div class="subset_courses-'.$set->set_identity.' mb-3">');
        $rules = $setclass->get_rules($set->id);
        if ($rules) {
            $coursecount = count($rules);
            $mform->addElement('html', 'No of Courses: <b>' . $coursecount . '</b>');
            if ($rules) {
                $noofcourse = count($rules);
                $j = 0;
                foreach ($rules as $rule) {
                    $j++;
                    $mform->addElement('html', program_course_rule($rule, $noofcourse, $j));
                }
            }
        }
        $mform->addElement('html', html_writer::div('', 'subsetdata-'.$set->set_identity));
        $mform->addElement('html', '</div>');
        $mform->addElement(
            'button',
            'addcourse',
            get_string('addcourses', 'local_learningpointsystem'),
            [
                'set-id'    => $set->set_identity,
                'id'        => 'subsetcourse',
                'data-toggle' => "modal",
                'subset-id' => $set->set_identity,
            ]
        );
        $mform->addElement('html', html_writer::end_div());
        $mform->addElement('html', html_writer::end_div());
        $mform->addElement('html', html_writer::end_div());
        $mform->addElement('html', html_writer::end_div());
        $mform->addElement('html', html_writer::end_div());
    }

}
