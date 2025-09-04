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
                aoColumns: [ null, null, null, null, null, null, null, null, null, { "bSortable": false }]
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
        var cleanerId = $(this).data('cleaner');

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: $('#optView').data('url'),
            type: 'post',
            dataType: 'json',
            data: {
                cleanerId: cleanerId,
                type: $('#optView').val(),
                fnStart: $('#fnStart').val(),
                fnEnd: $('#fnEnd').val()
            },
            success: function(data) {
                if(data.success){
                    if(data.items){

                        Bookings.datatable.clear();

                        var index = 1;
                        data.items.forEach(function(item) {

                            // url
                            var  invoice_url, detail_url, invoice_row, detail_row, invoiced, actions;
                            detail_url  = detailUrl + '/' + item['order_id'];
                            detail_row =  "<a class='btn btn-success' data-plugin-tooltip data-toggle='tooltip' data-placement='top' data-original-title='Booking Detail' href='" + detail_url + "'><i class='fa fa-tag'></i></a>";

                            // td
                            if(item['invoice'] != null){

                                invoiced = 'Invoiced';
                                invoice_url = invoiceUrl + '/' + item['invoice']['id'];
                                invoice_row = "<a class='btn btn-primary' data-plugin-tooltip data-toggle='tooltip' data-placement='top' data-original-title='Invoice' href='" + invoice_url + "'><i class='fa fa-send'></i></a>";
                                actions = [invoice_row, detail_row].join(' ');

                            } else {
                                invoiced = 'Pending';
                                actions = [detail_row].join(' ');
                            }

                            // add row
                            var data = Bookings.datatable.row.add([ index, item['service_title'], item['order_date'], item['payment_date'], item['customer_name'], item['customer_phone'], item['customer_email'], '£'+item['booking_amount'], invoiced, actions]);
                            var row = Bookings.datatable.row( data[0] ).nodes().to$();

                            if(item['invoice'] != null) {
                                row.find('td:eq(8)').addClass('info');
                            }

                            index++;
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
        } else if(fnVal == 'Invoiced') {
            oTable.fnFilter( 'Invoiced', 8);
        } else {
            oTable.fnFilter( 'Pending', 8);
        }
    });

}).apply(this, [jQuery]);