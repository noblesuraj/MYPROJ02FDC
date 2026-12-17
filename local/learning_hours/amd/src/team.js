/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
define(['jquery'], function ($) {
    return {
        init: function () {
        $('.team').on('click', function () { 
            var userid = $(this).attr('userid');
            var learningid = $(this).attr('learninghurs');;
            var idnumber = $(this).attr('idnumber');
            var tog_div = '#user_' + userid + '_' + learningid;
            if (!$(tog_div).is(':empty')) {
                $(tog_div).toggle();
            }
            if (userid !== '') {
                var WAITICON = {'pix': "i/loading_small", 'component': 'moodle'};
                var loader = $('<img />')
                        .attr('src', M.util.image_url(WAITICON.pix, WAITICON.component))
                        .addClass('spinner')
                        .addClass('iconsmall');
                $('#user_' + userid + '_' + learningid).html('<div class="text-center">' + loader.get(0).outerHTML + '</div>');
//         $('#user_' + userid +'_'+training).toggle();
                $.ajax({
                    url: 'myteam.php',
                    data: {'userid': userid,
                        'learningid': learningid,
                        'pfnumber': idnumber},
                    success: function (data) {
                        $('#user_' + userid + '_' + learningid).html(data);
                    }

                });
            }
         });    
        }
    };
});

