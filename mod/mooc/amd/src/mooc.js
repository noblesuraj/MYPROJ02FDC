/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

define(['jquery'], function ($) {

    return {
        filterandpagination: function () {
            $(document).ready(function () {
                $(document).on('click', '.page-link', function (e) {
                    e.preventDefault();
                    var page_val = $(this).attr('href');
                    var page_val = page_val.match(/(\d+)/g);
                    var page_val = $.trim(page_val);
                    var page_val = parseInt(page_val);
                    if (isNaN(page_val)) {
                        e.preventDefault();
                    } else {
                        var pfnumber = $('#pfnumberfilter').val();
                        var statusid = $('#statusid').val();
                        var moduleid = $('#pfnumberfilter').attr('moduleid');
                        var moocid = $('#pfnumberfilter').attr('moocid');
                        var status = 'filters_and_pagination';
                        var ajaxurl = $('.ajaxurl').val();
                        var checked = [];
                        $.each($("input.mark_checkbox:checked"), function () {
                            checked.push($(this).val());
                        });
                        var successrow = [];
                        $('i.successrow').each (function () {
                            successrow.push($(this).val());
                         });

                        if(checked.length == successrow.length){
                            var WAITICON = {'pix': "i/loading_small", 'component': 'moodle'};
                            var loader = $('<img />')
                                    .attr('src', M.util.image_url(WAITICON.pix, WAITICON.component))
                                    .addClass('spinner')
                                    .addClass('iconsmall');
                            $('.mark-container').html('<div class="text-center">' + loader.get(0).outerHTML + '</div>');
                        }   
                        
                        $('.page-item').removeClass('active');
                        $(this).addClass('active');
                        $.ajax({
                            type: 'POST',
                            data: {successrow: successrow, checked: checked, statusid: statusid, moocid: moocid, moduleid: moduleid, pfnumber: pfnumber, page_val: page_val,
                                action: status},
                            url: ajaxurl,
                            success: function (data) {
                                var result = JSON.parse(data);
                                if (result.alert) {
                                    $('.modal-body-data').html(result.alert);
                                    $('.modal-title').html(result.title);
                                    $('#basicModal').modal('toggle');
                                }
                                $('.mark-container').html(result.table);
                            },
                            error: function (data) {
                                alert('Something went wrong');
                            }
                        });
                    }
                });


                $(document).on('keyup', '#pfnumberfilter', function () {
                    var moduleid = $(this).attr('moduleid');
                    var moocid = $(this).attr('moocid');
                    var statusid = $('#statusid').val();
                    var pfnumber = $('#pfnumberfilter').val();
                    var status = 'filters_and_pagination';
                    var ajaxurl = $('.ajaxurl').val();
                    var checked = [];
                    $.each($("input.mark_checkbox:checked"), function () {
                        checked.push($(this).val());
                    });
                    var successrow = [];
                    $('i.successrow').each (function () {
                        successrow.push($(this).val());
                     });
                    
                    if(checked.length == successrow.length){
                        var WAITICON = {'pix': "i/loading_small", 'component': 'moodle'};
                        var loader = $('<img />')
                                .attr('src', M.util.image_url(WAITICON.pix, WAITICON.component))
                                .addClass('spinner')
                                .addClass('iconsmall');
                        $('.mark-container').html('<div class="text-center">' + loader.get(0).outerHTML + '</div>');
                    }
                    
                    $.ajax({
                        type: 'POST',
                        data: {successrow: successrow, checked: checked, statusid: statusid, moocid: moocid, moduleid: moduleid, action: status, pfnumber: pfnumber},
                        url: ajaxurl,
                        success: function (data) {
                            var result = JSON.parse(data);
                            if (result.alert) {
                                $('.modal-body-data').html(result.alert);
                                $('.modal-title').html(result.title);
                                $('#basicModal').modal('toggle');
                            }
                            $('.mark-container').html(result.table);
                        },
                        error: function (data) {
                            alert('Something went wrong');
                        }
                    });
                });

                $(document).on('change', '#statusid', function () {
                    var moduleid = $(this).attr('moduleid');
                    var moocid = $(this).attr('moocid');
                    var statusid = $('#statusid').val();
                    var pfnumber = $('#pfnumberfilter').val();
                    var status = 'filters_and_pagination';
                    var checked = [];
                    $.each($("input.mark_checkbox:checked"), function () {
                        checked.push($(this).val());
                    });
                    var successrow = [];
                    $('i.successrow').each (function () {
                        successrow.push($(this).val());
                     });
                    
                    if(checked.length == successrow.length){
                        var WAITICON = {'pix': "i/loading_small", 'component': 'moodle'};
                        var loader = $('<img />')
                                .attr('src', M.util.image_url(WAITICON.pix, WAITICON.component))
                                .addClass('spinner')
                                .addClass('iconsmall');
                        $('.mark-container').html('<div class="text-center">' + loader.get(0).outerHTML + '</div>');
                    }

                    var ajaxurl = $('.ajaxurl').val();
                    $.ajax({
                        type: 'POST',
                        data: {successrow: successrow, checked: checked, statusid: statusid, moocid: moocid, moduleid: moduleid, action: status, pfnumber: pfnumber},
                        url: ajaxurl,
                        success: function (data) {
                            var result = JSON.parse(data);
                            if (result.alert) {
                                $('.modal-body-data').html(result.alert);
                                $('.modal-title').html(result.title);
                                $('#basicModal').modal('toggle');
                            }
                            $('.mark-container').html(result.table);
                        },
                        error: function (data) {
                            alert('Something went wrong');
                        }
                    });
                });


                $(document).on('change', '.markallonpage', function () {
                    $("input.mark_checkbox").prop('checked', $(this).prop("checked"));
                });


                $(document).on('click', '#continue', function () {
                    var moduleid = $(this).attr('moduleid');
                    var moocid = $(this).attr('moocid');
                    var statusid = $(this).attr('statusid');
                    var pfnumber = $(this).attr('pfnumber');
                    var page = $(this).attr('page');
                    var status = 'filters_and_pagination';

                    var WAITICON = {'pix': "i/loading_small", 'component': 'moodle'};
                    var loader = $('<img />')
                            .attr('src', M.util.image_url(WAITICON.pix, WAITICON.component))
                            .addClass('spinner')
                            .addClass('iconsmall');
                    $('.mark-container').html('<div class="text-center">' + loader.get(0).outerHTML + '</div>');

                    var ajaxurl = $('.ajaxurl').val();
                    $.ajax({
                        type: 'POST',
                        data: {page_val: page, statusid: statusid, moocid: moocid, moduleid: moduleid, action: status, pfnumber: pfnumber},
                        url: ajaxurl,
                        success: function (data) {
                            var result = JSON.parse(data);
                            $('#basicModal').modal('toggle');
                            $('.mark-container').html(result.table);
                        },
                        error: function (data) {
                            alert('Something went wrong');
                        }
                    });
                });


            });
        }
    } //return function ends here
});  //define jquery funation ends here
