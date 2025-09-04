/*
 Name: 			Tables / Advanced - Examples
 Written by: 	Okler Themes - (http://www.okler.net)
 Theme Version: 	1.5.4
 */

(function($) {

    'use strict';

    var Sales1 = {

        options: {
            table: '#tab1_datatable'               // main panels
        },

        initialize: function() {
            this
                .setVars()
                .build()
        },

        setVars: function() {
            this.$table				= $( this.options.table );
            return this;
        },

        build: function() {
            this.datatable = this.$table.DataTable({
                aoColumns: [ null, null, null, null , null, null]
            });

            window.dt = this.datatable;
            return this;
        }
    };

    var Sales2 = {

        options: {
            table: '#tab2_datatable'               // main panels
        },

        initialize: function() {
            this
                .setVars()
                .build()
        },

        setVars: function() {
            this.$table				= $( this.options.table );
            return this;
        },

        build: function() {
            this.datatable = this.$table.DataTable({
                aoColumns: [ null, null, null, null]
            });

            window.dt = this.datatable;
            return this;
        }
    };

    var Sales3 = {

        options: {
            table: '#tab3_datatable'               // main panels
        },

        initialize: function() {
            this
                .setVars()
                .build()
        },

        setVars: function() {
            this.$table				= $( this.options.table );
            return this;
        },

        build: function() {
            this.datatable = this.$table.DataTable({
                aoColumns: [ null, null, null, null , null, null]
            });

            window.dt = this.datatable;
            return this;
        }
    };

    var Sales4 = {

        options: {
            table: '#tab4_datatable'               // main panels
        },

        initialize: function() {
            this
                .setVars()
                .build()
        },

        setVars: function() {
            this.$table				= $( this.options.table );
            return this;
        },

        build: function() {
            this.datatable = this.$table.DataTable({
                aoColumns: [ null, null, null, null]
            });

            window.dt = this.datatable;
            return this;
        }
    };

    // ==========================================================================================
    // Initialize
    // ==========================================================================================

    $(function() {
        Sales1.initialize();
        Sales2.initialize();
        Sales3.initialize();
        Sales4.initialize();
    });


}).apply(this, [jQuery]);
