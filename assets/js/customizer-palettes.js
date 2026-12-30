/**
 * Fill in the colors of the theme with the chosen palette.
 */
( function ( api ) {
	api.control( 'coletivo_palettes', function ( control ) {
		control.deferred.embedded.done( function () {
			var buttons = control.container.find( '.coletivo-palette' );

			function normalize( color ) {
				return String( color || '' ).replace( '#', '' ).toLowerCase();
			}

			api( 'coletivo_primary_color', 'coletivo_secondary_color', function ( primary, secondary ) {
				function mark() {
					buttons.each( function () {
						var active = normalize( this.dataset.primary ) === normalize( primary.get() ) && normalize( this.dataset.secondary ) === normalize( secondary.get() );
						this.setAttribute( 'aria-pressed', active ? 'true' : 'false' );
					} );
				}
				buttons.on( 'click', function () {
					primary.set( this.dataset.primary );
					secondary.set( this.dataset.secondary );
				} );
				primary.bind( mark );
				secondary.bind( mark );
				mark();
			} );
		} );
	} );
} )( wp.customize );
