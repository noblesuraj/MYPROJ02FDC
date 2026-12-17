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
                    $('#courseModal').on('hide.bs.modal', manager.showselectedCourses);
                    $("#id_addset").click(manager.addNewSet);
                    $('body').on('click', '.checkall', manager.select_or_deselectAllCourseItems);
                    $('body').on('change', '.numberofactivityitems', manager.disable_or_enable_activties_items);
                    $('body').on('click', '.removeset', manager.removeSet);
                    $('body').on('click', '.removesetedit', manager.removeSetEdit);
                    $('body').on('click', '.removesetcourse', manager.removeSetCourse);
                    $('body').on('click', '.removesetcourseedit', manager.removeSetCourseEdit);
                    $('body').on('click', '.movesetcourseedit', manager.moveSetCourseEdit);
                    manager.training_deletion();
                }
                ,
                showselectedCourses: function () {
                    var courselist = [];
                    var set_id = $(this).attr('set-id');
                    $(".form-autocomplete-selection .badge").each(function () {

                        courselist.push($(this).attr("data-value"));

                    });

                    //$("#setcontainer #"+ set_id + " .set_courses").html(courselist.toString());
                    manager.showActivitiesItems(courselist.toString(), set_id);


                },

                showActivitiesItems: function (courseslist, set_id) {

                    if (courseslist) {
                        var request = {

                            methodname: 'local_pointsystem_get_activities_list',
                            args: {
                                courseids: courseslist,
                                setid: set_id
                            },
                            done: function (data) {

                                var activitieslist = [];
                                /*var data = $.map(data, function (value) {
                                 return [value];
                                 });*/

                                activitieslist['courses'] = data;
                                activitieslist['setid'] = set_id;
                                $("#setcontainer #" + set_id + " .set_courses").html(data);
                                /*Templates.render('local_pointsystem/set_course_activities', activitieslist).done(function (data) {
                                 
                                 $("#setcontainer #"+ set_id + " .set_courses").html(data);
                                 });*/
                            }


                        };
                        Ajax.call([request]);
                    }
                },

                showCourseSearch: function () {
                    $("#courseModal").attr('set-id', $(this).attr("set-id"));
                    $("#courseModal").modal('show');
                },

                addNewSet: function () {
                    var data = [];
                    data['setid'] = '';
                    //Templates.render('local_pointsystem/training_set', []).done(function (data) {

                    //$("#setcontainer").append(data);
                    $.ajax({
                        url: '../add_set.php',
                        data: {},
                        success: function (data) {
                            $("#setaccordion").append(data);
                        }

                    });
                    // });

                }
                ,
                removeSet: function (e) {
                    e.preventDefault();
                    var setid = $(this).attr('set-id');
                    $('#setcontainer').append('<input type="hidden" name="removetrainingsets[]" value=' + setid + ' />');
                    $('#' + setid).remove();
                },
                removeSetEdit: function (e) {
                    e.preventDefault();
                    var setid = $(this).attr('set-id');
                    $('#setcontainer').append('<input type="hidden" name="removetrainingsets[]" value=' + setid + ' />');
                    $('#' + setid).remove();
                    $.ajax({
                        url: '../add_row.php',
                        data: {delete: setid,
                               action: 'deleteset'},
                        success: function (data) {

                        }

                    });
                },
                removeSetCourse: function (e) {
                    e.preventDefault();
                    var setcourseid = $(this).attr('remove-set-course');
                    var setinfo = setcourseid.split('-');
                    $('#' + setcourseid).remove();
                    $('#setcontainer').append('<input type="hidden" name="set[' + setinfo[1] + '][deletecourse][' + setinfo[2] + ']" value=' + setinfo[2] + ' />');
                }
                ,
                removeSetCourseEdit: function (e) {
                    e.preventDefault();
                    var setcourseid = $(this).attr('remove-set-course');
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
                   // $('#setcontainer').append('<input type="hidden" name="set[' + setinfo[1] + '][deletecourse][' + setinfo[2] + ']" value=' + setinfo[2] + ' />');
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

                training_validation: function () {},

                  training_deletion: function () {
                    Y.all(".deletetraining").on('click', function (e) {
                        var args = {'url': e.currentTarget.get('href'),
                            'message': '<p>Are you sure you want to delete. <br></p>'};
                        M.util.show_confirm_dialog(e, args);
                        return false;
                    });
                }

            };
            return {
                setup: manager.setup
            };
        });