/**
 * Created by kbin on 9/1/2018.
 */
(function($) {


    $(function() {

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

    $(document).on('keyup keydown change', '.spinner-input', function(e) {
        var $myInput = $(this);
        if ($myInput.val() < 0) {
            $myInput.val(0);
        }
        if ($myInput.val() > 100) {
            $myInput.val(100);
        }
    });

}).apply(this, [jQuery]);

