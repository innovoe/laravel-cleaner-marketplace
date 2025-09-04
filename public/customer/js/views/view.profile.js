/**
 * Created by kci on 8/23/2018.
 */

(function($) {

    'use strict';

    // ==========================================================================================
    //for caret review
    // ==========================================================================================

    $('.company-detail, .add-card').click(function() {
        if($(this).attr('aria-expanded') == "false"){
            $(this).children().removeClass('fa-caret-right');
            $(this).children().addClass('fa-caret-down');
        } else {
            $(this).children().addClass('fa-caret-right');
            $(this).children().removeClass('fa-caret-down');
        }
        return true;
    });

    $('.card-name').click(function() {
        if($(this).hasClass('btn-primary')){
            $(this).removeClass('btn-primary');
            $(this).addClass('btn-default');
        } else {
            $('.card-name').each(function() {
                if($(this).hasClass('btn-primary')){
                    $(this).removeClass('btn-primary');
                    $(this).addClass('btn-default');
                } else {

                }
            });
            $(this).removeClass('btn-default');
            $(this).addClass('btn-primary');
        }
    });

    $('.profile-menu').click(function() {
        // scroll to top
        $('body, html').animate({
            scrollTop: 0
        }, 600, false);
        return true;
    });

    // alert close
    $('.close', '.alert').click(function(){
        $(this).parent().addClass('hidden');
    });

    // ==========================================================================================
    // save profile
    // ==========================================================================================

    $('#save_profile').click(function(){

        var save_url   = $(this).data('url');
        var first_name = $('#first_name').val();
        var last_name   = $('#last_name').val();
		var newsletter_check = $("#newsletter_check").val();
	   // var mobile      = $('#mobile').val();
        var address = $('#address').val();
        var company_phone = $('#company_phone').val();
        var billing_address = $('#billing_address').val();
        var vat_number = $('#vat_number').val();
        var register_number = $('#register_number').val();
        var purchase_order = $('#purchase_order').val();				
		var company_email  = $('#company_email_address').val();
		
		var numberlenght = $('#mobile').val();	
		var no_length= numberlenght.length;
		if(no_length==12 && numberlenght.substring(0, 1)==0){
			var mobile =numberlenght;
			
			
		} else if(no_length==12 && numberlenght.substring(0, 2)==44){
			var mobile =numberlenght;
			
		} else{
            
            $('span.msg1').html("Mobile Number should be 12 digits included 0 or 44");
			//alert("number is not coorect");
		}	
		    // check if empty...
        if((first_name == '') && (last_name == '') && (mobile == '') && (address == '') && (company_phone == '') &&
            (billing_address == '') && (vat_number == '') && (register_number == '') && (purchase_order == '') && (company_email == '')){
            return;
        }

        // save profile values
        $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: save_url,
            type: 'post',
            dataType: 'json',
            data: {
                first_name: first_name,
                last_name: last_name,
                phone: mobile,
                address: address,
                company_phone: company_phone,
                billing_address: billing_address,
                vat_number: vat_number,
                register_number: register_number,
                purchase_order: purchase_order,								
				company_email: company_email,
				newsletter_check: newsletter_check
            },
            success: function(data) {
                if(data.success){
                    showAlert('success', ' Profile information has been saved correctly now.');
                }
            },
            error : function(data){
                showAlert('warning', " Can't save profile information due to occur some issues.");
            }
        });

    });
    // ==========================================================================================
    // save setting
    // ==========================================================================================

    $('#save_setting').click(function() {

        var save_url = $(this).data('url');

        // save setting
        $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: save_url,
            type: 'post',
            dataType: 'json',
            data: {
                work_days: $('#work_days').val(),
                notify_val: $('#notify_val').val(),
                miles: $('#miles').val(),
                unavailable_dates: $("#unavailable_date").val(),
            },
            success: function(data) {
                if(data.success){
                    showAlert('success', ' Setting information has been saved correctly now.');

                    if($('#notify_val').val() == '1'){

                        var childElement = $('#messages').find('li');
                        if(childElement.length > 0){
                            $('#mailbox-email-list').removeClass('hidden');
                            $('.message-alert').addClass('hidden');
                            return;
                        }
                    }

                    $('#mailbox-email-list').addClass('hidden');
                    $('.message-alert').removeClass('hidden');
                }
            },
            error : function(data){
                showAlert('warning', " Can't save setting information due to occur some issues.");
            }
        });
    });

    // ==========================================================================================
    // show alert
    // ==========================================================================================

    function showAlert(type, msg)
    {
        if(type == 'success'){
            $('.alert-danger').addClass('hidden');
            $('.alert-success').removeClass('hidden');
            $('.alert-success').find('.msg').html(msg);

        }else{
            $('.alert-success').addClass('hidden');
            $('.alert-danger').removeClass('hidden');
            $('.alert-danger').find('.msg').html(msg);
        }

        $('body, html').animate({ scrollTop: 60}, 600, false);
    }

    // ==========================================================================================
    // filter booking(upcoming, previous)
    // ==========================================================================================

    $('#fnBookStyle').change(function(){
        var selText = $(this).val();
        window.location = $(this).data('url') + '/' + selText;
    });

    // show cancel dialog
    $('.cancel-row').click(function(){
        var bookingId = $(this).data('id');
        var mode      = $(this).data('mode');
        //$('#cancelBookId').val(bookingId);
        $('.cancelBookId').val(bookingId);

        if (mode == 'single'){
            var bookingDate = $(this).data('book');
            $('#cancelling_date').val(bookingDate);
            $('#cancelDialog').modal('show');
        }else{
            
            var highlightDay = $(this).children('.fa-times').attr('data-highlight');
            var latestTime   = $(this).children('.fa-times').attr('data-latestTime');

            $("#repeat_choose_booking").datepicker({
                startFromTomorrow: true,
                maxViewMode: 0,
                daysOfWeekHighlighted:highlightDay,
                latestTime:latestTime
            });

            $('#repeatCancelDialog').modal('show');
        }
    });

    // show day dialog
    $('.day-row').click(function(){
        $('#cancel_button_group').css('display', 'none');
        var bookingId = $(this).data('id');
        $('#cancelBook').val(bookingId);

        var highlightDay = $(this).attr('data-highlight');
        var latestTime   = $(this).attr('data-latestTime');

        $("#amend_choose_booking").datepicker({
            startFromTomorrow: true,
            maxViewMode: 0,
            daysOfWeekHighlighted:highlightDay,
            latestTime:latestTime,
        }).on("change", function() {
            $('#cancel_button_group').css('display', 'block');
        });

        $('#dayDialog').modal('show');
    });

    $('#cancel_that_day').click(function(event) {
        var url        = $('#amend_cancel_form').attr('action');
        var formData   = $('#amend_cancel_form').serialize();
        var profileUrl = $(this).attr('data-url');

        $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: url,
            type: 'post',
            dataType: 'json',
            data: {
                formData: formData,
                mode: 1
            },
            success: function(data) {
                if(data.success == 1){
                    $('#dayDialog').modal('hide');
                    $('#amendConfirmSingleDialog').modal('show');
                    $.ajax({
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                        url: profileUrl,
                        type: 'post',
                        dataType: 'json',
                        data: {},
                        success: function(data) {
                            if(data.success == 1){
                                $('#customer_profile_parent').empty();
                                $('#customer_profile_parent').append(data.html);
                            }
                        }
                    });             
                }
            }
        });
    });

    $('#cancel_repeat_day').click(function(event) {
        var url        = $('#amend_cancel_form').attr('action');
        var formData   = $('#amend_cancel_form').serialize();
        var profileUrl = $(this).attr('data-url');

        $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: url,
            type: 'post',
            dataType: 'json',
            data: {
                formData: formData,
                mode: 2
            },
            success: function(data) {
                if(data.success == 1){
                    $('#dayDialog').modal('hide');
                    $('#cancelConfirmSingleDialog').modal('show');
                    $.ajax({
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                        url: profileUrl,
                        type: 'post',
                        dataType: 'json',
                        data: {},
                        success: function(data) {
                            if(data.success == 1){
                                $('#customer_profile_parent').empty();
                                $('#customer_profile_parent').append(data.html);
                            }
                        }
                    });             
                }
            }
        });
    });

    $('#daysList').change(function(){
        var selObj = this.options[this.selectedIndex].value;
        $('#cancelDay').val(selObj);
    });

    $('#modeList').change(function(){
        var selObj = this.options[this.selectedIndex].value;
        $('#cancelMode').val(selObj);
    });

    // show cleaner dialog
    $('.cleaner-row').click(function(){

        // pick cleaner
        var imageUrl = $(this).data('image');
        var cleaner = $(this).data('cleaner');

        var pick_group = $('#pick-cleaner');
        pick_group.data('id', cleaner['id']);
        $('.cleaner-img', pick_group).attr('src', imageUrl);
        $('.cleaner-name', pick_group).html(cleaner['firstname'] + ' ' + cleaner['surname']);
        $('.cleaner-review', pick_group).html(cleaner['review'] + ' / 5');
        $('.cleaner-detail', pick_group).html(cleaner['description']);
        $('#change_cleaner').html('Change Cleaner');

        // use whatsapp
        if(cleaner['detail']['use_whatsapp'] == 1){
            $('.whatsapp-check i', pick_group).addClass('fa-check');
            $('.whatsapp-check i', pick_group).removeClass('fa-times');
        }
        else{
            $('.whatsapp-check i', pick_group).removeClass('fa-check');
            $('.whatsapp-check i', pick_group).addClass('fa-times');
        }

        // cert
        if(cleaner['detail']['cleaning_cert'] == 1){
            $('.cert-check i', pick_group).addClass('fa-check');
            $('.cert-check i', pick_group).removeClass('fa-times');
        }
        else{
            $('.cert-check i', pick_group).removeClass('fa-check');
            $('.cert-check i', pick_group).addClass('fa-times');
        }

        // finish school
        if(cleaner['detail']['finish_school'] == 1){
            $('.school-check i', pick_group).addClass('fa-check');
            $('.school-check i', pick_group).removeClass('fa-times');
        }
        else{
            $('.school-check i', pick_group).removeClass('fa-check');
            $('.school-check i', pick_group).addClass('fa-times');
        }

        // questions
        $('.cleaner-question').html('');
        if(cleaner['questions'].length > 0){
            cleaner['questions'].forEach(function(question){
                var strCheck = (question['answer'] == '1') ? 'fa-check' : 'fa-times' ;
                var strHtml = '<div class="col-md-6">';
                strHtml += '<span class="cleaner-back-check mb-xs"><i class="fa mr-xs ' + strCheck + '"></i>' + question['question'] +  '</span>';
                strHtml += '</div>';
                $('.cleaner-question').append(strHtml);
            });

            $('.cleaner-question').removeClass('hidden');
        } else {
            $('.cleaner-question').addClass('hidden');
        }

        // star
        var str_star = "";
        if(cleaner['review'] > 1)
            str_star += '<i class="fa fa-star"></i>'
        else {
            if(cleaner['review'] >= 0.5)
                str_star += '<i class="fa fa-star-half-full"></i>';
            else
                str_star += '<i class="fa fa-star-o"></i>';
        }

        if(cleaner['review'] > 2)
            str_star += '<i class="fa fa-star"></i>'
        else {
            if(cleaner['review'] >= 1.5)
                str_star += '<i class="fa fa-star-half-full"></i>';
            else
                str_star += '<i class="fa fa-star-o"></i>';
        }

        if(cleaner['review'] > 3)
            str_star += '<i class="fa fa-star"></i>'
        else {
            if(cleaner['review'] >= 2.5)
                str_star += '<i class="fa fa-star-half-full"></i>';
            else
                str_star += '<i class="fa fa-star-o"></i>';
        }

        if(cleaner['review'] > 4)
            str_star += '<i class="fa fa-star"></i>'
        else {
            if(cleaner['review'] >= 3.5)
                str_star += '<i class="fa fa-star-half-full"></i>';
            else
                str_star += '<i class="fa fa-star-o"></i>';
        }

        if(cleaner['review'] >= 5)
            str_star += '<i class="fa fa-star"></i>'
        else {
            if(cleaner['review'] >= 4.5)
                str_star += '<i class="fa fa-star-half-full"></i>';
            else
                str_star += '<i class="fa fa-star-o"></i>';
        }

        $('.cleaner-ranking', pick_group).html(str_star);

        // show picked cleaner
        pick_group.removeClass('hidden');
        $('#comment_choose').addClass('hidden');
        $('.alert-danger').addClass('hidden');

        // selected_cleaner
        var pick_group = $('#selected_cleaner');
        $('.cleaner-img', pick_group).attr('src', imageUrl);
        $('.cleaner-name', pick_group).html(cleaner['fullname']);
        $('.cleaner-review', pick_group).html(cleaner['review'] + ' / 5');
        $('.cleaner-detail', pick_group).html(cleaner['description']);
        $('.cleaner-ranking', pick_group).html(str_star);

        // show dialog
        $('#cleanerDialog').modal('show');
    });

    //Cancel booking
    $('#confirm_cancel_booking').click(function(event) {

        var bookingDate = $('#cancelling_date').val();
        var bookingId   = $('#cancelBookId').val();
        var confirmURL  = $(this).attr('data-confirm');

        $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: confirmURL,
            type: 'post',
            dataType: 'json',
            data: {
                bookingDate: bookingDate,
                bookingId:bookingId,
                mode:'single',
            },
            success: function(data) {
                if (data.display_popup == 1){
                    $('.single-cancel-btn').attr('id', 'cancel_single_booking_btn');
                    $('.buffer_time').text(data.bufferTime);
                    $('.cancel_fee').text(data.cancelFee);
                    $('#cancelFeeModal').modal('show');
                }else{
                    var cancel_url = $('#cancel_single_booking').attr('action');
                    var formData   = $('#cancel_single_booking').serialize();
                    var profileUrl = $(this).attr('data-url');
                    $.ajax({
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                        url: cancel_url,
                        type: 'post',
                        dataType: 'json',
                        data: {
                            formData: formData,
                            afterBufferTime: 0,
                        },
                        success: function(data) {
                            if(data.success == 1){
                                $('#cancelDialog').modal('hide');
                                $('#cancelConfirmSingleDialog').modal('show');
                                $.ajax({
                                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                                    url: profileUrl,
                                    type: 'post',
                                    dataType: 'json',
                                    data: {},
                                    success: function(data) {
                                        if(data.success == 1){
                                            $('#customer_profile_parent').empty();
                                            $('#customer_profile_parent').append(data.html);
                                        }
                                    }
                                });             
                            }
                        }
                    });
                }
            }
        });
    });

    $('body').on('click', '#cancel_single_booking_btn', function(event) {
        $('#cancelFeeModal').modal('hide');
        var cancel_url = $('#cancel_single_booking').attr('action');
        var formData   = $('#cancel_single_booking').serialize();
        var profileUrl = $(this).attr('data-url');
        $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: cancel_url,
            type: 'post',
            dataType: 'json',
            data: {
                formData: formData,
                afterBufferTime: 1,
            },
            success: function(data) {
                if(data.success == 1){
                    $('#cancelDialog').modal('hide');
                    $('#cancelConfirmSingleDialog').modal('show');
                    $.ajax({
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                        url: profileUrl,
                        type: 'post',
                        dataType: 'json',
                        data: {},
                        success: function(data) {
                            if(data.success == 1){
                                $('#customer_profile_parent').empty();
                                $('#customer_profile_parent').append(data.html);
                            }
                        }
                    });             
                }
            }
        });
    });

    $('#confirm_repeat_cancel_booking').click(function(event) {
        var cancel_url = $('#cancel_repeat_booking').attr('action');
        var formData   = $('#cancel_repeat_booking').serialize();
        var profileUrl = $(this).attr('data-url');

        $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: cancel_url,
            type: 'post',
            dataType: 'json',
            data: {
                formData: formData,
            },
            success: function(data) {
                if(data.success == 1){
                    $('#repeatCancelDialog').modal('hide');
                    $('#cancelConfirmSingleDialog').modal('show');
                    $.ajax({
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                        url: profileUrl,
                        type: 'post',
                        dataType: 'json',
                        data: {},
                        success: function(data) {
                            if(data.success == 1){
                                $('#customer_profile_parent').empty();
                                $('#customer_profile_parent').append(data.html);
                            }
                        }
                    });             
                }else{
                    $('#display_cancel_error').removeClass('hide');

                    setTimeout(function() {
                        $('#display_cancel_error').addClass('hide');
                    }, 5000);
                }
            }
        });
    });

    $("#amendConfirmSingleDialog").on('hide.bs.modal', function(){
        var redirect = $('#profileRoute').val();
        window.location.href = redirect;

    });

    $("#cancelConfirmSingleDialog").on('hide.bs.modal', function(){
       var refirect = $('#profileRoute').val(); 
       window.location.href = refirect;
    });

    $('.card-update').on('click', function(event) {
        var cardId         = $(this).data('card-id');
        var url            = $(this).data('card-url');
        var stripe_card_id = $(this).data('id');
        var stripe_cust_id = $(this).data('cust-id');
        $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: url,
            type: 'post',
            dataType: 'json',
            data: {
                cardId: cardId,
            },
            success: function(data) {
                if(data.success == 1){
                   var cardData = $.parseJSON(data.cardData);
                   $('#expriry_month').val(cardData.exp_month);
                   $('#expriry_year').val(cardData.exp_year);
                   $('#card_holder_name').val(cardData.name);
                   $('#card_sur_name').val(cardData.surname);
                   $('#card_business').val(cardData.business);
                   $('#card_postal_code').val(cardData.postal_code);
                   $('#stripe_cus_id').val(stripe_cust_id);
                   $('#stripe_card_id').val(stripe_card_id);
                   $('#card_db_id').val(cardId);
                }
            }
        });
        $('#updateCardDialog').modal('show'); 
    });

    $('#update_card_detail_booking').click(function(event) {
        if ($('#expriry_month').val() == ""){
            $('#expriry_month_errors').text('Expiry Month is required');
            $('#expriry_month_errors').css('color', 'red');
            return false;
        }

        if ($('#expriry_year').val() == ""){
            $('#expriry_year_errors').text('Expiry Year is required');
            $('#expriry_year_errors').css('color', 'red');
            return false;
        }

        if ($('#expriry_year').val() == ""){
            $('#expriry_year_errors').text('Expiry Year is required');
            $('#expriry_year_errors').css('color', 'red');
            return false;
        }

        if ($('#card_holder_name').val() == ""){
            $('#card_holder_name_errors').text('Card holder name is required');
            $('#card_holder_name_errors').css('color', 'red');
            return false;
        }

        if ($('#card_sur_name').val() == ""){
            $('#card_sur_name_errors').text('Card holder surname is required');
            $('#card_sur_name_errors').css('color', 'red');
            return false;
        }

        if ($('#card_postal_code').val() == ""){
            $('#card_postal_code_errors').text('Postal Code is required');
            $('#card_postal_code_errors').css('color', 'red');
            return false;
        }

        var expYear = $('#expriry_year').val();
        var expMonth = $('#expriry_month').val();
        var currentYear = new Date().getFullYear();
        var currentMonth = new Date().getMonth() + 1;
        if (expYear < currentYear) {
            $('#expriry_year_errors').text('The expiration year must be in the future.');
            $('#expriry_year_errors').css('color', 'red');
            return false;
        }
        if (expYear == currentYear && parseInt(expMonth) < currentMonth) {
            // Display error message for invalid expiration date
            $('#expriry_month_errors').html('The expiration month must be in the future.');
            $('#expriry_month_errors').css('color', 'red');
            return false;
        }

        var updateUrl = $('#update_card_form').attr('action');
        var formData = $('#update_card_form').serialize();
        $(this).html('Submitting...').prop('disabled', true);

        $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: updateUrl,
            type: 'post',
            dataType: 'json',
            data: formData,
            success: function(data) {
                if(data.success == 1){
                    var redirect = $('#cardRoute').val(); 
                    window.location.href = redirect;
                }else {
                    var errorMessage = data.error;
                    showAlert('warning', errorMessage);
                    $('#update_card_detail_booking').html('Confirm').prop('disabled', false);
                    console.log(errorMessage);
                }
            }
        });
         
    });
}).apply(this, [jQuery]);