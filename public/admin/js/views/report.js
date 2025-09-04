/**
 * Created by kbin on 9/1/2018.
 */
(function($) {

    'use strict';

    var Reports = {

        options: {
            table: '#report_datatable'               // table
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
                aoColumns: [ null, null, null, null, null, null, null, null, null, null]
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
        Reports.initialize();
    });

}).apply(this, [jQuery]);