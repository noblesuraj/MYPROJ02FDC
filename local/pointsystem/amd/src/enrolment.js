/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */


/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */


define(['jquery', 'jqueryui', 'core/ajax', 'core/str', 'core/form-autocomplete', 'core/notification', 'core/templates', 'core/url'],
        function ($, JqUi, Ajax, str, Autocomplete, notification, Templates, URL) {
            var manager = {
                setup: function () {
                    $('#id_enroluser').click(manager.showUserSearch);
                    $('#id_enrolcohort').click(manager.showUsercohort);
                    $('#enrolment').click('hide.bs.modal', manager.showselectedCourses);
                    $('#close').click(manager.hideModal);
                }
                ,
                showselectedCourses: function () {
                    var useridlist = [];
                    var cohortlist = [];
                    var cohortids = $('#id_cohortlist').val();
                    var userids = $('#id_userids').val();
                    $.each(userids, function (key, value) {
                        useridlist.push(value);
                    });
                    $.each(cohortids, function (key, value) {
                        cohortlist.push(value);
                    });
                    manager.enrolTeam(useridlist.toString(), cohortlist.toString());
                },
                enrolTeam: function (useridlist, cohortlist) {
                    var trainingid = $("input[name=trainingid]").val();
                    var roleid = $("#id_roletoassign").val();
                    var action = $('#enrolment').val();
                    var WAITICON = {'pix': "i/loading_small", 'component': 'moodle'};
                    var loader = $('<img />')
                            .attr('src', M.util.image_url(WAITICON.pix, WAITICON.component))
                            .addClass('spinner')
                            .addClass('iconsmall');
                   $('.tab-content').html('<div class="text-center">' + loader.get(0).outerHTML + '</div>');
                    window.onbeforeunload = null;
                    $.ajax({
                        url: 'enroluser.php',
                        data: {'userids': useridlist,
                            'cohortids': cohortlist,
                            'trainingid': trainingid,
                            'roleid': roleid,
                            'action': action},
                        success: function (data) {
                             window.location = window.location.href;
                        }

                    });
                },

                showUserSearch: function () {
                    $('#enrolment').val('user');
                    $('.userlists').show();
                    $('.cohortlist').hide();
                    $("#userModal").modal('show');
                },
                showUsercohort: function () {
                    $('#enrolment').val('cohort');
                    $('#enrolment').html('Enrol cohort users');
                    $('.cohortlist').show();
                    $('.userlists').hide();
                    $("#userModal").modal('show');
                },

                hideModal: function () {
                    $("#userModal").modal('hide');
                    window.location = window.location.href;
                },

            };
            return {
                setup: manager.setup
            };
        });