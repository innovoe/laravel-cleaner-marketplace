CKEDITOR.plugins.add( 'minimizeEditor', {
    icons: 'minimizeEditor',
    init: function( editor ) {
        editor.addCommand( 'minimizeEditor', {
		    exec: function( editor ) {
                var innerDiv = $('#cke_'+editor.name).find('.cke_contents');
                $(innerDiv).toggle();
		    }
		});
		editor.ui.addButton( 'minimizeEditor', {
            label: 'minimaliseren',
            command: 'minimizeEditor',
        });
    }
});
