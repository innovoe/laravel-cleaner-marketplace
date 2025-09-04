/**
 * Created by kbin on 8/31/2018.
 */
(function($) {

    'use strict';
    var ServiceUnit = {

        options: {
            table: '#unit-panels',         // main panels

            dialog: {                       // confirm dialog for delete a service
                wrapper: '#dialog',
                cancelButton: '#dialogCancel',
                confirmButton: '#dialogConfirm'
            }
        },

        initialize: function() {
            this
                .setVars()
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

        events: function() {
            var _self = this;

            this.$table
                .on('click', 'a.update-price', function( e ) {      // update price
                    e.preventDefault();
                    _self.updatePrice( $(this));
                })
                .on('click', 'a.remove-price', function( e ) {      // delete price
                    e.preventDefault();
                    _self.deletePrice( $(this));
                })
                .on('click', 'a.new-price', function( e ) {        // new price
                    e.preventDefault();
                    _self.addPrice( $(this));
                })
                .on('click', 'a.update-row', function( e ) {       // update service
                    e.preventDefault();
                    _self.update( $(this). closest('.panel-body'), $(this).data('url'));
                })
                .on( 'click', 'a.remove-row', function( e ) {       // remove service

                    e.preventDefault();
                    var panel_body = $(this).closest('.panel');
                    var method_id = $(this).data('method-id');
                    var url = $(this).data('url');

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
                                    _self.delete(panel_body, method_id, url);
                                });
                            },
                            close: function() {
                                _self.dialog.$confirm.off( 'click' );
                            }
                        }
                    });
                });

            this.dialog.$cancel.on( 'click', function( e ) {
                e.preventDefault();
                $.magnificPopup.close();
            });

            return this;
        },

        // ==========================================================================================
        // update price
        // ==========================================================================================

        updatePrice: function($price) {

            var form_group = $price.closest('.form-group');
            var unitVal = form_group.find('#unit').val();
            var rateVal = form_group.find('#rate').val();
            var ruleVal = (form_group.find('#rules').val() == '=') ? 'E' : 'G';
            var rate_id = $price.data('rate-id');

            // validation

            // send post with ajax
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: update_price_url,
                type: 'post',
                data: {
                    rate_id: rate_id,
                    units: unitVal,
                    rates: rateVal,
                    rules: ruleVal
                },
                dataType: 'json',
                success: function(data) {
                    showAlert('Success!', 'Updated a rule now.', 'success');
                },
                error : function(data){
                    showAlert('Error!', 'Can\'t update due to occur technical error. Please check the fields.', 'error');
                }
            });
        },

        // ==========================================================================================
        // delete price
        // ==========================================================================================

        deletePrice: function($price) {

            var form_group = $price.closest('.form-group');
            var rate_id = $price.data('rate-id');

            // send post with ajax
            $.ajax({
                url: delete_price_url + '/' + rate_id,
                type: 'get',
                dataType: 'json',
                success: function(data) {
                    // delete rate row
                    form_group.remove();
                    showAlert('Success!', 'Deleted a rule now.', 'success');
                },
                error : function(data){
                    showAlert('Error!', 'Can\'t delete due to occur technical error.', 'error');
                }
            });
        },

        // ==========================================================================================
        // Add a new price
        // ==========================================================================================

        addPrice: function($price) {

            var form_group = $price.closest('.form-group');
            var unitVal = form_group.find('#unit').val();
            var rateVal = form_group.find('#rate').val();
            var ruleVal = (form_group.find('#rules').val() == '=') ? 'E' : 'G';
            var unit_id = $price.data('unit-id');

            var newElement= [
                '<div class="row form-group">',
                '<label class="col-md-2 control-label">Quantity</label>',
                '<div class="col-md-2">',
                '<input class="form-control" type="text" data-msg-required="Please enter the unit." placeholder="1" id="unit" required>',
                '</div>',
                '<div class="col-md-2">',
                '<select class="form-control" id="rules">',
                '<option>=</option>',
                '<option>></option>',
                '</select>',
                '</div>',
                '<div class="col-md-3">',
                '<input class="form-control" type="text" data-msg-required="Please enter the rate." placeholder = "Price" id="rate" required>',
                '</div>',
                '<div class="col-md-3">',
                '<a href="#" class="btn btn-success new-price" data-unit-id=' + unit_id + '><i class="fa fa-save"></i></a>',
                '<a href="#" class="btn btn-success update-price hidden" data-rate-id=""><i class="fa fa-refresh"></i></a>',
                '<a href="#" class="btn btn-danger remove-price hidden" data-rate-id=""><i class="fa fa-remove"></i></a>',
                '</div>',
                '</div>'
            ].join(' ');

            // send post with ajax
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: insert_price_url,
                type: 'post',
                data: {
                    units_id: unit_id,
                    units: unitVal,
                    rules: ruleVal,
                    rates: rateVal
                },
                dataType: 'json',
                success: function(data) {

                    // remove new-price
                    if(data.success){
                        $price.remove();
                        form_group.find('.update-price').removeClass('hidden');
                        form_group.find('.remove-price').removeClass('hidden');
                        form_group.find('.update-price').attr({'data-rate-id' : data.rate_id});
                        form_group.find('.remove-price').attr({'data-rate-id' : data.rate_id});

                        // add a new price group
                        form_group.parent().append(newElement);
                        showAlert('Success!', 'Added a rule now.', 'success');
                    }
                },
                error : function(data){
                    showAlert('Error!', 'Can\'t add due to occur technical error. Please check the fields.', 'error');
                }
            });
        },

        // ==========================================================================================
        // Update addons_service
        // ==========================================================================================

        update: function($service_body, update_url) {

            // properties
            var units_title = $service_body.find('#units_title').val();
            var base_price = $service_body.find('#basic_price').val();
            var maxlimit = $service_body.find('#maxlimit').val();
            var times = $service_body.find('#times').val();
            var half_section = ($service_body.find('#half_section').prop("checked") ? 'E' : 'D');
            var status = ($service_body.find('#status').prop("checked") ? 'E' : 'D');

            // service id
            var service_id = $service_body.find('#service_id').val();
            var unit_id = $service_body.find('#unit_id').val();

            // update method
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: update_url,
                type: 'post',
                dataType: 'json',
                data: {
                    services_id: service_id,
                    unit_id: unit_id,
                    units_title: units_title,
                    base_price: base_price,
                    times : times,
                    maxlimit: maxlimit,
                    half_section: half_section,
                    status : status
                },
                success: function(data) {
                    if(data.success){
                        showAlert('Success!', 'Updated a method now.', 'success');
                    }
                },
                error : function(data){
                    showAlert('Error!', 'Can\'t update due to occur technical error. Please check the fields.', 'error');
                }
            });
        },

        // ==========================================================================================
        // delete addons_service
        // ==========================================================================================

        delete: function(panel_body, method_id, delete_url) {

            // delete method
            $.ajax({
                url: delete_url,
                type: 'get',
                dataType: 'json',
                success: function(data) {
                    if(data.success){
                        panel_body.remove();
                        showAlert('Success!', 'Deleted a method now.', 'success');
                    }
                },
                error : function(data){
                    showAlert('Error!', 'Can\'t delete due to occur technical error.', 'error');
                }
            });
        }
    };

    $(function() {
        ServiceUnit.initialize();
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
