/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

function  addrow(id) {
    var setid = id;

    $.ajax({
        url: '../add_row.php',
        data: {setid: setid},
        success: function (data) {
            var test = '#setpointcontainer' + setid;
            $(test).append(data);
        }

    });

}


function myteam(userid, training, idnumber) {
    var userid = userid;
    var training = training;
    var idnumber = idnumber;
    var tog_div = '#user_' + userid + '_' + training;
    if (!$(tog_div).is(':empty')) {
        $(tog_div).toggle();
    } 
    if (userid !== '') {
        var WAITICON = {'pix':"i/loading_small",'component':'moodle'};
        var loader = $('<img />')
                .attr('src', M.util.image_url(WAITICON.pix, WAITICON.component))
                .addClass('spinner')
                .addClass('iconsmall');
        $('#user_' + userid +'_'+training).html('<div class="text-center">'+ loader.get(0).outerHTML + '</div>');
//         $('#user_' + userid +'_'+training).toggle();
        $.ajax({
            url: 'myteam.php',
            data: {'userid': userid,
                'trainingid': training,
                'pfnumber': idnumber},
            success: function (data) {
                $('#user_' + userid +'_'+training).html(data);
            }

        });
    }
}
