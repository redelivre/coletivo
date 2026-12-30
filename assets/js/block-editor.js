/**
 * Choose the Blocks template when a new page starts from the patterns of the
 * theme. It happens only once, so the choice of the user is respected.
 */
( function ( data, settings ) {
	// What to know about a draft made with the sections of the Customizer.
	settings.notices.forEach( function ( notice ) {
		data.dispatch( 'core/notices' ).createInfoNotice( notice );
	} );

	var unsubscribe = data.subscribe( function () {
		var editor = data.select( 'core/editor' );
		var status = editor.getEditedPostAttribute( 'status' );
		if ( ! status ) {
			return;
		}
		if ( ! editor.isEditedPostNew() || editor.getEditedPostAttribute( 'template' ) ) {
			unsubscribe();
			return;
		}
		var sections = data.select( 'core/block-editor' ).getBlocks().filter( function ( block ) {
			var metadata = block.attributes.metadata || {};
			return 'full' === block.attributes.align && 0 === ( metadata.patternName || '' ).indexOf( 'coletivo/' );
		} );
		if ( ! sections.length ) {
			return;
		}
		unsubscribe();
		data.dispatch( 'core/editor' ).editPost( { template: settings.template } );
		data.dispatch( 'core/notices' ).createInfoNotice( settings.notice, { type: 'snackbar' } );
	} );
} )( window.wp.data, window.coletivoBlockEditor );
