/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */


define(['jquery', 'jqueryui', 'core/ajax', 'core/str', 'core/form-autocomplete', 'core/notification', 'core/templates', 'core/url'],
        function ($, JqUi, Ajax, str, Autocomplete, notification, Templates, URL) {
            var manager = {
                setup: function () {
                    $(document).on('click', '.page-link', manager.pagination);
                    $(document).on('keyup', '#pfnumber, #userfullname', manager.text_filter);
                },
                pagination: function (e) {
                    e.preventDefault();
                    var page_val = $(this).attr('href');
                    var page_val = page_val.match(/(\d+)/g);
                    var page_val = $.trim(page_val);
                    var page = parseInt(page_val);
                    if (isNaN(page)) {
                        e.preventDefault();
                    } else {
                        var promise;
                        var programid = $("#program").attr('programid');
                        var pfnumber = $("#pfnumber").val();
                        var fullname = $("#userfullname").val();
                        var WAITICON = {'pix': M.util.image_url("loading", 'local_learningpointsystem'), 'component': 'moodle'};
                        var loader = $('<img />')
                                .attr('src', M.util.image_url(WAITICON.pix, WAITICON.component))
                                .addClass('spinner');
                        ;
                        $('.program-user-report').html('<div class="text-center">' + loader.get(0).outerHTML + '</div>');
                        promise = Ajax.call([{
                                methodname: 'local_learningpointsystem_get_program_report',
                                args: {
                                    pfnumber: pfnumber,
                                    fullname: fullname,
                                    programid: programid,
                                    page: page
                                }
                            }]);

                        promise[0].then(function (results) {
                            $('.program-user-report').html(results.html);
                        }).fail(notification.exception);
                    }
                },
                text_filter: function () {
                    var promise;
                    var programid = $("#program").attr('programid');
                    var pfnumber = $("#pfnumber").val();
                    var fullname = $("#userfullname").val();
                    var WAITICON = {'pix': M.util.image_url("loading", 'local_learningpointsystem'), 'component': 'moodle'};
                    var loader = $('<img />')
                            .attr('src', M.util.image_url(WAITICON.pix, WAITICON.component))
                            .addClass('spinner');
                    ;
                    $('.program-user-report').html('<div class="text-center">' + loader.get(0).outerHTML + '</div>');
                    promise = Ajax.call([{
                            methodname: 'local_learningpointsystem_get_program_report',
                            args: {
                                pfnumber: pfnumber,
                                fullname: fullname,
                                programid: programid,
                                page: 0
                            }
                        }]);

                    promise[0].then(function (results) {
                        $('.program-user-report').html(results.html);
                    }).fail(notification.exception);

                }
            };

            return {
                setup: manager.setup
            };
        });