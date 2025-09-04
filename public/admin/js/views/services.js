/**
 * Created by kbin on 8/31/2018.
 */
(function($) {

    'use strict';

    var serviceDataTable = null;
    var datatableInit = function() {
        serviceDataTable = $('#service_datatable').dataTable();
    };

    $(function() {
        datatableInit();
    });

    var last_clicked_service = null;
    var delete_url = null;
    var selected_ele = null;
    var selected_row = null;
    $('.confirmation-callback').click(function () {
        last_clicked_service = $(this).data("service");
        delete_url = $(this).data("deletehref");
        selected_row = $(this).data("deleterow");
        selected_ele = $(this);
    });

    $('.confirmation-callback').confirmation({
        btnOkLabel:"Yes",
        btnCancelLabel:"No",
        title: "Delete this service?",
        singleton: true,
        popout: true,

        onConfirm: function (e) {
            $.ajax({
                url: delete_url,
                method: 'get',
                dataType: 'json',
                success: function(data) {
                    if(data.success){
                        serviceDataTable.fnDeleteRow( selected_row );
                    } else {

                    }
                },
                error : function(data){
                    alert(("[TECHNICAL ERROR]"));
                }
            });
        }
    });


}).apply(this, [jQuery]);
