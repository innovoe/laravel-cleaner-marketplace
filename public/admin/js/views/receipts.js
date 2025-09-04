/**
 * Created by kbin on 9/1/2018.
 */
(function($) {

    'use strict';

    var Receipts = {

        options: {

            table: '#receipts_datatable',          // main panels
            dialog: {                           // confirm dialog for delete a service
                wrapper: '#dialog',
                cancelButton: '#dialogCancel',
                confirmButton: '#dialogConfirm'
            },
            customerDetail: {                         // confirm dialog for customer information
                wrapper: '#customer_modal',
                cancelButton: '#dialogClose'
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

            // customer
            this.customerDetail				= {};
            this.customerDetail.$wrapper	= $( this.options.customerDetail.wrapper );
            this.customerDetail.$cancel		= $( this.options.customerDetail.cancelButton );

            return this;
        },

        build: function() {
            this.datatable = this.$table.DataTable({
                aoColumns: [
                    null,
                    null,
                    null,
                    { "bSortable": false },
                    { "bSortable": false },
                    null,
                    { "bSortable": false }
                ]
            });

            window.dt = this.datatable;

            return this;
        },

        events: function() {
            var _self = this;
            this.$table

                // customer detail
                .on( 'click', 'a.customer-row', function( e ) {

                    e.preventDefault();
                    var customer = $(this).data('customer');
                    $('.client_name').html(customer['first_name'] + ' ' + customer['last_name']);
                    $('.client_email').html(customer['email']);
                    $('.client_phone').html(customer['phone']);
                    $('.client_address').html(customer['address']);

                    // show comfirm popup
                    $.magnificPopup.open({
                        items: {
                            src: _self.options.customerDetail.wrapper,
                            type: 'inline'
                        },
                        preloader: false,
                        modal: true,
                        callbacks: {
                            change: function() {},
                            close: function() {}
                        }
                    });
                })

                // remove cleaner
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
                            },
                            close: function() {
                                _self.dialog.$confirm.off( 'click' );
                            }
                        }
                    });
                });

            this.dialog.$cancel.on( 'click', function( e ) {
                e.preventDefault();
                $.magnificPopup.close();
            });

            this.customerDetail.$cancel.on( 'click', function( e ) {
                e.preventDefault();
                $.magnificPopup.close();
            });

            return this;
        },

        // ==========================================================================================
        // delete receipt
        // ==========================================================================================

        delete: function(delete_url) {

            // delete staff
            $.ajax({
                url: delete_url,
                type: 'get',
                dataType: 'json',
                success: function(data) {
                    if(data.success){
                        location.reload();
                    }
                },
                error : function(data){
                    showAlert('Error!', 'Can\'t delete due to occur technical error.', 'error');
                }
            });
        }
    };

    $(function() {
        Receipts.initialize();
    });

    // ==========================================================================================
    // Receipts Filtering
    // ==========================================================================================

    $('#optView').change(function(){
        if($(this).val() == 'Custom'){
            $('.date-range').removeClass('hidden');
        } else {
            $('.date-range').addClass('hidden');
        }
    });

    $('.btn-apply').click(function(){

        var editUrl = $(this).data('edit');
        var deleteUrl = $(this).data('delete');
        var customerId = $(this).data('customer');

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: $('#optView').data('url'),
            type: 'post',
            dataType: 'json',
            data: {
                customerId: customerId,
                filter: $('#optView').data('filter'),
                type: $('#optView').val(),
                fnStart: $('#fnStart').val(),
                fnEnd: $('#fnEnd').val()
            },
            success: function(data) {
                if(data.success){
                    if(data.items){
                        Receipts.datatable.clear();

                        var total_amount = 0;
                        var index = 1;
                        data.items.forEach(function(item) {

                            // url
                            var edit_url = editUrl + '/' + item['id'];
                            var delete_url = deleteUrl + '/' + item['id'];
                            var strCustomer = JSON.stringify(item['customer']);
                            var customer = JSON.parse(strCustomer);

                            // td
                            var edit_row = "<a class='edit-row' data-plugin-tooltip data-toggle='tooltip' data-placement='top' data-original-title='View' href='" + edit_url + "'><i class='fa fa-edit'></i></a>";
                            var customer_row = "<a class='customer-row' data-toggle='popover' data-container='body' data-placement='left' data-customer = '" + strCustomer + "'><i class='fa fa-user'></i></a>";
                            var remove_row =  "<a class='remove-row' data-plugin-tooltip data-toggle='tooltip' data-placement='top' data-original-title='Remove' href='" + delete_url + "'><i class='fa fa-trash'></i></a>";
                            var actions = [edit_row, customer_row, remove_row].join(' ');

                            // invoice id
                            var strInvoiceId = '#' + item['invoice_id'];
                            if(item['invoice_id'] == '0')
                                strInvoiceId = '- - - - - - -';

                            // booking id
                            var strBookId = '#' + item['booking_id'];
                            if(item['booking_id'] == '0')
                                strBookId = '- - - - - - -';

                            // create date
                            var create_date = item['create_date'].slice(0, 10);

                            // add row
                            var data = Receipts.datatable.row.add(['#' + item['id'], strInvoiceId, item['customer']['email'], item['cleanTimes'] + ' Hrs', '£' + item['total'], create_date, actions]);
                            var $row = Receipts.datatable.row( data[0] ).nodes().to$();
                            $row.find( 'td:last' ).addClass( 'actions' );

                            index++;

                            // total amount
                            total_amount += parseInt(item['total']);
                        });

                        if(index > 1){
                            // total amount
                            var data = Receipts.datatable.row.add([ '- -', '', '', 'Total', '£' + total_amount, '', '']);
                            Receipts.datatable.row( data[0] ).nodes().to$();
                        }

                        Receipts.datatable.order([0, 'asc']).draw();

                        // attach tooltip, popover
                        $( '[data-toggle=popover]' ).popover();
                        $( '[data-toggle=tooltip],[rel=tooltip]' ).tooltip({ container: 'body' });
                    }
                }
            },
            error : function(data){}
        });
    });

    // ==========================================================================================
    // create a receipt
    // ==========================================================================================

    $('#btn_save').click(function() {

        var url = $(this).data('url');
        var loadUrl = $(this).data('return');

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: url,
            type: 'post',
            dataType: 'json',
            data: {
                order_id: $('#order_id').val(),
                cleanTimes: $('#cleanTimes').val(),
                cleanPrice: $('#cleanPrice').val(),
                service_fee: $('#service_fee').val(),
                weeklyDiscount: $('#weeklyDiscount').val(),
                sundayPremium: $('#sundayPremium').val(),
                total: $('#total').val()

            },
            success: function(data) {
                if(data.success){
                    window.location = loadUrl;
                }
            },
            error : function(data){
                showAlert('Warning', 'Please check the fields.', 'danger');
            }
        });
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