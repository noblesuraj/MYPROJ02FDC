/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

define(['jquery'], function ($) {
    
    return {
        popup: function () {
            $(document).ready(function () {

                $(document).on('change', '#selectcategory', function (e) {
                    e.preventDefault();
                    var category = $(this).val();
                    var status = 'selectcourses';
                    var popupid = $('#popupid').val();
                    var ajaxurl = $('.ajaxurl').attr('value');
                     $.ajax({
                            type: 'POST',
                            data: {'popupid': popupid, 'category': category, 'status': status},
                            url: ajaxurl,
                            success: function (data) {
                                var result = JSON.parse(data);
                                if(result.courseoptions != ''){
                                    $('#selectcourse').html(result.courseoptions);
                                    $('#selectcourse').attr("size", '11');
                                }else{
                                    $('#selectcourse').html(result.courseoptions);
                                    $('#selectcourse').attr("size", '1');
                                }
                                
                            }
                        });
                });
                
                $(document).on('click', '.deletepopup', function (e) {
                    e.preventDefault();
                    var popupid = $(this).attr('popupid');
                    var status = 'deletepopup';
                    var ajaxurl = $('.ajaxurl').attr('value');
                    
                     $.ajax({
                            type: 'POST',
                            data: {'popupid': popupid, 'status': status},
                            url: ajaxurl,
                            success: function (data) {
                                result = JSON.parse(data);
                                $('.modal-body-data').html(result.deletealert);
                                $('.modal-title').html(result.title);
                                $('#basicModal').modal('toggle');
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
