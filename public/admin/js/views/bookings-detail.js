/**
 * Created by kbin on 9/1/2018.
 */
(function($) {

    'use strict';

    // ==========================================================================================
    // Assign cleaner
    // ==========================================================================================

    var assign_url, order_id, cleaner, cleaner_id;

    $('.assign-row').click(function() {

        assign_url = $(this).data('url');
        order_id = $(this).data('order-id');
        cleaner = $(this).data('cleaner');
        cleaner_id = cleaner['id'];

        // show dialog
        $('#confirm_dialog').modal('show');
    });

    $('.confirm-ok').click(function(){

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: assign_url,
            type: 'post',
            dataType: 'json',
            data: {
                cleaner_id: cleaner_id,
                order_id: order_id
            },
            success: function(data) {
                if(data.success){
                    window.location.reload();
                }
            },
            error : function(data){
                showAlert('Error!', 'Error occurred', 'danger');
            }
        });
    });

    $('.confirm-cancel').click(function(){
        $('#confirm_dialog').modal('hide');
        $('#cancel_dialog').modal('hide');
        window.location.reload();
    });

    $('.booking-cancel').click(function(){
        window.location.href = $(this).data('url');
    });

    $('.send_booking_email_btn').click(function(event) {
        $('#previewMailModal').modal('show');
        $('#email_error').css('display', 'none');
        $('#subject_error').css('display', 'none');
    });

    $('#send_booking_btn').click(function(event) {
        if ($('#mail_to').val() == "") {
            $('#email_error').css('display', 'block');
            return false;
        }else{
            $('#email_error').css('display', 'none');
        }

        if ($('#mail_subject').val() == "") {
            $('#subject_error').css('display', 'block');
            return false;
        }else{
            $('#subject_error').css('display', 'none');
        }

        $('#send_booking_email').submit();
    });

    /*---------------------------------------------------------/
     Bootstrap Confirmation
    /-------------------------------------------------------- */
    $('.confirmation-callback').confirmation({
        title: "Select mode",
        btnOkLabel: "Forever",
        btnCancelLabel: "One Time",
        onConfirm: function() {

            // cancel forever
            window.location.href = this.forever;
        },
        onCancel: function() {

            // cancel for this time
            window.location.href = this.onetime;
        }
    });

    // ==========================================================================================
    // show error message
    // ==========================================================================================

    function showAlert(title, message, type) {

        var notice = new PNotify({
            title: title,
            text: message,
            type: type,
            addclass: 'click-2-close',
            hide: true,
            buttons: {
                closer: true,
                sticker: false
            }
        });

        notice.get().click(function() {
            notice.remove();
        });
    }

}).apply(this, [jQuery]);