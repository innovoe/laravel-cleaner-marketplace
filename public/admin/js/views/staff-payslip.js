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
                aoColumns: [ null, null, null, null, null, null ]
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
    // filter year, month
    // ==========================================================================================

    $('#fnYear').change(function(){
        filterMonth();
    });

    $('#fnMonth').change(function(){
        filterMonth();
    });

    function filterMonth()
    {
        var oTable = $('#payslip_datatable').dataTable();
        var year = $('#fnYear').val();
        var month = $('#fnMonth').val();

        if(month == 'All'){
            oTable.fnFilter(year, 5);
        } else {
            oTable.fnFilter(year + '-' + month, 5);
        }
    }

    // generate payslip
    $('.btn-generate').click(function(){

        var oTable = $('#payslip_datatable').dataTable();
        var settings = oTable.fnSettings();
        if(settings.aiDisplay.length == 0){
            showAlert('Generate Warning', 'Table is empty.', 'warning');
            return;
        }

        var url = $(this).data('url');
        var year = $('#fnYear').val();
        var month = $('#fnMonth').val();
        url += '/' + year + '-' + month;
        window.location = url;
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