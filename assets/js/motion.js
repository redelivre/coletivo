/**
 * Photos and words that change by themselves in the blocks, with a button to
 * stop them.
 */
( function () {
	var settings = window.coletivoMotion || {};
	var reduced = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var icons = {
		pause: '<svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false"><path d="M3 2h4v12H3zM9 2h4v12H9z"/></svg>',
		play: '<svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false"><path d="M4 2l10 6-10 6z"/></svg>'
	};

	function slides( gallery ) {
		var items = gallery.querySelectorAll( '.wp-block-image' ), current = 0;
		if ( items.length < 2 ) {
			return null;
		}
		items[0].classList.add( 'is-current' );
		gallery.classList.add( 'is-playing' );
		return function () {
			items[ current ].classList.remove( 'is-current' );
			current = ( current + 1 ) % items.length;
			items[ current ].classList.add( 'is-current' );
		};
	}

	function words( element ) {
		var list = element.dataset.words.split( '|' ), current = 0;
		return list.length < 2 ? null : function () {
			current = ( current + 1 ) % list.length;
			element.textContent = list[ current ];
		};
	}

	var sections = new Map();
	document.querySelectorAll( '.is-style-coletivo-slides, .rotating-words' ).forEach( function ( element ) {
		var section = element.closest( '.alignfull' ) || element.parentElement;
		var step = element.classList.contains( 'rotating-words' ) ? words( element ) : slides( element );
		if ( step ) {
			sections.set( section, ( sections.get( section ) || [] ).concat( step ) );
		}
	} );

	sections.forEach( function ( steps, section ) {
		var button = document.createElement( 'button' ), timer;
		function set( play ) {
			var label = play ? settings.pause : settings.play;
			window.clearInterval( timer );
			timer = play ? window.setInterval( function () {
				steps.forEach( function ( step ) {
					step();
				} );
			}, settings.speed || 5000 ) : 0;
			button.innerHTML = play ? icons.pause : icons.play;
			button.setAttribute( 'aria-label', label );
			button.title = label;
		}
		button.type = 'button';
		button.className = 'motion-toggle';
		button.addEventListener( 'click', function () {
			set( ! timer );
		} );
		if ( 'static' === window.getComputedStyle( section ).position ) {
			section.style.position = 'relative';
		}
		section.appendChild( button );
		set( ! reduced );
	} );
} )();
