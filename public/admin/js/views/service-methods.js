/**
 * Created by kbin on 8/31/2018.
 */
(function($) {

    'use strict';

    var EditableTable = {

        options: {
            addButton: '#addToTable',
            table: '#method_datatable',
            dialog: {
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
            this.$addButton			= $( this.options.addButton );

            // dialog
            this.dialog				= {};
            this.dialog.$wrapper	= $( this.options.dialog.wrapper );
            this.dialog.$cancel		= $( this.options.dialog.cancelButton );
            this.dialog.$confirm	= $( this.options.dialog.confirmButton );

            return this;
        },

        build: function() {
            this.datatable = this.$table.DataTable({
                aoColumns: [
                    null,
                    null,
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
                .on('click', 'a.save-row', function( e ) {
                    e.preventDefault();

                    _self.rowSave( $(this).closest( 'tr' ) );
                })
                .on('click', 'a.cancel-row', function( e ) {
                    e.preventDefault();

                    _self.rowCancel( $(this).closest( 'tr' ) );
                })
                .on('click', 'a.edit-row', function( e ) {
                    e.preventDefault();

                    _self.rowEdit( $(this).closest( 'tr' ) );
                })
                .on( 'click', 'a.remove-row', function( e ) {
                    e.preventDefault();

                    var $row = $(this).closest( 'tr' ),
                        itemId = $row.attr('data-item-id');
                    var url = $(this).data('url');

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

                                    $.ajax({
                                        url: '/',
                                        method: 'GET',
                                        data: {
                                            id: itemId
                                        },
                                        success: function() {
                                            _self.rowRemove( $row, url);
                                        }
                                    });

                                    $.magnificPopup.close();
                                });
                            },
                            close: function() {
                                _self.dialog.$confirm.off( 'click' );
                            }
                        }
                    });
                });

            this.$addButton.on( 'click', function(e) {
                e.preventDefault();

                _self.rowAdd();
            });

            this.dialog.$cancel.on( 'click', function( e ) {
                e.preventDefault();
                $.magnificPopup.close();
            });

            return this;
        },

        // ==========================================================================================
        // ROW FUNCTIONS
        // ==========================================================================================
        rowAdd: function() {
            this.$addButton.attr({ 'disabled': 'disabled' });

            var actions,
                method_title,
                units,
                rate,
                addons,
                status,
                data,
                $row;

            status= [
                '<div class="radio-custom  radio-success col-md-4 mr-lg">',
                    '<input type="radio" id="status_on" name="method_status" checked>',
                    '<label for="status_on">Enable</label>',
                '</div>',
                '<div class="radio-custom radio-danger col-md-4">',
                    '<input type="radio" id="status_off" name="method_status">',
                    '<label for="status_off">Disable</label>',
                '</div>'
            ].join(' ');

            actions = [
                '<a href="#" class="hidden on-editing save-row"><i class="fa fa-save"></i></a>',
                '<a href="#" class="hidden on-editing cancel-row"><i class="fa fa-times"></i></a>',
            ].join(' ');

            units ='<a class="mb-xs mt-xs mr-xs btn-sm btn-primary"  style="cursor: not-allowed;" disabled>Units</a>';
            rate ='<a class="mb-xs mt-xs mr-xs btn-sm btn-primary" style="cursor: not-allowed;" disabled>Rate</a>';
            addons = '<a class="mb-xs mt-xs mr-xs btn-sm btn-primary" style="cursor: not-allowed;" disabled>Add-ons</a>';
            method_title = '<input type="text" class="form-control input-block hidden" value=""/>';

            data = this.datatable.row.add([ this.datatable.data().length+1, method_title, units, rate, addons ,status, actions ]);
            $row = this.datatable.row( data[0] ).nodes().to$();

            $row.addClass( 'adding' );
            $row.find( 'td:first' ).addClass( 'method-number text-center' );
            $row.find( 'td:eq(1)' ).addClass( 'method-name' );
            $row.find( 'td:eq(2)' ).addClass( 'btn-price  text-center' );
            $row.find( 'td:eq(3)' ).addClass( 'method-status text-center' );
            $row.find( 'td:eq(4)' ).addClass( 'text-center' );
            $row.find( 'td:eq(5)' ).addClass( 'text-center' );
            $row.find( 'td:last' ).addClass( 'actions text-center' );

            this.rowEdit( $row );
            this.datatable.order([0,'asc']).draw(); // always show fields
        },

        rowCancel: function( $row ) {
            location.reload();
        },

        rowEdit: function( $row ) {

            var editObj = $row.find('td.method-name');
            editObj.find('span').addClass('hidden');
            editObj.find('input').removeClass('hidden');

            var actionObj = $row.find('td.actions');
            actionObj.find('.edit-row').addClass('hidden');
            actionObj.find('.remove-row').addClass('hidden');
            actionObj.find('.save-row').removeClass('hidden');
            actionObj.find('.cancel-row').removeClass('hidden');
        },

        rowSave: function( $row ) {

            var service_id = $('#service_id').val();
            var item_id = 0;
            var title = $row.find('td.method-name input').val();

            var status = 'D';
            if($('#status_on', $row).prop("checked")) {
                status = 'E';
            }

            // create url
            var url = create_url;
            if(!$row.hasClass('adding')){
                item_id = $row.data('item-id');
                url = edit_url;
            }

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: url,
                type: 'post',
                data: {
                    service_id: service_id,
                    method_title: title,
                    method_id: item_id,
                    status: status
                },
                dataType: 'json',
                success: function(data) {
                    if(data.success){
                        location.reload();
                    }
                },
                error : function(xhr, status, error){
                    if (xhr.status === 422) {
                        // Parse validation errors from the response
                        var errors = xhr.responseJSON.errors;
            
                        // Construct error message from validation errors
                        var errorMessage = '';
                        $.each(errors, function(field, messages) {
                            errorMessage += messages.join(', ') + '<br>';
                        });
            
                        // Show error message to the user
                        showAlert('Validation Error', errorMessage, 'error');
                    } else {
                        // Handle other types of errors
                        showAlert('Error!', 'Can\'t save due to occur technical error.', 'error');
                    }
                    // showAlert('Error!', 'Can\'t save due to occur technical error.', 'error');
                }
            });

        },

        rowRemove: function( $row, delete_url ) {

            if ( $row.hasClass('adding') ) {
                this.$addButton.removeAttr( 'disabled' );
            }

            $.ajax({
                url: delete_url,
                method: 'get',
                dataType: 'json',
                success: function(data) {
                    showAlert('Success!', 'Deleted a Service Method now.', 'success');
                },
                error : function(data){
                    showAlert('Error!', 'Can\'t delete due to occur technical error.', 'error');
                }
            });

            this.datatable.row( $row.get(0) ).remove().draw();
        },

        rowSetActionsEditing: function( $row ) {
            $row.find( '.on-editing' ).removeClass( 'hidden' );
            $row.find( '.on-default' ).addClass( 'hidden' );
        },

        rowSetActionsDefault: function( $row ) {
            $row.find( '.on-editing' ).addClass( 'hidden' );
            $row.find( '.on-default' ).removeClass( 'hidden' );
        }
    };

    $(function() {
        EditableTable.initialize();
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

        notice.get().click(function () {
            notice.remove();
        });
    }

}).apply(this, [jQuery]);
