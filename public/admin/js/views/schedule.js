/**
 * Created by kbin on 9/1/2018.
 */
(function($) {

    'use strict';

    var Schedule = {

        options: {

            table: '.tab-content',              // main panels
            dialog: {                           // confirm dialog for delete a service
                wrapper: '#dialog',
                cancelButton: '#dialogCancel',
                confirmButton: '#dialogConfirm'
            }
        },

        initialize: function () {
            this
                .setVars()
                .events();
        },

        setVars: function () {
            this.$table = $(this.options.table);

            // dialog
            this.dialog = {};
            this.dialog.$wrapper = $(this.options.dialog.wrapper);
            this.dialog.$cancel = $(this.options.dialog.cancelButton);
            this.dialog.$confirm = $(this.options.dialog.confirmButton);

            return this;
        },

        events: function () {
            var _self = this;
            this.$table

                // update Availability
                .on('click', 'button.update-availability', function (e) {
                    e.preventDefault();
                    var update_url = $(this).data('url');
                    _self.updateAvailability(update_url);
                })

                // save off-days
                .on('click', 'button.save-offDays', function (e) {
                    e.preventDefault();
                    var save_url = $(this).data('url');
                    _self.saveOffDates(save_url);
                });


            this.dialog.$cancel.on('click', function (e) {
                e.preventDefault();
                $.magnificPopup.close();
            });

            return this;
        },

        // ==========================================================================================
        // update Availability
        // ==========================================================================================

        updateAvailability: function (update_url) {

            // get days
            var arrDays = [];
            var rows = $.find('.day-row');
            for (var dayIndex = 0; dayIndex < rows.length; dayIndex++) {

                var dayRow = rows[dayIndex];
                var inputStatus = $('input#status', dayRow);
                var start_time = $('#start', dayRow).val();
                var end_time = $('#end', dayRow).val();

                // status
                var status = 'Y';
                if (inputStatus.prop("checked"))
                    status = 'N';

                // push to array
                arrDays[dayIndex] = {status: status, start: start_time, end: end_time};
            }

            // update
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: update_url,
                type: 'post',
                dataType: 'json',
                data: {week: arrDays},
                success: function (data) {
                    if (data.success) {
                        showAlert('Success', 'Week Time Schedule was updated now.', 'success');
                    }
                },
                error: function (data) {
                    showAlert('Error!', 'Can\'t update due to occur technical error.', 'error');
                }
            });
        },

        // ==========================================================================================
        // save off dates
        // ==========================================================================================

        saveOffDates: function (save_url) {

            // get year
            var today = new Date();
            var thisYear = today.getUTCFullYear().toString();

            // get off dates
            var offDates = [];
            var months = $('.form-group');
            for(var monIndex = 1; monIndex <= months.length; monIndex++){
                var month = months[monIndex-1];
                var td_dates = $(month).find('td.active');

                for(var dayIndex = 1; dayIndex <= td_dates.length; dayIndex++){
                    var td_date = $(td_dates[dayIndex-1]).html();
                    var offDate =  thisYear + '-' + monIndex + '-' + td_date;
                    offDates.push(offDate);
                }
            }

            // save
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: save_url,
                type: 'post',
                dataType: 'json',
                data: {
                    offDates: offDates
                },
                success: function (data) {
                    if (data.success) {
                        showAlert('Success', 'Off Dates were saved now.', 'success');
                    }
                },
                error: function (data) {
                    showAlert('Error!', 'Can\'t save due to occur technical error.', 'error');
                }
            });

        }
    }

    $(function() {
        Schedule.initialize();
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