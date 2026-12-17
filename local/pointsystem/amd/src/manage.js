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

/**
 * @package    enrol_apply
 * @copyright  2016 sudile GbR (http://www.sudile.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     Johannes Burk <johannes.burk@sudile.com>
 */

/**
 * @module enrol_apply/manage
 */
define(['jquery'], function ($) {
    return {
        init: function () {
            $('#toggleall').on('change', function () {
                $('input[name="usercheckbox[]"]').prop('checked', $('#toggleall').prop('checked'));
            });
            $('#checkallonpage').on('click', function () {
                $('#checkallonpage').prop('checked', true);
            });
            $('#checkallonpage').on('click', function () {
                $("input.usercheckbox").prop('checked', true);
            });

            $('#checknone').on('click', function () {
                $('input.usercheckbox').prop('checked', false);
            });
            $('#formactionid').on('change', function (e) {
                var action = $(e.target).val();
                if (action !== '') {
                    $('#unenrol_user').submit();
                }
                $('#formactionid' + ' option[value=""]').prop('selected', 'selected');
            });
            Y.all(".unenrol").on('click', function (e) {
                var args = {'url': e.currentTarget.get('href'),
                    'message': 'Do you really want to unenrol from this training. <b>'};
                     M.util.show_confirm_dialog(e, args);

                return false;

            });
        }
    };
});
