/**
 * Button that changes between the light and the dark mode.
 */
( function () {
	var root = document.documentElement;
	var button = document.querySelector( '.scheme-toggle' );
	if ( ! button ) {
		return;
	}

	function update() {
		button.setAttribute( 'aria-pressed', root.classList.contains( 'is-dark' ) ? 'true' : 'false' );
	}

	button.addEventListener( 'click', function () {
		var scheme = root.classList.toggle( 'is-dark' ) ? 'dark' : 'light';
		root.dataset.scheme = scheme;
		try {
			localStorage.setItem( 'coletivo-scheme', scheme );
		} catch ( e ) {}
	} );

	// The scheme of the device can also change.
	new MutationObserver( update ).observe( root, { attributes: true, attributeFilter: [ 'class' ] } );
	update();
} )();
