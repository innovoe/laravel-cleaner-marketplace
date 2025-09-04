/**
 * Created by kbin on 8/23/2018.
 */
(function($) {

    'use strict';

    $('#email').change(function(){

        var emailAddress = $('#email').val();
        var cleaners = $(this).data('cleaners');
        var bDuplicated = false;

        // check email address
        cleaners.forEach(function(cleaner){
            if(cleaner['email'] == emailAddress)
                bDuplicated = true;
        });

        if(bDuplicated)
            $('#error_email').removeClass('hidden');
        else
            $('#error_email').addClass('hidden');
    });

    $.validator.addMethod("noSpace", function(value, element) {
        return value.trim() !== "";
    }, "Spaces are not allowed");

    var $stepfinish = $('#step').find('ul.pager li.finish'),
        $stepvalidator = $("#step form").validate({
            highlight: function(element) {
                $(element).closest('.form-group').removeClass('has-success').addClass('has-error');
            },
            success: function(element) {
                $(element).closest('.form-group').removeClass('has-error');
                $(element).remove();
            },
            errorPlacement: function( error, element ) {
                element.parent().append( error );
            }
        });

        $("#step form").find(":input[required]").each(function() {
            $(this).rules("add", {
                noSpace: true
            });
        });

    $stepfinish.on('click', function( ev ) {

        ev.preventDefault();
        var validated = $('#step form').valid();
        if ( validated ) {

            $('#become_cleaner_form').submit();

            /*var strLat = "12.02121,13.92910,9.0202,8.1212000000000000000000000000000";      // example => "12.02121,13.92910,9.0202,8.1212"
            var strLng = "12.02121,13.92910,9.0202,8.1212";                                 // example => "12.02121,13.92910,9.0202,8.1212"

            // url
            var createUrl = $(this).data('url');
            var returnUrl =  $(this).data('return-url');

            // personal info
            var firstname = $('#firstname').val();
            var surname = $('#surname').val();
            var identification = $('#identification').val();
            var email = $('#email').val();
            var password = $('#password').val();
            var phone = $('#phone').val();
            var address = $('#address').val();
            var area_of_cleaner = JSON.stringify(edge_lat_lng_arr);
            var suburb = $('#suburb').val();
            var zip = $('#zip').val();
            var description = $('#description').val();

            var emergency_name = $('#emergency_name').val();
            var emergency_phone = $('#emergency_phone').val();
            var emergency_rel = $('#emergency_rel').val();

            // extra information
            var use_whatsapp = ($('#use_whatsapp').prop('checked')) ? 1 : 0;
            var cleaning_cert = ($('#cleaning_cert').prop('checked')) ? 1 : 0;
            var finish_school = ($('#finish_school').prop('checked')) ? 1 : 0;
            var around_dogs = ($('#around_dogs').prop('checked')) ? 1 : 0;
            var around_cats = ($('#around_cats').prop('checked')) ? 1 : 0;
            var laundry_ironing = ($('#laundry_ironing').prop('checked')) ? 1 : 0;
            var can_cleanOffice = ($('#can_cleanOffice').prop('checked')) ? 1 : 0;
            var can_cleanHouse = ($('#can_cleanHouse').prop('checked')) ? 1 : 0;

            // work_days
            var work_days = '';
            var checked_days = $('#work_days').find('input:checked');
            if(checked_days.length > 0){
                for(var dayIndex=0; dayIndex < checked_days.length; dayIndex++)
                    work_days += checked_days[dayIndex].value + ',';
                work_days = work_days.slice(0, work_days.length-1);
            }

            // who are you
            var miles          = $('#miles').val();
            var work_years     = $('#work_years').val();
            var other_cert     = $('#other_cert').val();
            var other_lang     = $('#other_lang').val();
            var apartment      = $('#apartment').val();
            var bank_name      = $('#bank_name').val();
            var holder_name    = $('#holder_name').val();
            var account_number = $('#account_number').val();
            var sort_number    = $('#sort_number').val();
            var branch_name    = $('#branch_name').val();
            var dateOfBirth    = $('#dob').val();
            var gender         = $("input[name='gender']:checked").val();
            // get guest bookings
            $.ajax({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                url: createUrl,
                type: 'post',
                dataType: 'json',
                data: {
                    firstname: firstname,
                    surname: surname,
                    identification: identification,
                    email: email,
                    apartment: apartment,
                    phone: phone,
                    password: password,
                    address: address,
                    area_of_cleaner: area_of_cleaner,
                    suburb: suburb,
                    description: description,
                    zip: zip,
                    emergency_name: emergency_name,
                    emergency_phone: emergency_phone,
                    emergency_rel: emergency_rel,
                    use_whatsapp: use_whatsapp,
                    cleaning_cert: cleaning_cert,
                    finish_school: finish_school,
                    around_dogs: around_dogs,
                    around_cats: around_cats,
                    laundry_ironing: laundry_ironing,
                    can_cleanOffice: can_cleanOffice,
                    can_cleanHouse: can_cleanHouse,
                    work_days : work_days,
                    miles: miles,
                    work_years: work_years,
                    other_cert: other_cert,
                    other_lang: other_lang,
                    lat:    strLat,
                    lng:    strLng,
                    bank_name:  bank_name,
                    holder_name: holder_name,
                    account_number: account_number,
                    sort_number: sort_number,
                    branch_name: branch_name,
                    dob:dateOfBirth,
                    gender:gender,
                    documentData: $('document_upload_form').serialize(),
                },
                success: function(data) {
                    if(data.success){
                        new PNotify({
                            title: 'Congratulations',
                            text: 'Our Support Team will be received your request. Please wait for our reply.',
                            type: 'custom',
                            addclass: 'notification-success',
                            icon: 'fa fa-check'
                        });

                        window.location = returnUrl;
                    }
                },
                error : function(data){}
            });*/
        }
    });

    $('#step').bootstrapWizard({

        tabClass: 'wizard-steps',
        nextSelector: 'ul.pager li.next',
        previousSelector: 'ul.pager li.previous',
        firstSelector: null,
        lastSelector: null,
        onNext: function( tab, navigation, index, newindex ) {

            var validated = $('#step form').valid();
            if( !validated ) {
                $stepvalidator.focusInvalid();
                return false;
            }
            if(index == 1){
                if(!$('#error_email').hasClass('hidden'))
                    return false;
            } else if(index == 2){

                // check work_days
                var checked_days = $('#work_days').find('input:checked');
                if(checked_days.length == 0){
                    $('#work_comment').removeClass('hidden');
                    return false;
                }

                $('#work_comment').addClass('hidden');
            }

            // scroll to top
            $('body, html').animate({ scrollTop: 0 }, 600, false);
        },
        onTabClick: function( tab, navigation, index, newindex ) {


            if ( newindex == index + 1 ) {
                return this.onNext( tab, navigation, index+1, newindex+1);
            } else if ( newindex > index + 1 ) {
                return false;
            } else {
                return true;
            }
        },
        onTabChange: function( tab, navigation, index, newindex ) {
            var $total = navigation.find('li').length - 1;
            $stepfinish[ newindex != $total ? 'addClass' : 'removeClass' ]( 'hidden' );
            $('#step').find(this.nextSelector)[ newindex == $total ? 'addClass' : 'removeClass' ]( 'hidden' );
        },
        onTabShow: function( tab, navigation, index ) {

            var $total = navigation.find('li').length - 1;
            var $current = index;
            var $percent = Math.floor(( $current / $total ) * 100);
            $('#step').find('.progress-indicator').css({ 'width': $percent + '%' });
            tab.prevAll().addClass('completed');
            tab.nextAll().removeClass('completed');
        }
    });

}).apply(this, [jQuery]);
