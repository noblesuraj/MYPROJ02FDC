/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
require(['jquery'], function ($) {
    $(document).ready(function () {
        $(".addtabs").on('click', function () {
            var id = $(this).attr('catid');
            var title = $(this).attr('tilename');
            $('.modal-body').load('popup.php?catid=' + id, function () {
                $("#myModalLabel").html("<h4>" + title + "</h4>");
                $('#basicModal').modal({show: true});
            });
        });

        $(".edittabs").on('click', function () {
            var tabid = $(this).attr('tabid');
            var catid = $(this).attr('catid');
            var title = $(this).attr('tilename');
            $('.modal-body').load('popup.php', {catid: catid, tabid: tabid}, function ($response) {
                $("#btnSave").html('Update');
                $("#btnSave").val('update');
                $("#myModalLabel").html("<h4>" + title + "</h4>");
                $('#basicModal').modal({show: true});
            });
        });

        $('#btnSave').on('click', function () {
            $('#btnSave').attr("disabled", true);
            if ($("#tabname").val() === '') {
                alert('Name can not be empty.');
                $('#btnSave').attr("disabled", false);
                return false;
            }
            var tabid = $("#tabId").val();
            var data = $('#tabdata').serialize();
            $.ajax({
                data: data,
                type: "post",
                url: "tabs.php?tabid=" + tabid,
                success: function (res) {
                        window.location = window.location.href;
                }

            });
        });
        YUI().use('node-base', function (Y) {
            function init() {
                Y.all(".deletetab").on('click', function (e) {
                    var args = {'url': e.currentTarget.get('href'),
                        'message': 'Are you sure you want to delete. <b>'};
                    M.util.show_confirm_dialog(e, args);
                    return false;

                });
            }

            Y.on("domready", init);
        });
        $('#btnClose').click(function () {
             $('#btnSave').attr("disabled", false);
            $("#btnSave").html('Save changes');
        });
        $(".nav-tabs a").click(function () {
            $(this).tab('show');
        });
    });
});
