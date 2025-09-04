/**
 * Created by kbin on 9/1/2018.
 */
(function($) {

    'use strict';

    var Bookings = {

        options: {
            table: '#bookings_datatable'               // table
        },

        initialize: function() {
            this
                .setVars()
                .build()
                .events();
        },

        setVars: function() {
            this.$table				= $( this.options.table );
            return this;
        },

        build: function() {
            this.datatable = this.$table.DataTable({
                aoColumns: [ null, null, null, null, null, null, null, null, { "bSortable": false }]
            });

            window.dt = this.datatable;
            return this;
        },

        events: function() {
            var _self = this;
            return this;
        }
    };

    // ==========================================================================================
    // Initialize
    // ==========================================================================================

    $(function() {
        Bookings.initialize();
    });

    // ==========================================================================================
    // Filter Date
    // ==========================================================================================

    $('#optView').change(function(){
        if($(this).val() == 'Custom'){
            $('.date-range').removeClass('hidden');
        } else {
            $('.date-range').addClass('hidden');
        }
    });

    $('.btn-apply').click(function(){

        var  invoiceUrl = $(this).data('invoice');
        var  detailUrl = $(this).data('detail');

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: $('#optView').data('url'),
            type: 'post',
            dataType: 'json',
            data: {
                type: $('#optView').val(),
                fnStart: $('#fnStart').val(),
                fnEnd: $('#fnEnd').val()
            },
            success: function(data) {
                if(data.success){
                    if(data.items){

                        Bookings.datatable.clear();

                        data.items.forEach(function(item) {

                            // url
                            var  invoice_url, detail_url, invoice_row, detail_row, invoiced, actions, note_row, once_off_cancel_row, repeat_cancel_row, repeat_edit_row;;
                            detail_url  = detailUrl + '/' + item['order_id'];
                            detail_row =  "<a class='btn btn-success' data-plugin-tooltip data-toggle='tooltip' data-placement='top' data-original-title='Booking Detail' href='" + detail_url + "'><i class='fa fa-tag'></i></a>";
                            note_row = "<a class='btn btn-info view-cleaner-note' data-plugin-tooltip data-toggle='tooltip' data-placement='top' data-original-title='View Note' href='javascript:void(0);' data-id='"+item['order_id']+"' onclick='viewCleanerNote(this)'><i class='fa fa-eye'></i></a>";

                            once_off_cancel_row = "<a class='btn btn-danger cancel-row' data-plugin-tooltip='' data-toggle='tooltip' data-placement='top' data-original-title='Cancel Booking' href='javascript:void(0);' data-book='"+item['booking_date_time']+"' data-mode='single' data-id='"+item['order_id']+"'> <i class='fa fa-times'></i></a>";
                            repeat_cancel_row = "<a class='btn btn-danger cancel-row' data-plugin-tooltip data-toggle='tooltip' data-placement='top' data-original-title='Cancel Booking' data-mode='repeat' data-id='"+item['order_id']+"'><i class='fa fa-times' data-latestTime='"+item['last_time']+"' data-highlight='"+item['highlightDay']+"'></i></a>";

                            repeat_edit_row = "<a class='btn btn-primary day-row' data-plugin-tooltip='' data-toggle='tooltip' data-placement='top' data-original-title='Update Booking Days' data-id='"+item['order_id']+"' data-latesttime='"+item['last_time']+"' data-highlight='"+item['highlightDay']+"'><i class='fa fa-edit'></i></a>";
                            // td
                            var status = item['booking_status'];
                            if(item['invoice'] != null){

                                if (item['display_invoice'] == 'yes') {
                                    invoiced = 'Yes';
                                }else{
                                    invoiced = 'No';
                                }
                                invoice_url = invoiceUrl + '/' + item['invoice']['id'];
                                invoice_row = "<a class='btn btn-primary' data-plugin-tooltip data-toggle='tooltip' data-placement='top' data-original-title='Invoice' href='" + invoice_url + "'><i class='fa fa-send'></i></a>";
                                if (item['display_invoice'] == 'yes') {
                                    if (item['note_by_cleaner'] == null) {
                                        if (item['display_once_off_cancel'] == 'yes') {
                                            actions = [invoice_row, detail_row, once_off_cancel_row].join(' ');
                                        }else if(item['display_repeat_cancel'] == 'yes'){
                                            actions = [invoice_row, detail_row, repeat_edit_row, repeat_cancel_row].join(' ');
                                        }else{
                                            actions = [invoice_row, detail_row].join(' ');
                                        }
                                    }else{
                                        if (item['display_once_off_cancel'] == 'yes') {
                                            actions = [invoice_row, detail_row, note_row, once_off_cancel_row].join(' ');
                                        }else if(item['display_repeat_cancel'] == 'yes'){
                                            actions = [invoice_row, detail_row, note_row, repeat_edit_row, repeat_cancel_row].join(' ');
                                        }else{
                                            actions = [invoice_row, detail_row, note_row].join(' ');
                                        }
                                    }
                                }else{
                                    if (item['note_by_cleaner'] == null) {
                                        if (item['display_once_off_cancel'] == 'yes') {
                                            actions = [detail_row, once_off_cancel_row].join(' ');
                                        }else if(item['display_repeat_cancel'] == 'yes'){
                                            actions = [detail_row, repeat_edit_row, repeat_cancel_row].join(' ');
                                        }else{
                                            actions = [detail_row].join(' ');
                                        }
                                    }else{
                                        if (item['display_once_off_cancel'] == 'yes') {
                                            actions = [detail_row, note_row, once_off_cancel_row].join(' ');
                                        }else if(item['display_repeat_cancel'] == 'yes'){
                                            actions = [detail_row, note_row, repeat_edit_row, repeat_cancel_row].join(' ');
                                        }else{
                                            actions = [detail_row, note_row].join(' ');
                                        }
                                    }
                                }

                            } else {

                                if (item['display_invoice'] == 'yes') {
                                    invoiced = 'Yes';
                                }else{
                                    invoiced = 'No';
                                }
                                if((status != 'Cancel_by_client') && (status != 'Cancelled_by_service_provider')) {

                                    var json_item = JSON.stringify(item);
                                    invoice_row = "<a class='btn btn-danger' onclick='showCreateInvoice(this)' data-plugin-tooltip data-toggle='tooltip' data-placement='top' data-original-title='Create Invoice' data-book='" + json_item + "'><i class='fa fa-send'></i></a>";
                                    if (item['display_invoice'] == 'yes') {
                                        if (item['note_by_cleaner'] == null) {
                                            if (item['display_once_off_cancel'] == 'yes') {
                                                actions = [invoice_row, detail_row, once_off_cancel_row].join(' ');
                                            }else if(item['display_repeat_cancel'] == 'yes'){
                                                actions = [invoice_row, detail_row, repeat_edit_row, repeat_cancel_row].join(' ');
                                            }else{
                                                actions = [invoice_row, detail_row].join(' ');
                                            }
                                        }else{
                                            if (item['display_once_off_cancel'] == 'yes') {
                                                actions = [invoice_row, detail_row, note_row, once_off_cancel_row].join(' ');
                                            }else if(item['display_repeat_cancel'] == 'yes'){
                                                actions = [invoice_row, detail_row, note_row, repeat_edit_row, repeat_cancel_row].join(' ');
                                            }else{
                                                actions = [invoice_row, detail_row, note_row].join(' ');
                                            }
                                        }
                                    }else{
                                        if (item['note_by_cleaner'] == null) {
                                            if (item['display_once_off_cancel'] == 'yes') {
                                                actions = [detail_row, once_off_cancel_row].join(' ');
                                            }else if(item['display_repeat_cancel'] == 'yes'){
                                                actions = [detail_row, repeat_edit_row, repeat_cancel_row].join(' ');
                                            }else{
                                                actions = [detail_row].join(' ');
                                            }
                                        }else{
                                            if (item['display_once_off_cancel'] == 'yes') {
                                                actions = [detail_row, note_row, once_off_cancel_row].join(' ');
                                            }else if(item['display_repeat_cancel'] == 'yes'){
                                                actions = [detail_row, note_row, repeat_edit_row, repeat_cancel_row].join(' ');
                                            }else{
                                                actions = [detail_row, note_row].join(' ');
                                            }
                                        }
                                    }

                                } else {
                                    if (item['note_by_cleaner'] == "") {
                                        actions = [detail_row].join(' ');
                                    }else{
                                        actions = [detail_row, note_row].join(' ');
                                    }
                                }
                            }

                            // booking dates
                            var strDates = '';
                            var booking_dates = item['booking_dates'];
                            booking_dates.forEach(function(date) {
                                strDates += date['date'] + "<br>";
                            });

                            var strCustomer = " Name: " + item['customer_name'] + "<br>" + " Phone: " + item['customer_phone'] + "<br>" + " Email: " + item['customer_email'];

                            // add row
                            var strAmount = parseFloat(String(item['booking_amount'] * booking_dates.length).replace(/[^\d\.]/g, "")).toFixed(2);
                            var amount = '£ ' + strAmount;
                            var data = Bookings.datatable.row.add([ '#' +  item['order_id'], item['service_title'], strDates, strCustomer, amount, item['new_payment_date'], status, invoiced, actions]);
                            var row = Bookings.datatable.row( data[0] ).nodes().to$();

                            if(item['invoice'] != null) {
                                if(status == 'Completed')
                                    row.find('td:eq(7)').addClass('success');
                                else
                                    row.find('td:eq(7)').addClass('info');
                            }

                            row.find('td:eq(3)').addClass('text-left');
                        });

                        Bookings.datatable.order([0, 'asc']).draw();

                        // attach tooltip, popover
                        $( '[data-toggle=popover]' ).popover();
                        $( '[data-toggle=tooltip],[rel=tooltip]' ).tooltip({ container: 'body' });
                    }
                }
            },
            error : function(data){}
        });
    });

    // ----------------------------------------------------------------------------------------------
    // Filter Service Type
    // ----------------------------------------------------------------------------------------------

    $('#filterType').change(function(){
        var oTable = $('#bookings_datatable').dataTable();
        var fnVal = $(this).val();
        if(fnVal == 'All'){
            oTable.fnFilter( '', 1);
        } else if(fnVal == 'Home') {
            oTable.fnFilter( 'Home Cleaning', 1);
        } else {
            oTable.fnFilter( 'Business Cleaning', 1);
        }
    });

    // ----------------------------------------------------------------------------------------------
    // Filter Invoiced
    // ----------------------------------------------------------------------------------------------

    $('#filterInvoice').change(function(){
        var oTable = $('#bookings_datatable').dataTable();
        var fnVal = $(this).val();
        if(fnVal == 'All'){
            oTable.fnFilter( '', 8);
        } else if(fnVal == 'Yes') {
            oTable.fnFilter( 'Yes', 8);
        } else {
            oTable.fnFilter( 'No', 8);
        }
    });

}).apply(this, [jQuery]);