/**
 * Created by kbin on 9/1/2018.
 */
(function($) {

    'use strict';

    var Staffs = {

        options: {

            table: '#staff_datatable',          // main panels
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
                    null,
                    null,
                    null,
                    null,
                    null,
                    null,
                    { "bSortable": false }
                ]
            });

            window.dt = this.datatable;

            return this;
        },

        events: function() {
            var _self = this;
            this.$table

                // remove cleaner
                .on( 'click', 'a.remove-row', function( e ) {
                    e.preventDefault();
                    var delete_url = $(this).data('url');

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
                                    _self.delete(delete_url);
                                });
                            },
                            close: function() {
                                _self.dialog.$confirm.off( 'click' );
                            }
                        }
                    });
                })

            this.dialog.$cancel.on( 'click', function( e ) {
                e.preventDefault();
                $.magnificPopup.close();
            });

            return this;
        },

        // ==========================================================================================
        // delete staff
        // ==========================================================================================

        delete: function(delete_url) {

            // delete staff
            $.ajax({
                url: delete_url,
                type: 'get',
                dataType: 'json',
                success: function(data) {
                    if(data.success){
                        location.reload();
                    }
                },
                error : function(data){
                    showAlert('Error!', 'Can\'t delete due to occur technical error.', 'error');
                }
            });
        }
    };

    $(function() {
        Staffs.initialize();
    });

    // ==========================================================================================
    // filter cleaners
    // ==========================================================================================

    $('#filterCleaner').change(function(){

        var oTable = $('#staff_datatable').dataTable();
        var fnVal = $(this).val();
        if(fnVal == 'All'){
            oTable.fnFilter( '', 5 );
        } else if(fnVal == 'Active') {
            oTable.fnFilter( 'Enable', 5 );
        } else {
            oTable.fnFilter( 'Disable', 5 );
        }
    });

    // ==========================================================================================
    // wizard
    // ==========================================================================================

    var $w1finish = $('#w1').find('ul.pager li.finish'),
        $w1validator = $("#w1 form").validate({
            highlight: function(element) {
                $(element).closest('.form-group').removeClass('has-success').addClass('has-error');
            },
            success: function(element) {
                $(element).closest('.form-group').removeClass('has-error');
                $(element).remove();
            },
            errorPlacement: function( error, element ) {
                element.parent().append( error );
            }
        });

    $w1finish.on('click', function( ev ) {

        ev.preventDefault();

        // step 1
        $('.tab-content').find('.tab-pane').removeClass('active');
        $('.nav-justify').find('li').removeClass('active');
        $('#w1-gerenal').addClass('active');
        $('#tab1').addClass('active');

        var validated = $('#w1 form').valid();
        if (! validated ) {
            $w1validator.focusInvalid();

        } else {

            // step 2
            $('.tab-content').find('.tab-pane').removeClass('active');
            $('.nav-justify').find('li').removeClass('active');
            $('#w1-availability').addClass('active');
            $('#tab2').addClass('active');

            // check working_days
            var checked_days = $('.day-container').find('input:checked');
            if(checked_days.length == 0){
                showAlert('Warning', 'At least one working day must be selected.', 'warning');
                return false;
            }

            var validated = $('#w1 form').valid();
            if (! validated ) {
                $w1validator.focusInvalid();
            } else {

                // step 3
                $('.tab-content').find('.tab-pane').removeClass('active');
                $('.nav-justify').find('li').removeClass('active');
                $('#w1-bank').addClass('active');
                $('#tab3').addClass('active');

                var validated = $('#w1 form').valid();
                if (! validated ) {
                    $w1validator.focusInvalid();
                } else {

                    // step 4
                    $('.tab-content').find('.tab-pane').removeClass('active');
                    $('.nav-justify').find('li').removeClass('active');
                    $('#w1-document').addClass('active');
                    $('#tab4').addClass('active');

                    var validated = $('#w1 form').valid();
                    if (! validated ) {
                        $w1validator.focusInvalid();

                    } else {

                        // step 4
                        $('.tab-content').find('.tab-pane').removeClass('active');
                        $('.nav-justify').find('li').removeClass('active');
                        $('#w1-commission').addClass('active');
                        $('#tab5').addClass('active');

                        var validated = $('#w1 form').valid();
                        if (! validated ) {
                            $w1validator.focusInvalid();

                        } else {
                        	// step 5
                            $('.tab-content').find('.tab-pane').removeClass('active');
                            $('.nav-justify').find('li').removeClass('active');
                            $('#w1-area').addClass('active');
                            $('#tab6').addClass('active');
                                        // check working_days
                                        
                            var checked_area = $('.oarea:checkbox:checked');
                            if(checked_area.length == 0){
                                showAlert('Warning', 'At least one operating area must be selected.', 'warning');
                                return false;
                            }

                            var validated = $('#w1 form').valid();
                            if (! validated ) {
                                $w1validator.focusInvalid();
                            } else {
                                getQuestions();

                                // submit
                                $('#w1 form').submit();
                            }
                        }
                    }
                }
            }
        }

    });

    // get questions
    function getQuestions()
    {
        var strQuestion = '';
        var form_groups = $('.questions').find('.form-group');
        form_groups.each(function(i, form_group){
            var btnTrash = $(form_group).find('.btn-trash');
            if(!btnTrash.hasClass('hidden')){
                var question = $(form_group).find('#question');
                if(question.val() != ''){
                    strQuestion += question.val() + '|';

                    var answer = $(form_group).find('#yes');
                    if(answer.prop('checked'))
                        strQuestion += '1'  + '|';
                    else
                        strQuestion += '0'  + '|';
                }
            }
        });

        $('#inp_question').val(strQuestion.slice(0, strQuestion.length-1));
    }

    $('#w1').bootstrapWizard({
        tabClass: 'wizard-steps',
        nextSelector: 'ul.pager li.next',
        previousSelector: 'ul.pager li.previous',
        firstSelector: null,
        lastSelector: null,
        onNext: function( tab, navigation, index, newindex ) {

            /*var validated = $('#w1 form').valid();
            if( !validated ) {
                $w1validator.focusInvalid();
                return false;
            }*/
        },
        onTabClick: function( tab, navigation, index, newindex ) {
            if ( newindex == index + 1 ) {
                return this.onNext( tab, navigation, index+1, newindex+1);
            } else if ( newindex > index + 1 ) {
                return false;
            } else {
                return true;
            }
        },
        onTabChange: function( tab, navigation, index, newindex ) {
            /*var totalTabs = navigation.find('li').length - 1;
            $w1finish[ newindex != totalTabs ? 'addClass' : 'removeClass' ]( 'hidden' );
            $('#w1').find(this.nextSelector)[ newindex == totalTabs ? 'addClass' : 'removeClass' ]( 'hidden' );*/
        }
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