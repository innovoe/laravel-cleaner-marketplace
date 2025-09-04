/**
 * Created by kbin on 9/1/2018.
 */
(function($) {

    'use strict';

    var Potential = {

        options: {

            table: '#potential_datatable',               // main panels
            dialog: {                                   // confirm dialog for delete a service
                wrapper: '#dialog',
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

            // dialog
            this.dialog				= {};
            this.dialog.$wrapper	= $( this.options.dialog.wrapper );
            this.dialog.$cancel		= $( this.options.dialog.cancelButton );
            this.dialog.$confirm	= $( this.options.dialog.confirmButton );

            return this;
        },

        build: function() {
            this.datatable = this.$table.DataTable({
                aoColumns: [ null, null, null, null, null, null, { "bSortable": false }]
            });

            window.dt = this.datatable;
            return this;
        },

        events: function() {
            var _self = this;
            this.$table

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
        Potential.initialize();
    });

}).apply(this, [jQuery]);