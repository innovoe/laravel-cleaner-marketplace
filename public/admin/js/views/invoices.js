/**
 * Created by kbin on 9/1/2018.
 */
(function($) {

    'use strict';

    var Invoices = {

        options: {

            table: '#invoices_datatable',             // main panels
            dialog: {                                 // confirm dialog for delete a service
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
                aoColumns: [ null, null, null, { "bSortable": false }, { "bSortable": false }, null, null, { "bSortable": false }]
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

                this.customerDetail.$cancel.on( 'click', function( e ) {
                    e.preventDefault();
                    $.magnificPopup.close();
                })

                this.dialog.$cancel.on( 'click', function( e ) {
                    e.preventDefault();
                    $.magnificPopup.close();
                });

            return this;
        },

        // ==========================================================================================
        // delete invoice
        // ==========================================================================================

        delete: function(delete_url) {

            // delete invoice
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
        Invoices.initialize();
    });

    // ==========================================================================================
    // Invoice Filtering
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
        var receiptUrl = $(this).data('receipt');
        var creditUrl = $(this).data('credit');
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
                        Invoices.datatable.clear();

                        var total_amount = 0;
                        var index = 1;
                        data.items.forEach(function(item) {

                            // url
                            var edit_url = editUrl + '/' + item['id'];
                            var delete_url = deleteUrl + '/' + item['id'];
                            var receipt_url = receiptUrl + '/' + item['id'];
                            var credit_url = creditUrl + '/' + item['id'];

                            var strStatus = (item['status'] == 0) ? 'Unpaid' : 'Paid';
                            var strCustomer = JSON.stringify(item['customer']);
                            var customer = JSON.parse(strCustomer);

                            var receipt_class, credit_class;
                            if(item['receipt_id'] == 0)
                                receipt_class = 'hidden';
                            if(item['credit_id'] == 0)
                                credit_class = 'hidden';

                            // td
                            var edit_row = "<a class='edit-row' data-plugin-tooltip data-toggle='tooltip' data-placement='top' data-original-title='View' href='" + edit_url + "'><i class='fa fa-print'></i></a>";
                            var receipt_row = "<a class='" + receipt_class + "' data-plugin-tooltip data-toggle='tooltip' data-placement='top' data-original-title='Receipt' href='" + receipt_url  + "'><i class='fa fa-book'></i></a>";
                            var credit_row = "<a class='" + credit_class + "' data-plugin-tooltip data-toggle='tooltip' data-placement='top' data-original-title='Credit' href='" + credit_url + "'><i class='fa fa-credit-card'></i></a>";
                            var customer_row = "<a class='customer-row' data-toggle='popover' data-container='body' data-placement='left' data-customer = '" + strCustomer + "'><i class='fa fa-user'></i></a>";
                            var remove_row =  "<a class='remove-row' data-plugin-tooltip data-toggle='tooltip' data-placement='top' data-original-title='Remove' href='" + delete_url + "'><i class='fa fa-trash'></i></a>";

                            var actions = [edit_row, receipt_row, credit_row, customer_row, remove_row].join(' ');

                            // create date
                            var create_date = item['create_date'].slice(0, 10);

                            // booking id
                            var strBookId = '#' + item['booking_id'];
                            if(item['booking_id'] == '0')
                                strBookId = '- - - - - - -';

                            // add row
                            var data = Invoices.datatable.row.add([ strBookId, '#' + item['id'],  item['cleaner']['email'], item['customer']['email'], '£' + item['amount'], create_date, strStatus, actions]);
                            var $row = Invoices.datatable.row( data[0] ).nodes().to$();
                            $row.find( 'td:last' ).addClass( 'actions' );

                            index++;

                            // total amount
                            total_amount += parseInt(item['amount']);
                        });

                        if(index > 1){
                            // total amount
                            var data = Invoices.datatable.row.add([ '- - - - - - -', '', '', 'Total', '£' + total_amount, '', '', '']);
                            Invoices.datatable.row( data[0] ).nodes().to$();
                        }

                        // redraw
                        Invoices.datatable.order([0, 'asc']).draw();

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
    // create a note
    // ==========================================================================================

    $('#btn_save').click(function() {

        var url = $(this).data('url');
        var loadUrl = $(this).data('return');

        var receiptID = 0, creditID = 0;
        if($('#chkReceipt').prop("checked")){
            receiptID = $('#receiptList').val();
        }

        if($('#chkCredit').prop("checked")){
            creditID = $('#creditList').val();
        }

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: url,
            type: 'post',
            dataType: 'json',
            data: {
                booking_id: $('#booking_id').val(),
                receipt_id: receiptID,
                credit_id: creditID
            },
            success: function(data) {
                if(data.success){
                    window.location = loadUrl;
                }
            },
            error : function(data){}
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