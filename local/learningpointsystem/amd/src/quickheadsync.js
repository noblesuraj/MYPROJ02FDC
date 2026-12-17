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
 * @package    local_learningpointsystem
 * @copyright  2016 sudile GbR (http://www.sudile.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * @module enrol_apply/manage
 */
define(['jquery', 'core/ajax', 'core/config'], function ($, Ajax, cfg) {
    return {
        init: function () {
            $(document).ready(function () {
                $('.single-checkbox').click(function () {
                    $('.single-checkbox').not(':checked').prop('disabled', $('.single-checkbox:checked').length == 2);
                });
                var ajaxurl = cfg.wwwroot + '/local/learningpointsystem/ajax/getdata.php';
                $.ajax({
                    type: 'POST',
                    url: ajaxurl,
                    success: function (response) {
                        var obj = $.parseJSON(response);
                        $.each(obj, function (index, value) {
                            $('.checkval_' + value.userheadidnumber).text("Task is Progress");
                            $('.single-checkbox').attr("disabled", true);
                            $('.submitbtn').attr("disabled", true);
                        });
                        parent.location.hash = '';
                    }
                });
                
                $('.frm-submit-headsync').submit(function( e ) {
                   e.preventDefault();
                   var frmval = $( this ).serialize();
                   if (!frmval) {
                    alert('Please select Head');
                    }       
                   var getuserheadsync = cfg.wwwroot + '/local/learningpointsystem/ajax/getuserheadsync.php';
                    $.ajax({
                        type: 'POST',
                        url: getuserheadsync,
                        data: frmval,
                        success: function (response) {    
                            window.location.reload();            
                        }
                    });
                });
            });
        }
    };
});
