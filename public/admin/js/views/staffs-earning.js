/**
 * Created by kbin on 9/1/2018.
 */
(function($) {

    'use strict';

    var Staffs = {

        options: {

            table: '#service_datatable',          // main panels
            dialog: {                           // confirm dialog for delete a service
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
                aoColumns: [
                    null,                           // id
                    null,                           // client
                    null,                           // cleaner
                    null,                           // service name
                    null,                           // booking date
                    null,                           // booking time
                    null                            // commission total
                ]
            });

            window.dt = this.datatable;

            return this;
        },

        events: function() {
            var _self = this;

            this.dialog.$cancel.on( 'click', function( e ) {
                e.preventDefault();
                $.magnificPopup.close();
            });

            return this;
        }
    };

    $(function() {
        Staffs.initialize();
    });

    // ==========================================================================================
    // Change Date Range for Earning
    // ==========================================================================================
    $('#optView').change(function(){
        if($(this).val() == 'Custom'){
            $('.date-range').removeClass('hidden');
        } else {
            $('.date-range').addClass('hidden');
        }
    });

    $('.btn-apply').click(function(){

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
                        Staffs.datatable.clear();

                        var index = 1;
                        data.items.forEach(function(item) {

                            Staffs.datatable.row.add([
                                '#' + item['order_id'],
                                item['client_name'],
                                item['cleaner_name'],
                                item['service_name'],
                                item['booking_date_time'].slice(0, 10),
                                item['booking_date_time'].slice(11, 16),
                                '$' + item['booking_nettotal'] + '.00'
                            ]);

                            index++;
                        });

                        Staffs.datatable.order([0, 'asc']).draw();
                    }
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