/**
 * Created by kbin on 8/22/2018.
 */
(function($) {

    'use strict';
    var howOftenMode = 0;
    var weekIndex = 0;

    //for place
    $('#submit_booking').click(function () {
        $('#frmBooking').submit();
    });

    $('#previous_cleaner').click(function(event) {
        $('#previous_cleaner').html('<i class="fa fa-spinner fa-spin"></i>  Loading');
        $('#previousCleaner').find('.modal-body').children('#old_cleaner_listing').remove();
    });
    

    $('#previousCleaner').on('shown.bs.modal', function (e) {
        var url        = $('#previous_cleaner').data('url');
        var order_date = $('.apDate').html() + ' ' + $('.apTime').html();
        var bookTime   = $('#cleanTime').val();
        var booking_lat = lat;
        var booking_lng = lng;
        
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: url,
            type: 'post',
            dataType: 'json',
            data: {
                order_date: order_date,
                book_hours: bookTime,
                howOften : howOftenMode,
                weekDays : daysOfWeekHighlighted,
                lat: booking_lat,
                lng: booking_lng,
            },
            success: function (data) {
                $('#previousCleaner').find('.modal-body').append(data);
                setTimeout(function() {
                    $('#previous_cleaner').html('Previous Cleaner');
                }, 500);
            },
            error: function(data) {
                setTimeout(function() {
                    $('#previous_cleaner').html('Previous Cleaner');
                }, 500);
            }
        });
    })

    // service item
    //$('.service_item').click(function () {
    $(document).on("click", "div.service_item" , function() {

        // change active selection
        $('.thumb-info').removeClass('active');
        $(this).find('.thumb-info').addClass('active');
        $('#error_service').addClass('hidden');

        // change other service method
        var service_id = $(this).data('service-id');
        changeService(service_id);
    });

    // change business type
    $('#businessType').change(function () {

        // get addons with method id
        $.ajax({
            url: adddons_url + '/' + $(this).val(),
            type: 'get',
            dataType: 'json',
            success: function (data) {
                if (data.success) {
                    updateServiceInfo(data.units, data.addons, data.method);
                }
            },
            error: function (data) {
                //alert('Can\'t load service informations with id_' + service_id);
            }
        });
    });

    $('#no_own').click(function () {
        useProduct(true);
    });

    $('#own').click(function () {
        useProduct(false);
    });

    $('#date').change(function () {

        // Sunday Fee
        var newDate = new Date($(this).val());
        newDate.setHours(newDate.getHours() + 8);

        var newDay = newDate.getDay();
        if ((newDay != null) && (newDay == 0))
            addSundayFee(true);
        else
            addSundayFee(false);
    });

    $('#chk_billing').change(function(){
       if($(this).prop("checked")){
           $('#billing_box').removeClass('hidden');
       } else {
           $('#billing_box').addClass('hidden');
       }
    });

    //for date&time
    $('.week-often').click(function () {

        // remove old check
        weekIndex = $(this).data('id');
        var how_often = $('#how-often');
        var oldItem = $('.featured-box-primary', how_often);
        oldItem.removeClass('featured-box-primary');
        oldItem.find('.fa-check').addClass('hidden');

        // new item check
        $(this).find('.featured-box').addClass('featured-box-primary');
        $(this).find('.fa-check').removeClass('hidden');

        // datepicker
        var input_date = $('#appointDate').find('input');
        var options = input_date.data('plugin-options');
        input_date.val("");

        // show daysOfWeek
        $('.weekly-part').addClass('hidden');

        if ($(this).hasClass('week')) {

            $('#dayWeek').removeClass('hidden');

            options.daysOfWeekHighlighted = [-1, -1, -1, -1, -1, -1, -1];

            // set disable & highlighted days
            var daysOfWeekDisabled = [0, 1, 2, 3, 4, 5, 6];
            for (var dayIndex = 0; dayIndex < 7; dayIndex++) {
                if (daysOfWeekHighlighted[dayIndex] != -1) {
                    daysOfWeekDisabled[dayIndex] = -1;
                    options.daysOfWeekHighlighted[dayIndex] = dayIndex;
                }
            }

            options.daysOfWeekDisabled = daysOfWeekDisabled;

            // show weekly summary
            if (weekIndex == 1) {

                options.everyWeek = 0;
                $('.weekly-part').removeClass('hidden');
                $('.weekly-summary').html('Weekly');

            } else {
                options.everyWeek = weekIndex;
            }

            $('.date_title').html(' First Appointment Date');

            // hide service fee for One Time
            $('.servicefee-part').addClass('hidden');

            // update week days
            updateWeekDays();

        } else {

            $('#dayWeek').addClass('hidden');

            options.daysOfWeekDisabled = [-1, -1, -1, -1, -1, -1, -1];
            options.daysOfWeekHighlighted = [0, 1, 2, 3, 4, 5, 6];
            options.everyWeek = 0;
            $('.date_title').html(' Appointment Date');

            // show service fee for One Time
            $('.servicefee-part').removeClass('hidden');
            $('.discount-part').addClass('hidden');
        }

        howOftenMode = weekIndex;
        discountDay(weekIndex);

        datePickerObj._process_options(options);
        datePickerObj.update();
    });

    $('.day').click(function () {

        var checkItem = $(this).find('.fa-check');
        var featured_box = $(this).find('.featured-box');
        var dayIndex = $(this).data('id');

        if (featured_box.hasClass('featured-box-primary')) {

            // deselect
            featured_box.removeClass('featured-box-primary');
            checkItem.addClass('hidden');
            daysOfWeekHighlighted[dayIndex] = -1;

        } else {

            // select
            featured_box.addClass('featured-box-primary');
            checkItem.removeClass('hidden');
            daysOfWeekHighlighted[dayIndex] = dayIndex;

        }

        // update datepicker
        if (datePickerObj != null) {

            // update datepicker
            var options = $('#date').data('plugin-options');
            $('#date').val("");
            options.daysOfWeekHighlighted = [-1, -1, -1, -1, -1, -1, -1];

            // set disable & highlighted days
            var daysOfWeekDisabled = [0, 1, 2, 3, 4, 5, 6];
            for (var dayIndex = 0; dayIndex < 7; dayIndex++) {
                if (daysOfWeekHighlighted[dayIndex] != -1) {
                    daysOfWeekDisabled[dayIndex] = -1;
                    options.daysOfWeekHighlighted[dayIndex] = dayIndex;
                }
            }

            options.daysOfWeekDisabled = daysOfWeekDisabled;
            datePickerObj._process_options(options);
            datePickerObj.update();
        }

        // update week days
        updateWeekDays();

        // discount
        discountDay(weekIndex);
    });

    function updateWeekDays()
    {
        // update week day
        var selectedDays = 0;
        var bAdded = false;
        var strWeeklyDays = 'Weekly (';
        var arrDays = ["SU", "MO", "TU", "WE", "TH", "FR", "SA"];

        for(var dayIndex = 0;dayIndex < 7; dayIndex++){

            if(daysOfWeekHighlighted[dayIndex] != -1){
                strWeeklyDays += arrDays[dayIndex] + ',';
                bAdded = true;
                selectedDays++;
            }

            // sunday premium
            if(dayIndex == 0){
                if(daysOfWeekHighlighted[dayIndex] == -1)
                    $('.sunday-part').addClass('hidden');
                else
                    $('.sunday-part').removeClass('hidden');
            }

        }

        strWeeklyDays = strWeeklyDays.slice(0, strWeeklyDays.length-1);
        if(bAdded == true)
            strWeeklyDays += ')';

        $('.weekly-summary').html(strWeeklyDays);
    }

    // show new cleaners
    $('#change_cleaner').click(function(){

        $(this).html('<i class="fa fa-spinner fa-spin"></i>  Loading');
        var url         = $(this).data('url');
        var order_date  = $('.apDate').html() + ' ' + $('.apTime').html();
        var booking_lat = lat;
        var booking_lng = lng;
        var bookTime    = $('#cleanTime').val();

        // get new cleaners by order date, working days
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: url,
            type: 'post',
            dataType: 'json',
            data: {
                order_date: order_date,
                howOften : howOftenMode,
                weekDays : daysOfWeekHighlighted,
                lat: booking_lat,
                lng: booking_lng,
                book_hours: bookTime,
            },
            success: function (data) {

                if (data.success) {
                    if(data.cleaners){
                        var displayMsg               = data.displayMessage;
                        var arrCleaners              = [];
                        var previousCleanerAvailable = data.previousCleanerAvailable;
                        //var item_latLng_google_api = new google.maps.LatLng(lat, lng);

                        // data.cleaners.forEach(function(cleaner){

                            // console.log(cleaner.detail);
                            // check position
                            /*var area_of_cleaner = JSON.parse(cleaner.area_of_cleaner);
                            if(area_of_cleaner != null){

                                var paths = [];
                                area_of_cleaner.forEach(function(position_item){
                                    paths.push(new google.maps.LatLng(position_item.lat, position_item.lng));
                                });

                                var bermudaPolygonRange = new google.maps.Polygon({ paths: paths });
                                if (google.maps.geometry.poly.containsLocation(item_latLng_google_api, bermudaPolygonRange)){
                                    arrCleaners.push(cleaner);
                                }
                            }*/

                            // arrCleaners.push(cleaner, displayMsg);
                            arrCleaners = data.cleaners;
                        // });

                        // show modal dialog
                        if(arrCleaners.length > 0){

                            // update dialog
                            updateChooseCleaners(arrCleaners, displayMsg, previousCleanerAvailable);

                            // show dialog
                            $('#chooseCleaner').modal('show');

                        } else{
                            $('#noCleaners').modal('show');
                        }
                    }
                }
                setTimeout(function() {
                    $('#change_cleaner').html('New Cleaner');
                }, 500);
            },
            error: function(data) {
                setTimeout(function() {
                    $('#change_cleaner').html('New Cleaner');
                }, 500);
            }
        });
    });

    // redraw dialog for choosing cleaner
    function updateChooseCleaners(arrCleaner, displayMsg, previousCleanerAvailable)
    {
        console.log('cleaner');
        console.log(arrCleaner);
        var cntIndex = 0;
        var strHtml = "";
        if (displayMsg == 0) {
            arrCleaner.forEach(function(cleaner){
                console.log('cleaner details');
                console.log(cleaner.detail);
                if (cleaner.enable_booking == 'Y') {
                    if (cleaner.disable == 1) {
                        if(cntIndex > 2)
                            strHtml += '<div class="panel-group panel-group-lg panel-less hidden" id="cleaner_' + cleaner.id + '" style="opacity: 0.5;">';
                        else
                            strHtml += '<div class="panel-group panel-group-lg" id="cleaner_' + cleaner.id + '" style="opacity: 0.5;">';
                    }else{
                        if(cntIndex > 2)
                            strHtml += '<div class="panel-group panel-group-lg panel-less hidden" id="cleaner_' + cleaner.id + '">';
                        else
                            strHtml += '<div class="panel-group panel-group-lg" id="cleaner_' + cleaner.id + '">';
                    }
                }else{
                    if(cntIndex > 2)
                        strHtml += '<div class="panel-group panel-group-lg panel-less hidden" id="cleaner_' + cleaner.id + '" style="opacity: 0.5;">';
                    else
                        strHtml += '<div class="panel-group panel-group-lg" id="cleaner_' + cleaner.id + '" style="opacity: 0.5;">';
                }

                strHtml += '<div class="panel panel-default">';
                strHtml += '<div class="panel-heading">';
                strHtml += '<div class="panel-title">';
                strHtml += '<div class="col-md-9 star-avatar">';
                strHtml += '<div class="col-md-3">';

                // photo url
                var img_url = img_user_url + '/';
                if(cleaner.image) {
                    img_url += cleaner.image;
                } else {
                    img_url += "default-user.png";
                }

                strHtml += '<img class="img-circle cleaner-img" src="' + img_url + '">';
                strHtml += '</div>';

                // review
                strHtml += '<div class="col-md-5">';
                if(showReviewEnable == '0'){
                    strHtml += '<span class="cleaner-name" style="line-height: 66px !important;"><strong>' + cleaner.firstname + ' ' + cleaner.surname + '</strong></span>';
                }
                else {
                    strHtml += '<span class="cleaner-name"><strong>' + cleaner.firstname + ' ' + cleaner.surname + '</strong></span>';
                    strHtml += '<span class="text-color-primary cleaner-ranking">';

                    if(cleaner.review > 1) {
                        strHtml += '<i class="fa fa-star"></i>';
                    } else if(cleaner.review >= 0.5) {
                        strHtml += '<i class="fa fa-star-half-full"></i>';
                    } else {
                        strHtml += '<i class="fa fa-star-o"></i>'
                    }

                    if(cleaner.review > 2) {
                        strHtml += '<i class="fa fa-star"></i>';
                    } else if(cleaner.review >= 1.5) {
                        strHtml += '<i class="fa fa-star-half-full"></i>';
                    } else {
                        strHtml += '<i class="fa fa-star-o"></i>'
                    }

                    if(cleaner.review > 3) {
                        strHtml += '<i class="fa fa-star"></i>';
                    } else if(cleaner.review >= 2.5) {
                        strHtml += '<i class="fa fa-star-half-full"></i>';
                    } else {
                        strHtml += '<i class="fa fa-star-o"></i>'
                    }

                    if(cleaner.review > 4) {
                        strHtml += '<i class="fa fa-star"></i>';
                    } else if(cleaner.review >= 3.5) {
                        strHtml += '<i class="fa fa-star-half-full"></i>';
                    } else {
                        strHtml += '<i class="fa fa-star-o"></i>'
                    }

                    if(cleaner.review >= 5) {
                        strHtml += '<i class="fa fa-star"></i>';
                    } else if(cleaner.review >= 4.5) {
                        strHtml += '<i class="fa fa-star-half-full"></i>';
                    } else {
                        strHtml += '<i class="fa fa-star-o"></i>'
                    }

                    strHtml += ' </span>';
                    strHtml += '<span class="ranking-divide"><strong>' + cleaner.review  + '/ 5</strong></span>';
                }

                strHtml += '</div></div></div></div>';

                // detail
                strHtml += '<div id="body_cleaner_' + cleaner.id + '" class="accordion-body collapse in">';
                strHtml += '<div class="panel-body">';
                strHtml += '<p class="cleaner-detail">' + cleaner.description + '</p>';
                strHtml += '<div class="cleaner-profile">';
                strHtml +=      '<h5 class="text-dark">Details</h5>';
                strHtml +=      '<div class="row">';

                // use whatsApp?
                strHtml +=          '<div class="col-md-4">';
                // console.log(cleaner.detail);
                if(cleaner.detail.use_whatsapp == 1){
                    strHtml +=              '<span class="cleaner-back-check mb-xs"><i class="fa mr-xs fa-check"></i>Use WhatsApp?</span>';
                }else{
                    strHtml +=              '<span class="cleaner-back-check mb-xs"><i class="fa mr-xs fa-times"></i>Use WhatsApp?</span>';
                }
                strHtml +=          '</div>';

                // cleaning_cert
                strHtml +=          '<div class="col-md-4">';
                if(cleaner.detail.cleaning_cert == 1){
                    strHtml +=              '<span class="cleaner-back-check mb-xs"><i class="fa mr-xs fa-check"></i>Have a certificate?</span>';
                }else{
                    strHtml +=              '<span class="cleaner-back-check mb-xs"><i class="fa mr-xs fa-times"></i>Have a certificate?</span>';
                }
                strHtml +=          '</div>';

                // finish_school
                strHtml +=          '<div class="col-md-4">';
                if(cleaner.detail.finish_school == 1){
                    strHtml +=              '<span class="cleaner-back-check mb-xs"><i class="fa mr-xs fa-check"></i>Finish school?</span>';
                }else{
                    strHtml +=              '<span class="cleaner-back-check mb-xs"><i class="fa mr-xs fa-times"></i>Finish school?</span>';
                }
                strHtml +=          '</div>';
                strHtml +=      "</div>";

                // questions
                if(cleaner.questions.length > 0){

                    strHtml += '<div class="row">';
                    cleaner.questions.forEach(function(question){
                        strHtml += '<div class="col-md-6">';
                        if(question.answer == '1')
                            strHtml += '<span class="cleaner-back-check mb-xs"><i class="fa mr-xs fa-check"></i>' + question.question + '</span>';
                        else
                            strHtml += '<span class="cleaner-back-check mb-xs"><i class="fa mr-xs fa-times"></i>' + question.question + '</span>';
                        strHtml += '</div>';
                    });

                    strHtml += '</div>';
                }

                strHtml += '</div><br><br>';

                // pick button
                strHtml += '<div class="btn-section">';
                if (cleaner.enable_booking == 'Y') {
                    if (cleaner.disable == 1) {
                        strHtml += '<a class="btn btn-borders btn-primary pick-cleaner disabled" type="button" data-dismiss="modal" aria-hidden="true" onclick="pickCleaner(this)" data-id="' + cleaner.id + '" >Unavailable</a>';
                    }else{
                        strHtml += '<a class="btn btn-borders btn-primary pick-cleaner" type="button" data-dismiss="modal" aria-hidden="true" onclick="pickCleaner(this)" data-id="' + cleaner.id + '" >Pick Cleaner</a>';
                    }
                }else{
                    strHtml += '<a class="btn btn-borders btn-primary pick-cleaner disabled" type="button" data-dismiss="modal" aria-hidden="true" onclick="pickCleaner(this)" data-id="' + cleaner.id + '" >Unavailable</a>';
                }
                strHtml += '</div>';

                // end div
                strHtml += '</div></div></div></div>'
                cntIndex++;
            });
        }else if(displayMsg == 1 && previousCleanerAvailable == 0){
            strHtml = "Unfortunately there are no cleaners available for your requested date and time. Please select a new date and try again.";
            strHtml += "<div style='margin-top: 10px;'><button class='btn btn-primary' onclick='ChangeDate()'>Change Date</button></div>";
        }else{
           strHtml = "Unfortunately there are no new available cleaners in your area. Please select a cleaner from the Previous Cleaner list"; 
        }

        $('#choose_body').html(strHtml);

        // view more
        if(cntIndex >= 3)
            $('.btn-more').parent().removeClass('hidden');
        else
            $('.btn-more').parent().addClass('hidden');
    }


    //for review
    $('.accordion-toggle').click(function() {
        if($(this).attr('aria-expanded') == "false"){
            $(this).text("View less");
        } else {
            $(this).text("View more");
        }
        return true;
    });

    //for confirm
    $('.card-name').click(function() {
        $('.card-name').each(function() {
            if($(this).hasClass('btn-primary')){
                $(this).removeClass('btn-primary');
                $(this).addClass('btn-default');
            }
        });
        $(this).removeClass('btn-default');
        $(this).addClass('btn-primary');
    })

    var $w1finish = $('#w1').find('ul.pager li.finish'),
        $w1validator = $("#w1 form").validate({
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

    $w1finish.on('click', function( ev ) {
        ev.preventDefault();
        var validated = $('#w1 form').valid();
        if ( validated ) {

        }
    });

    $('#w1').bootstrapWizard({
        tabClass: 'wizard-steps',
        nextSelector: 'ul.pager li.next',
        previousSelector: 'ul.pager li.previous',
        firstSelector: null,
        lastSelector: null,
        onNext: function( tab, navigation, index, newindex ) {

            var validated = $('#w1 form').valid();
            if( !validated ) {
                $w1validator.focusInvalid();
                return false;
            }

            if(service_units.length === 0){
                return false;
            }

            if(index == 1){
                // check if service type was selected?
                if(service_type == -1){
                    $('#error_service').removeClass('hidden');
                    $('body, html').animate({ scrollTop: 60}, 600, false);
                    return false;
                }

                $('#error_service').addClass('hidden');

                // check if email address is validated
                if(!checkEmailAddress())
                    return false;

                // change time slot with totalTime
                var totalTimeHour = parseInt(totalTime);
                var totalTimeMin = (totalTime - totalTimeHour == 0) ? 0 : 30;

                var bookStartDate = new Date('October 10, 2018 ' + strBookStartTime);
                var bookEndDate = new Date('October 10, 2018 ' + strBookEndTime);
                bookEndDate.setHours(bookEndDate.getHours() - totalTimeHour);
                bookEndDate.setMinutes(bookEndDate.getMinutes() - totalTimeMin);

                var option_content = '';
				
                var optionCount = (bookEndDate.getHours() - bookStartDate.getHours()) * 2;
				
                optionCount += (bookEndDate.getMinutes() == 30) ? 1 : 0;
				
                if(optionCount > 0){
                    for(var i=0;i<=optionCount;i++){
                        var strHour = (bookStartDate.getHours() < 10 ? '0' : '') + bookStartDate.getHours();
                        var strMin = (bookStartDate.getMinutes() < 30 ? '0' : '') + bookStartDate.getMinutes();
                        var optionTime =  strHour + ":" + strMin;
                        option_content += "<option value='" + optionTime + "'>" + optionTime + "</option>";
                        bookStartDate.setMinutes(bookStartDate.getMinutes() + 30);
                    }
					
                    $('#bookingTime').html(option_content);
                    $('#error_bookingTime').addClass('hidden');

                } else {
                    $('#bookingTime').html(option_content);
                    $('#error_bookingTime').removeClass('hidden');
                }

                // service fee
                $('#date').val('');
                $('.servicefee-part').removeClass('hidden');

                // check if customer is new and service type is business
                if(service_type == 1){
                    $('.billing_address').removeClass('hidden');
                }

                // update summary
                updateSummaryOther();
            }
            else if(index == 2){

                if(!$('#error_bookingTime').hasClass('hidden')){
                    return false;
                }

                // appointment date
                var strApDate = $('#date').val();
                /*var apDate = new Date($('#date').val());
                var strDate = apDate.toDateString();
                var strApDate = strDate.slice(4, strDate.length);*/
                $('.apDate').html(strApDate);
                $('.apTime').html($('#bookingTime').val());

                // cleaning detail
                if(service_type == 0){
                    var strRooms = service_units[0]['count'] + ' ' + service_units[0]['name'] + ' , ' + service_units[1]['count']+ ' ' + service_units[1]['name']
                    $('.cleaning-rooms').removeClass('hidden');
                    $('.cleaning-types').addClass('hidden');
                    $('.room-method').html(strRooms);
                } else {
                    var strType = service_units[0]['name'];
                    $('.cleaning-rooms').addClass('hidden');
                    $('.cleaning-types').removeClass('hidden');
                    $('.business-method').html(strType);
                }

                $('.cleaning-often').html();
                $('.cleaning-address').html($('#street_address').val() + ' ' + $('#unit_name').val());

                var strExtra = '';
                for(var extraIndex = 0; extraIndex < service_addons.length; extraIndex++) {
                    if(service_addons[extraIndex]['selected'] == true)
                        strExtra += service_addons[extraIndex]['name'] + ' + ';
                }

                if(strExtra.length > 0)
                    strExtra = strExtra.slice(0, strExtra.length-2);

                $('.cleaning-extra').html(strExtra);
                $('.cleaning-email').html($('#bookingEmail').val());

                // how often
                var txtOften = ['One Time', 'Weekly', 'Every 2nd Week', 'Every 3rd Week', 'Every 4th Week'];
                $('.cleaning-often').html(txtOften[howOftenMode]);

                // hidden for picking cleaner
                $('#pick-cleaner').addClass('hidden');
            }
            else if(index == 3){
                var pick_cleaner = $('#pick-cleaner');
                if(pick_cleaner.hasClass('hidden')){
                    $('.alert-danger').removeClass('hidden');

                    // scroll to top
                    $('body, html').animate({ scrollTop: 0}, 600, false);
                    return false;
                }

                // save potential customer
                var pMode = (service_type == 0) ? 'Home Cleaning' : 'Business Cleaning';
                var pAddress = $('.cleaning-address').html();
                var pEmail = $('#bookingEmail').val();
                savePotentialCustomer(pMode, pEmail, pAddress);
            }

            // scroll to top
            $('body, html').animate({ scrollTop: 0}, 600, false);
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
            var totalTabs = navigation.find('li').length - 1;
            $w1finish[ newindex != totalTabs ? 'addClass' : 'removeClass' ]( 'hidden' );
            $('#w1').find(this.nextSelector)[ newindex == totalTabs ? 'addClass' : 'removeClass' ]( 'hidden' );

            if(newindex == 0){
                $('#date').val('');
                $('.weekly-part').addClass('hidden');
                $('.discount-part').addClass('hidden');
                $('.sunday-part').addClass('hidden');
                $('.servicefee-part').addClass('hidden');
                updateSummaryOther();
            }
        }
    });

    $('.close', '.alert-danger').click(function(){
        $(this).parent().addClass('hidden');
    });

    function savePotentialCustomer(pType, pEmail, pAddress)
    {
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: potential_url,
            type: 'post',
            dataType: 'json',
            data: {
                service_type: pType,
                email: pEmail,
                address: pAddress
            },
            success: function(data) {
                if(data.success){}
            },
            error : function(data){}
        });
    }


    // check email address
    function checkEmailAddress()
    {
        var bookingEmail = $('#bookingEmail').val();
        var bookingEmail = bookingEmail.toLowerCase();

        // check if already registered
        if((loginEmail == '') || (loginEmail != bookingEmail)) {

            var customers = $('#bookingEmail').data('customers');
            if (customers.indexOf(bookingEmail) > -1) {
                $('#loginEmail').val(bookingEmail);
                $('#loginDialog').modal('show');
                return false;
            }
        } else {
            $('.bookingPwd').addClass('hidden');
        }

        return true;
    }

    // login
    $('.login').click(function(){

        var loginUrl = $(this).data('login');
        var service_mode = $(this).data('mode');

        // check login
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: $(this).data('url'),
            type: 'post',
            dataType: 'json',
            data: {
                email: $('#loginEmail').val(),
                password: $('#loginPwd').val()
            },
            success: function(data) {
                if(data.success){

                    if(data.user){            // customer login

                        $('.loginComment').removeClass('hidden');
                        $('.alert-danger').addClass('hidden');
                        $('#loginDialog').modal('hide');
                        window.location = loginUrl + '/' + data.user + '/' + service_mode;

                    } else {                  // cleaner login

                        // show error message
                        $('.loginComment').addClass('hidden');
                        $('.alert-danger').removeClass('hidden');
                    }
                }
            },
            error : function(data){

                if(data.error){
                    // show error message
                    $('.loginComment').addClass('hidden');
                    $('.alert-danger').removeClass('hidden');
                }
            }
        });
    });

    // save booking
    $('#save_booking').click(function(){

        // booking position(lat, lng)
        var booking_lat = 0; //lat;
        var booking_lng = 0; //lng;

        // params
        var bookingUrl = $(this).data('url');
        var profileUrl = $(this).data('profile');

        // address, fullname, phone, email, staff_id, booking_date_time,
        var strAddr = $('.cleaning-address').html();
        var fullname = $('#fullname').val();
        var phonenumber = $('#phonenumber').val();
        var bookingEmail = $('#bookingEmail').val();
        var cleanerId = $('#pick-cleaner').data('id');
        var strBookDate = $('#date').val() + ' ' + $('#bookingTime').val();

        // password
        var password = '';
        if(!$('.bookingPwd').hasClass('hidden')){
            password = $('#bookingPwd').val();
            var confirm_password = $('#bookingConfirmPwd').val();
            if(password != confirm_password){
                showAlert('Warning', 'Password does not match.', 'danger');
                return;
            }
        }

        // billing address, company phone, vat_number, register_number, purchase_order
        var billing_address = '';
        var company_phone = $('#company_phone').val();
        var vat_number = $('#vat').val();
        var register_number = $('#reg_num').val();
        var purchase_order = $('#purchase_num').val();

        if(!$('.billing_address').hasClass('hidden')){
            if($('#chk_billing').prop('checked')){
                billing_address = $('#billing_address').val();
            }
        }

        // service fee
        var service_fee = $('.servicefee-summary').html();
        var service_amount = $('.times-summary').html();
        var discount_val = $('.discount-summary').html();
        var discount_percent = $('.discount-label').html();
        var sunday_premium_percent = $('.sunday-label').html();
        var sunday_premium = $('.sunday-summary').html();
        if($('.sunday-part').hasClass('hidden'))
            sunday_premium = 0;

        var vat_val = $('.vat-summary').html();
        var total = totalPrice - parseFloat(vat_val);

        // card information
        var card_name = $('#card_name').val();
        var card_num = $('#card_num').val();
        var card_expire = $('#card_expire').val();
        var card_cvc = $('#cvc').val();

        if((card_name == '') || (card_num == '') || (card_expire == '') || (card_cvc == '')){
            showAlert('Warning', 'Please enter the card information', 'danger');
            return;
        }

        // voucher code
        var voucher_id = $('#voucher_id').val();
        var voucher_rate = $('.voucher-summary').html();

        var notes = $.trim($("#cleaner_note").val());

        $('#save_booking').html('<i class="fa fa-spinner fa-spin"></i>  Booking...');
        $("#save_booking").addClass('disabled');
        $("#save_booking").attr('title', 'Your booking is being processed – Please be patient');

        // get guest bookings
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: bookingUrl,
            type: 'post',
            dataType: 'json',
            data: {
                service_id: service_id,
                method_id: method_id,
                cleanerId : cleanerId,
                address: strAddr,
                fullname : fullname,
                password: password,
                phone: phonenumber,
                email: bookingEmail,
                orderDate: $('#date').val(),
                bookingTime : strBookDate,
                booking_amount : totalPrice,
                booking_times: totalTime,
                booking_products: bIncludeProduct,
                howOften : howOftenMode,
                weekDays: daysOfWeekHighlighted,
                units: service_units,
                addons: service_addons,
                billing_address: billing_address,
                company_phone: company_phone,
                vat_number: vat_number,
                register_number: register_number,
                purchase_order: purchase_order,
                lat: booking_lat,
                lng: booking_lng,

                booking_total: total,
                booking_vat: vat_val,
                service_fee: service_fee,
                service_amount: service_amount,
                discount: discount_val,
                discount_percent: discount_percent,
                sunday_premium: sunday_premium,
                sunday_premium_percent: sunday_premium_percent,

                card_name: card_name,
                card_num: card_num,
                card_expire: card_expire,
                cvc: card_cvc,

                voucher_id: voucher_id,
                voucher_rate: voucher_rate,
                notes : notes,
                card_id : $('#card_id').val(),
                customer_id : $('#customer_id').val(),
            },
            success: function(data) {
                if(data.success == 1){
                    if(data.customer){
                        window.location = profileUrl + '/' + data.customer;
                    }
                 } else if(data.success == 0){
                    $('#save_booking').html('Book Appointment');
                    $("#save_booking").removeClass('disabled');
                    $("#save_booking").attr('title', '');
                    alert('Oops our cleaners are hot property and someone beat you too her – Please reselect a different cleaner from the list');
                } else {
                    $('#save_booking').html('Book Appointment');
                    $("#save_booking").removeClass('disabled');
                    $("#save_booking").attr('title', '');
                    alert('error');
                }
            },
            error : function(data){
                $('#save_booking').html('Book Appointment');
                $("#save_booking").removeClass('disabled');
                $("#save_booking").attr('title', '');
                alert('error occur');
            }
        });
    });

    // login email
    var loginEmail = $('#bookingEmail').val();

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