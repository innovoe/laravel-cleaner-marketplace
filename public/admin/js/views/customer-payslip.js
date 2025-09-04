/**
 * Created by kbin on 9/1/2018.
 */
(function($) {

    'use strict';

    var Payslip = {

        options: {

            table: '#payslip_datatable',               // main panels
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
                aoColumns: [ null, null, null, null, null , null, null , null, { "bSortable": false }]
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
        Payslip.initialize();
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

        var editUrl = $(this).data('edit');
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
                type: $('#optView').val(),
                fnStart: $('#fnStart').val(),
                fnEnd: $('#fnEnd').val()
            },
            success: function(data) {
                if(data.success){
                    if(data.items){

                        Payslip.datatable.clear();

                        data.items.forEach(function(item) {

                            // url
                            var  edit_url = editUrl + '/' + item['id'];
                            var actions = "<a class='btn btn-success' data-plugin-tooltip data-toggle='tooltip' data-placement='top' data-original-title='View' href='" + edit_url + "'><i class='fa fa-print'></i></a>";
                            var data = Payslip.datatable.row.add([ '#' + item['order_id'], item['payment_method'], '£' + item['amount'], '$' + item['taxes'], '$' + item['discount'], '$' + item['net_amount'], item['payment_date'], item['payment_status'],  actions]);
                            Payslip.datatable.row( data[0] ).nodes().to$();
                        });

                        Payslip.datatable.order([0, 'asc']).draw();

                        // attach tooltip, popover
                        $( '[data-toggle=popover]' ).popover();
                        $( '[data-toggle=tooltip],[rel=tooltip]' ).tooltip({ container: 'body' });
                    }
                }
            },
            error : function(data){}
        });
    });


}).apply(this, [jQuery]);