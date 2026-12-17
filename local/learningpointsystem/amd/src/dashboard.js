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
        function ($) {
            function updateAllProgress() {
                $('.progress-container').each(function () {
                    const $container = $(this);
                    const progress = parseFloat($container.data('progress'));
                    const total = parseFloat($container.data('total'));

                    const percent = (progress / total) * 100;
                    const $circle = $container.find('.progress-bar');
                    const $text = $container.find('.progress-text');

                    const circumference = 2 * Math.PI * 60;
                    const offset = circumference - (percent / 100) * circumference;

                    $circle.css('stroke-dashoffset', offset);
                    $text.text(progress.toFixed(1));
                });
            }
            // ticker start.
            $(document).ready(function () {
                function counterMarks() {
                    setTimeout(function () {
                        $('.hours').removeClass('counterrunning');
                    }, 3000);
                    $('.hours').addClass('counterrunning');
                    $('.hours').each(function () {
                        var countval = $(this).text();
                        if (countval.split(".")[1]) {
                            var vallength = countval.split(".")[1].length;
                        }
                        $(this).prop('Counter', 0).animate({
                            Counter: $(this).text()
                        }, {
                            duration: 3000,
                            easing: 'swing',
                            step: function (now) {
                                $(this).text(parseFloat(now).toFixed(vallength));
                            }
                        });
                    });
                }
                counterMarks();
                $('#points-tab').on('click', function (e) {
                    if (!$('.hours').hasClass('counterrunning')) {
                        counterMarks();
                    }
                });
                $(document).on('click', "#back-tabs", function (e) {
                    if (!$('.hours').hasClass('counterrunning')) {
                        counterMarks();
                    }
                });
            });
            // ticker end.

            var manager = {
                setup: function () {

                    $("#popupnotify").fadeIn("slow");
                    $(".dismiss").click(function () {
                        $("#popupnotify").fadeOut("slow");
                    });

                    $(document).on('click', "#set-tab", manager.showsetcourses);
                    $(document).on('click', "#back-tabs , .point-hours-class, #badges-tab", manager.showtabs);
                    $(document).on('click', ".haschild", manager.show_user_team);
                    updateAllProgress();
                },
                showsetcourses: function () {
                    var setid = $(this).attr('setid');
                    var programid = $(this).attr('programid');
                    var userid = $(this).attr('userid');
                    var action = "showsetcourses";
                    $("#myTabContent").hide();
                    $("#points-tab").removeClass("point-hours-class");
                    var WAITICON = {'pix': "i/loading_small", 'component': 'moodle'};
                    var loader = $('<img />')
                            .attr('src', M.util.image_url(WAITICON.pix, WAITICON.component))
                            .addClass('spinner')
                            .addClass('large');
                    $('.setcourses-display').html('<div class="text-center">' + loader.get(0).outerHTML + '</div>');
                    $.ajax({
                        url: 'add_row.php',
                        data: {'programid': programid,
                            'setid': setid,
                            'userid': userid,
                            'action': action},
                        success: function (data) {
                            $('.setcourses-display').html(data);
                            $("#points-tab").addClass("point-hours-class");
                        }

                    });
                },
                showtabs: function () {
                    $('.setcourses-display').html('');
                    $("#myTabContent").show();
                },
                show_user_team: function () {
                    var userid = $(this).attr('userid');
                    var program = $(this).attr('program');
                    var idnumber = $(this).attr('idnumber');
                    var tog_div = '#user_' + userid + '_' + program;
                    if (!$(tog_div).is(':empty')) {
                        $(tog_div).toggle();
                    }
                    if (userid !== '') {
                        var WAITICON = {'pix': "i/loading_small", 'component': 'moodle'};
                        var loader = $('<img />')
                                .attr('src', M.util.image_url(WAITICON.pix, WAITICON.component))
                                .addClass('spinner')
                                .addClass('iconsmall');
                        $('#user_' + userid + '_' + program).html('<div class="text-center">' + loader.get(0).outerHTML + '</div>');
                        $.ajax({
                            url: 'myteam.php',
                            data: {'userid': userid,
                                'programid': program,
                                'pfnumber': idnumber},
                            success: function (data) {
                                $('#user_' + userid + '_' + program).html(data);
                            }

                        });
                    }
                }
            };
            return {
                setup: manager.setup
            };
        });