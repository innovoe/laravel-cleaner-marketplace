/**
 * Created by kbin on 9/1/2018.
 */
(function($) {

    'use strict';

    var Statement = {

        options: {

            table: '#statement_datatable'              // main panels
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
                aoColumns: [ null, null, null, null , null]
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
        Statement.initialize();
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
                    if(data.items) {

                        Statement.datatable.clear();

                        var rowIndex = 1;
                        data.items.forEach(function (item) {

                            // invoice
                            var strInvoice = '- - - - - - -';
                            if(item['invoice'] != null)
                                strInvoice = '#' + item['invoice']['id'];

                            // payslip
                            var date, amount, method;
                            if(item['payslip'] != null){
                                date = item['payslip']['payment_date'];
                                method = item['payslip']['payment_method'];
                                amount = '£' + item['payslip']['net_amount'];
                            } else {
                                date = '- - - - - - -';
                                method = '- - - - - - -';
                                amount = '- - - - - - -';
                            }

                            // url
                            var data = Statement.datatable.row.add([
                                rowIndex,
                                strInvoice,
                                method,
                                amount,
                                date]);

                            Statement.datatable.row(data[0]).nodes().to$();
                        });

                        Statement.datatable.order([0, 'asc']).draw();
                    }
                }
            },
            error : function(data){}
        });
    });


}).apply(this, [jQuery]);