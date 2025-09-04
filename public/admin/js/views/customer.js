/**
 * Created by kbin on 9/1/2018.
 */
(function($) {

    'use strict';

    var Customer = {

        options: {

            table: '#customer_datatable',               // main panels
            dialog: {                                   // confirm dialog for delete a service
                wrapper: '#dialog',
                cancelButton: '#dialogCancel',
                confirmButton: '#dialogConfirm'
            },
            chat: {
                wrapper: '#chat_dialog',
                closeButton: '#chatClose',
                email:  '#email'
            }
        },

        initialize: function() {
            this
                .setVars()
                .build()
                .events();
        },

        setVars: function() {
            this.$table				= $( this.options.table );

            // dialog
            this.dialog				= {};
            this.dialog.$wrapper	= $( this.options.dialog.wrapper );
            this.dialog.$cancel		= $( this.options.dialog.cancelButton );
            this.dialog.$confirm	= $( this.options.dialog.confirmButton );

            // chat
            this.chat				= {};
            this.chat.$wrapper	    = $( this.options.chat.wrapper );
            this.chat.$close		= $( this.options.chat.closeButton );
            this.chat.$email		= $( this.options.chat.email );

            return this;
        },

        build: function() {
            this.datatable = this.$table.DataTable({
                aoColumns: [ null, null, null, null, null, null , null, { "bSortable": false }]
            });

            window.dt = this.datatable;
            return this;
        },

        events: function() {
            var _self = this;
            this.$table

                // chat
                .on( 'click', 'a.chat-row', function( e ) {

                    e.preventDefault();

                    var customer_id = $(this).data('id');
                    var email = $(this).data('email');
                    _self.chat.$email.val(email);

                    // show comfirm popup
                    $.magnificPopup.open({
                        items: {
                            src: _self.options.chat.wrapper,
                            type: 'inline'
                        },
                        preloader: false,
                        modal: true,
                        callbacks: {
                            change: function() {
                                _self.chat.$close.on( 'click', function( e ) {
                                    e.preventDefault();
                                    $.magnificPopup.close();
                                });
                            }
                        }
                    });
                })

                // remove customer
                .on( 'click', 'a.remove-row', function( e ) {

                    e.preventDefault();
                    var delete_url = $(this).data('url');

                    // show comfirm popup
                    $.magnificPopup.open({
                        items: {
                            src: _self.options.dialog.wrapper,
                            type: 'inline'
                        },
                        preloader: false,
                        modal: true,
                        callbacks: {
                            change: function() {
                                _self.dialog.$confirm.on( 'click', function( e ) {

                                    e.preventDefault();
                                    $.magnificPopup.close();
                                    _self.delete(delete_url);
                                });

                                _self.dialog.$cancel.on( 'click', function( e ) {
                                    e.preventDefault();
                                    $.magnificPopup.close();
                                });
                            },
                            close: function() {
                                _self.dialog.$confirm.off( 'click' );
                            }
                        }
                    });
                });

            return this;
        },

        // ==========================================================================================
        // delete staff
        // ==========================================================================================

        delete: function(delete_url) {

            // delete customer
            $.ajax({
                url: delete_url,
                type: 'get',
                dataType: 'json',
                success: function(data) {
                    if(data.success){
                        location.reload();
                    }
                },
                error : function(data){}
            });
        }
    };

    // ==========================================================================================
    // Initialize
    // ==========================================================================================

    $(function() {
        Customer.initialize();
    });

    // ==========================================================================================
    // Filter Customer
    // ==========================================================================================

    $('.btn-apply').click(function(){

        // get customer
        var json_customer = $(this).data('customer');
        var strCustomer = JSON.stringify(json_customer);
        var customers = JSON.parse(strCustomer);

        // reset
        resetFilter(json_customer);

        // get val
        var oTable = $('#customer_datatable').dataTable();
        var fnVal = $('#filter_input').val();
        var fnItem = parseInt($('#filter_item').val()) ;

        if(fnItem == 4){

            // service type
            fnVal = $('#filterCustomer').val();
            if (fnVal == 'All') {
                oTable.fnFilter('', fnItem);
            } else {
                oTable.fnFilter(fnVal, fnItem);
            }

        } else if(fnItem == 6) {

            // date
            filterDate(customers);

        } else {
            oTable.fnFilter(fnVal, fnItem);
        }
    });

    // clear filters
    $('.btn-clear').click(function(){

        // reset
        resetFilter($(this).data('customer'));

        // clear
        $('#filter_input').val('');
        $('#filter_start').val('');
        $('#filter_end').val('');

        //hidden
        $('.filter_input').removeClass('hidden');
        $('.filter_date').addClass('hidden');
        $('.filter_service').addClass('hidden');
        $('#filter_item').val('0');
        $('#filterCustomer').val('All');
    });

    function resetFilter(json_customer)
    {
        var oTable = $('#customer_datatable').dataTable();
        oTable.fnFilter('', 0);
        oTable.fnFilter('', 1);
        oTable.fnFilter('', 2);
        oTable.fnFilter('', 3);
        oTable.fnFilter('', 4);
        oTable.fnFilter('', 5);
        oTable.fnFilter('', 6);
        oTable.fnClearTable();

        // get customer list
        var strCustomer = JSON.stringify(json_customer);
        var customers = JSON.parse(strCustomer);
        customers.forEach(function(customer){
            addCustomer(customer);
        });
    }

    $('#filter_item').change(function(){

        $('.filter_service').addClass('hidden');
        $('.filter_date').addClass('hidden');

        var fnItem = parseInt($(this).val());
        if(fnItem == 4){
            $('.filter_input').addClass('hidden');
            $('.filter_service').removeClass('hidden');
        } else if(fnItem == 6){
            $('.filter_input').addClass('hidden');
            $('.filter_date').removeClass('hidden');
        } else {
            $('.filter_input').removeClass('hidden');
        }
    });

    // filter by date
    function filterDate(customers){

        // get start, end date
        var strStartDate = $('#filter_start').val();
        var strEndDate = $('#filter_end').val();
        if(strStartDate == '')
            strStartDate = '1900-01-01';
        if(strEndDate == '')
            strEndDate = '3000-01-01';
        var start_date = new Date(strStartDate);
        var end_date = new Date(strEndDate);

        // clear table
        var oTable = $('#customer_datatable').dataTable();
        oTable.fnClearTable();

        // get rows
        customers.forEach(function(customer){
            var strBookDate = customer['cus_dt'].substr(0,10);
            var bookingDate = new Date(strBookDate);
            if((bookingDate >= start_date) && (bookingDate <= end_date)){
                addCustomer(customer);
            }
        });

        // attach tooltip, popover
        $( '[data-toggle=popover]' ).popover();
        $( '[data-toggle=tooltip],[rel=tooltip]' ).tooltip({ container: 'body' });
    }

    // add customer row
    function addCustomer(customer)
    {
        var booking_url = bookingUrl + '/' + customer['id'];
        var invoice_url = invoiceUrl + '/' + customer['id'];
        var receipt_url = receiptUrl + '/' + customer['id'];
        var credit_url = creditUrl + '/' + customer['id'];
        var payslip_url = payslipUrl + '/' + customer['id'];
        var delete_url = deleteUrl + '/' + customer['id'];
        var state_url = stateUrl + '/' + customer['id'];

        var actions, data, $row;
        actions = [
            '<a class="btn btn-success" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Bookings" href="' + booking_url + '"><i class="fa fa-tags"></i></a>',
            '<a class="btn btn-dark" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Invoices" href="' + invoice_url + '"><i class="fa fa-send"></i></a>',
            '<a class="btn btn-primary" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Receipts" href="' + receipt_url + '"><i class="fa fa-book"></i></a>',
            '<a class="btn btn-warning" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Credit Notes" href="' + credit_url +'"><i class="fa fa-credit-card"></i></a>',
            '<a class="btn btn-danger" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Statement" href="' + state_url + '"><i class="fa fa-eye"></i></a>',
            '<a class="btn btn-info chat-row" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Send Message" data-id="' + customer['id'] + '" data-email="' + customer['email'] + '"><i class="fa fa-comments"></i></a>',
            '<a class="btn btn-danger remove-row" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Delete" data-url="' + delete_url + '"><i class="fa fa-trash"></i></a>'
        ].join(' ');

        var strName = customer['first_name'] + ' ' + customer['last_name'];
        var strEmail = customer['email'];
        var strPhone = customer['phone'];
        var strType = customer['serviceType'];
        var strAddress = customer['address'];
        var strDate = customer['cus_dt'];

        data = Customer.datatable.row.add([ customer['id'], strName, strEmail, strPhone, strType, strAddress, strDate, actions ]);
        $row = Customer.datatable.row( data[0] ).nodes().to$();
        $row.find( 'td:last' ).addClass( 'actions' );
        Customer.datatable.order([0,'asc']).draw();
    }

}).apply(this, [jQuery]);