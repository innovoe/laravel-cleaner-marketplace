/**
 * Created by kbin on 9/1/2018.
 */
(function($) {

    'use strict';

    var customer_Payments = {

        options: {

            table: '#customer_datatable',             // main panels
            dialog: {                                   // confirm dialog for send invoice
                wrapper: '#send_invoice_dialog',
                cancelButton: '#dialogCancel',
                confirmButton: '#dialogConfirm'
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

            // send invoice dialog
            this.dialog				= {};
            this.dialog.$wrapper	= $( this.options.dialog.wrapper );
            this.dialog.$cancel		= $( this.options.dialog.cancelButton );
            this.dialog.$confirm	= $( this.options.dialog.confirmButton );

            return this;
        },

        build: function() {
            this.datatable = this.$table.DataTable({
                aoColumns: [ null, null, null, null, null, null, null, null, null, null, null, null, null]
            });

            window.dt = this.datatable;
            return this;
        },

        events: function() {
            var _self = this;
            this.$table

                // remove customer
                .on( 'click', 'a.send-inovoice', function( e ) {
                    e.preventDefault();
                    var order_id = $(this).data('order');
                    var invoice_url = $(this).data('link');
                    var email = $(this).data('email');
                    var name = $(this).data('name');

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
                                    $.ajax({
                                        url: invoice_url,
                                        data: {
                                            order_id: order_id,
                                            email: email,
                                            name: name
                                        },
                                        type: 'get',
                                        dataType: 'json',
                                        success: function(data) {
                                            if(data.success){
                                                location.reload();
                                            }
                                            e.preventDefault();
                                            $.magnificPopup.close();
                                        },
                                        error : function(data){
                                            e.preventDefault();
                                            $.magnificPopup.close();
                                        }
                                    });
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
        }
    };

    var cleaner_Payments = {

        options: {
            table: '#cleaner_datatable'         // main panels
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
                aoColumns: [ null, null, null, null, null, null, null, null]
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
        customer_Payments.initialize();
        cleaner_Payments.initialize();
    });

}).apply(this, [jQuery]);