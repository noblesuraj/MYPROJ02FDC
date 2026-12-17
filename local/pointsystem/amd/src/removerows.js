/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */


define(['jquery', 'jqueryui', 'core/ajax', 'core/str', 'core/form-autocomplete', 'core/notification', 'core/templates', 'core/url'],
        function ($, JqUi, Ajax, str, Autocomplete, notification, Templates, URL) {
            var manager = {
                setup: function () {
                    $('body').on('click', '.removepointrow', manager.removePointRow);
                    $('body').on('click', '.deletepointrow', manager.removePointRowEditmode);
                },
                removePointRow: function (e) {
                    e.preventDefault();
                    var setrowid = $(this).attr('set-id');
                    $('#' + setrowid).remove();

                }
                ,
                removePointRowEditmode: function (e) {
                    e.preventDefault();
                    var setrowid = $(this).attr('set-id');
                    $('#' + setrowid).remove();
                    $.ajax({
                        url: '../add_row.php',
                        data: {delete: setrowid,
                               action: 'deleterow' },
                        success: function (data) {

                        }

                    });

                }
                ,

            };
            return {
                setup: manager.setup
            };
        });