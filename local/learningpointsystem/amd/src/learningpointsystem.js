/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */


define(['jquery', 'jqueryui', 'core/ajax', 'core/str', 'core/form-autocomplete', 'core/notification', 'core/templates', 'core/url'],
        function ($, JqUi, Ajax, str, Autocomplete, notification, Templates, URL) {
            var manager = {
                setup: function () {

                    $('body').delegate("[name='addcourse']", 'click', manager.showCourseSearch);
                    $(document).on('hide.bs.modal', '#courseModal', manager.showselectedCourses);
                    $(document).on('hide.bs.modal', '#subsetcourseModal', manager.showsubsetCourses);
                    $("#id_addset").click(manager.addNewSet);
                    $(document).on('click', '#subsetcourse', manager.showsubsetCourseSearch);
                    $(document).on('click', '#subsetadd', manager.addNewsubSet);
                    $('body').on('click', '.checkall', manager.select_or_deselectAllCourseItems);
                    $('body').on('change', '.numberofactivityitems', manager.disable_or_enable_activties_items);
                    $('body').on('click', '.removeset', manager.removeSet);
                    $('body').on('click', '.removesetedit', manager.removeSetEdit);
                    $('body').on('click', '.removesetcourse', manager.removeSetCourse);
                    $('body').on('click', '.removesetcourseedit', manager.removeSetCourseEdit);
                    $('body').on('click', '.movesetcourseedit', manager.moveSetCourseEdit);
                    manager.disablelinks();
                    manager.program_deletion();
                }
                ,
                showselectedCourses: function () {
                    var courselist = [];
                    var set_id = $(this).attr('set-id');
                    $(".modal").attr('id', 'courseModal');
                    $(".form-autocomplete-selection .badge").each(function () {

                        courselist.push($(this).attr("data-value"));

                    });

                    //$("#setcontainer #"+ set_id + " .set_courses").html(courselist.toString());
                    manager.showActivitiesItems(courselist.toString(), set_id, 0);


                },
                showsubsetCourses: function () { 
                    var courselist = [];
                    var subsetid = $(this).attr('subset-id');
                    var setid = $(this).attr('set-id');
                    $(".form-autocomplete-selection .badge").each(function () {

                        courselist.push($(this).attr("data-value"));

                    });

                    //$("#setcontainer #"+ set_id + " .set_courses").html(courselist.toString());
                    manager.showActivitiesItems(courselist.toString(), setid, subsetid);


                },

                showActivitiesItems: function (courseslist, set_id, subset) { 
                    
                    if (courseslist) {
                        var request = {
                            methodname: 'local_learningpointsystem_get_activities_list',
                            args: {
                                courseids: courseslist,
                                setid: set_id,
                                subsetid: subset
                            },
                            done: function (data) {

                                var activitieslist = [];

                                activitieslist['courses'] = data;
                                activitieslist['setid'] = set_id;
                                if (subset) { 
                                    $(".subset_courses-"+subset).html(data);
                                } else {
                                     $(".set_courses-"+set_id).html(data);
                                }
                            }


                        };
                        Ajax.call([request]);
                    }
                },

                showCourseSearch: function () {
                    $(".modal").attr('id', 'courseModal');
                    $("#courseModal").attr('set-id', $(this).attr("set-id"));
                    $("#courseModal").modal('show');
                },
                showsubsetCourseSearch: function () {
                    $(".modal").attr('id', 'subsetcourseModal');
                    $("#subsetcourseModal").attr('set-id', $(this).attr("set-id"));
                    $("#subsetcourseModal").attr('subset-id', $(this).attr("subset-id"));
                    $("#subsetcourseModal").modal('show');
                },

                addNewSet: function () {
                    var data = [];
                    data['setid'] = '';
                    $.ajax({
                        url: '../add_set.php',
                        data: {action : 'set'},
                        success: function (data) {
                            $("#setaccordion").append(data);
                        }

                    });
                },
                addNewsubSet: function () {
                    var data = [];
                    var setid = $(this).attr('set-id');
                    data['setid'] = '';
                    $.ajax({
                        url: '../add_set.php',
                        data: {action : 'subset', setid : setid},
                        success: function (data) {
                            $(".subsetdata-" + setid).append(data);
                        }

                    });
                },
                removeSet: function (e) {
                    e.preventDefault();
                    var setid = $(this).attr('set-id');
                    $('#setcontainer').append('<input type="hidden" name="removeprogramsets[]" value=' + setid + ' />');
                    $('#' + setid).remove();
                },
                removeSetEdit: function (e) {
                    e.preventDefault();
                    var setid = $(this).attr('set-id');
                    str.get_strings([
                        {'key': 'confirm'},
                        {'key': 'deletewarning', component: 'local_learningpointsystem'},
                        {'key': 'yes'},
                        {'key': 'no'}
                    ]).done(function (s) {
                        notification.confirm(s[0], s[1], s[2], s[3], function () {
                            $('#setcontainer').append('<input type="hidden" name="removeprogramsets[]" value=' + setid + ' />');
                            $('#' + setid).remove();
                            $.ajax({
                                url: '../add_row.php',
                                data: {delete: setid,
                                    action: 'deleteset'},
                                success: function (data) {

                                }

                            });
                        });
                    }).fail(notification.exception);
                },
                removeSetCourse: function (e) {
                    e.preventDefault();
                    var setcourseid = $(this).attr('remove-set-course');
                    var setinfo = setcourseid.split('-');
                    $('#' + setcourseid).remove();
                    $('#setcontainer').append('<input type="hidden" name="set[' + setinfo[1] + '][deletecourse][' + setinfo[2] + ']" value=' + setinfo[2] + ' />');
                },
                
                removeSetCourseEdit: function (e) {
                    e.preventDefault();
                    var setcourseid = $(this).attr('remove-set-course');
                    str.get_strings([
                        {'key': 'confirm'},
                        {'key': 'deletewarning', component: 'local_learningpointsystem'},
                        {'key': 'yes'},
                        {'key': 'no'}
                    ]).done(function (s) {
                         notification.confirm(s[0], s[1], s[2], s[3], function () {
                        var setinfo = setcourseid.split('-');
                        $('#' + setcourseid).remove();
                        $.ajax({
                            url: '../add_row.php',
                            data: {delete: setinfo[1],
                                   courseid: setinfo[2],
                                   action: 'deletesetcourse'},
                            success: function (data) {

                            }

                        });
                          });
                    }).fail(notification.exception);
                }
                ,
                moveSetCourseEdit: function (e) {
                    e.preventDefault();
                    var setcourseid = $(this).attr('move-set-course');
                    var courseaction = $(this).attr('action');
                    var setinfo = setcourseid.split('-');
                    var idset = $(this).parent().parent().parent().parent().parent().attr('class');
                    $.ajax({
                        url: '../add_row.php',
                        data: {setid: setinfo[1],
                            courseid: setinfo[2],
                            sortorder: setinfo[3],
                            courseaction: courseaction,
                            action: 'movecourse'},
                        success: function (data) {
                            $('.' + idset).load(' .' + idset);
                        }

                    });
                }
                ,
                select_or_deselectAllCourseItems: function () {

                    if ($(this).is(":checked")) {

                        $("[course-set='" + $(this).attr('course-set') + "'].activitiesitemslist input[type=checkbox]").attr("checked", true);
                    } else {

                        $("[course-set='" + $(this).attr('course-set') + "'].activitiesitemslist input[type=checkbox]").attr("checked", false);
                    }

                },

                disable_or_enable_activties_items: function () {

                    if ($(this).val()) {

                        $("[course-set='" + $(this).attr('course-set') + "'].activitiesitemslist input[type=checkbox]").attr("disabled", true);
                    } else {

                        $("[course-set='" + $(this).attr('course-set') + "'].activitiesitemslist input[type=checkbox]").attr("disabled", false);
                    }

                },

                program_validation: function () {},

                  program_deletion: function () {
                    Y.all(".deleteprogram").on('click', function (e) {
                        var args = {'url': e.currentTarget.get('href'),
                            'message': '<p>Are you sure you want to delete. <br></p>'};
                        M.util.show_confirm_dialog(e, args);
                        return false;
                    });
                },
                
                disablelinks: function () {
                    var id = $('#programid').val();
                    if (id == 0) {
                        $(".program-setup-container a").each(function () {
                            if ($(this).hasClass("nav-link")) {
                                $(this).removeAttr("href");
                            }
                        });
                    }
                }
                

            };
            return {
                setup: manager.setup
            };
        });