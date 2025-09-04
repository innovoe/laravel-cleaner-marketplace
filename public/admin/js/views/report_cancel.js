/*
 Name: 			Tables / Advanced - Examples
 Written by: 	Okler Themes - (http://www.okler.net)
 Theme Version: 	1.5.4
 */

(function($) {

    'use strict';

    var datatableInit = function() {

        var $table = $('#cancel_datatable');

        $table.dataTable({
            sDom: "<'text-right export-row mb-md'T>" + $.fn.dataTable.defaults.sDom,
            oTableTools: {
                sSwfPath: $table.data('swf-path'),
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
            aoColumns: [ null, { "bSortable": false }, { "bSortable": false },  { "bSortable": false }, { "bSortable": false }]
        });

    };

    $(function() {
        datatableInit();
    });

}).apply(this, [jQuery]);
