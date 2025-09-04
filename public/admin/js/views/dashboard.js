/*
 Name: 			Dashboard - Examples
 Written by: 	Okler Themes - (http://www.okler.net)
 Theme Version: 	1.5.4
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
                    $('#confirm_dialog').modal('hide');
                    window.location.reload();
                }
            },
            error : function(data){
                $('#confirm_dialog').modal('hide');
                showAlert('Error!', 'Error occurred', 'danger');
            }
        });
    });

    $('.confirm-cancel').click(function(){
        $('#confirm_dialog').modal('hide');
        window.location.reload();
    });


    /*
     Flot: Sales 1
     */
   /* var flotDashSales1 = $.plot('#flotDashSales1', flotDashSales1Data, {
        series: {
            lines: {
                show: true,
                lineWidth: 2
            },
            points: {
                show: true
            },
            shadowSize: 0
        },
        grid: {
            hoverable: true,
            clickable: true,
            borderColor: 'rgba(0,0,0,0.1)',
            borderWidth: 1,
            labelMargin: 15,
            backgroundColor: 'transparent'
        },
        yaxis: {
            min: 0,
            color: 'rgba(0,0,0,0.1)'
        },
        xaxis: {
            mode: 'categories',
            color: 'rgba(0,0,0,0)'
        },
        legend: {
            show: false
        },
        tooltip: true,
        tooltipOpts: {
            content: '%x: %y',
            shifts: {
                x: -30,
                y: 25
            },
            defaultTheme: false
        }
    });*/

    /*
     Flot: Sales 2
     */
    /*var flotDashSales2 = $.plot('#flotDashSales2', flotDashSales2Data, {
        series: {
            lines: {
                show: true,
                lineWidth: 2
            },
            points: {
                show: true
            },
            shadowSize: 0
        },
        grid: {
            hoverable: true,
            clickable: true,
            borderColor: 'rgba(0,0,0,0.1)',
            borderWidth: 1,
            labelMargin: 15,
            backgroundColor: 'transparent'
        },
        yaxis: {
            min: 0,
            color: 'rgba(0,0,0,0.1)'
        },
        xaxis: {
            mode: 'categories',
            color: 'rgba(0,0,0,0)'
        },
        legend: {
            show: false
        },
        tooltip: true,
        tooltipOpts: {
            content: '%x: %y',
            shifts: {
                x: -30,
                y: 25
            },
            defaultTheme: false
        }
    });*/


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