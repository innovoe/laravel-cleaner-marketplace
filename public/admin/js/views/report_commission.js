/*
 Name: 			Tables / Advanced - Examples
 Written by: 	Okler Themes - (http://www.okler.net)
 Theme Version: 	1.5.4
 */

(function($) {

    'use strict';


    var Commissions = {

        options: {
            table: '#commission_datatable'          // main panels
        },

        initialize: function() {
            this
                .setVars()
                .build();
        },

        setVars: function() {
            this.$table				= $( this.options.table );
            return this;
        },

        build: function() {
            this.datatable = this.$table.DataTable({

                sDom: "<'text-right export-row mb-md'T>" + $.fn.dataTable.defaults.sDom,
                oTableTools: {
                    sSwfPath: this.$table.data('swf-path'),
                    aButtons: [
                        {
                            sExtends: 'pdf',
                            sButtonText: 'PDF'
                        },
                        {
                            sExtends: 'csv',
                            sButtonText: 'CSV'
                        },
                        {
                            sExtends: 'xls',
                            sButtonText: 'Excel'
                        },
                        {
                            sExtends: 'print',
                            sButtonText: 'Print',
                            sInfo: 'Please press CTR+P to print or ESC to quit'
                        }
                    ]
                },
                aoColumns: [null, null, null, null, null]
            });

            window.dt = this.datatable;
            return this;
        }
    };

    $(function() {
        Commissions.initialize();
    });

}).apply(this, [jQuery]);
