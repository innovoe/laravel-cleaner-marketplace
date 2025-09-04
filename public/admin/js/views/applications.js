/**
 * Created by kbin on 9/1/2018.
 */
(function($) {

    'use strict';

    var Applications = {

        options: {

            table: '#application_datatable',            // main panels
            dialog: {                                   // confirm dialog for delete a service
                wrapper: '#dialog',
                cancelButton: '#dialogCancel',
                confirmButton: '#dialogConfirm'
            },
            convert: {                                  // confirm dialog for convert an application
                wrapper: '#confirm_dialog',
                cancelButton: '#convertCancel',
                confirmButton: '#convertYes'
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

            // convert dialog
            this.convert			= {};
            this.convert.$wrapper	= $( this.options.convert.wrapper );
            this.convert.$cancel	= $( this.options.convert.cancelButton );
            this.convert.$confirm	= $( this.options.convert.confirmButton );

            return this;
        },

        build: function() {
            this.datatable = this.$table.DataTable({
                aoColumns: [
                    null,
                    null,
                    null,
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

                // convert application
                .on( 'click', 'a.accept-row', function( e ) {

                    e.preventDefault();
                    var accept_url = $(this).data('url');

                    // show comfirm popup
                    $.magnificPopup.open({
                        items: {
                            src: _self.options.convert.wrapper,
                            type: 'inline'
                        },
                        preloader: false,
                        modal: true,
                        callbacks: {
                            change: function() {
                                _self.convert.$confirm.on( 'click', function( e ) {

                                    e.preventDefault();
                                    $.magnificPopup.close();
                                    window.location = accept_url;
                                });
                            },
                            close: function() {
                                _self.convert.$confirm.off( 'click' );
                            }
                        }
                    });
                })

                // remove application
                .on( 'click', 'a.remove-row', function( e ) {

                    e.preventDefault();
                    var remove_url = $(this).data('url');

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
                                    _self.removeCleaner(remove_url);
                                });
                            },
                            close: function() {
                                _self.dialog.$confirm.off( 'click' );
                            }
                        }
                    });
                });

            this.convert.$cancel.on( 'click', function( e ) {
                e.preventDefault();
                $.magnificPopup.close();
            });

            this.dialog.$cancel.on( 'click', function( e ) {
                e.preventDefault();
                $.magnificPopup.close();
            });

            return this;
        },

        // ==========================================================================================
        // remove application
        // ==========================================================================================

        removeCleaner: function(remove_url) {

            $.ajax({
                url: remove_url,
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
        Applications.initialize();
    });

}).apply(this, [jQuery]);