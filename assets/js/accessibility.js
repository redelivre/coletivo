/**
 * Accessibility of the elements created by the content or by the scripts.
 */
( function ( $ ) {
	var texts = window.coletivo_accessibility || {};
	var reduced = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	// Say that the link opens in a new tab.
	document.querySelectorAll( '#page a[target="_blank"], .wp-site-blocks a[target="_blank"]' ).forEach( function ( link ) {
		var name = link.getAttribute( 'aria-label' ), hint;
		if ( ! texts.new_tab || /nov[ao]|nueva|new (tab|window)/i.test( name || link.textContent ) ) {
			return;
		}
		if ( name ) {
			link.setAttribute( 'aria-label', name + ' (' + texts.new_tab + ')' );
			return;
		}
		hint = document.createElement( 'span' );
		hint.className = 'screen-reader-text';
		hint.textContent = ' (' + texts.new_tab + ')';
		( link.querySelector( '.wp-element-button' ) || link ).appendChild( hint );
	} );

	// Close the menus with Esc.
	document.addEventListener( 'keydown', function ( event ) {
		var toggle = document.getElementById( 'nav-toggle' ), item;
		if ( 'Escape' !== event.key ) {
			return;
		}
		if ( toggle && 'true' === toggle.getAttribute( 'aria-expanded' ) ) {
			toggle.click();
			toggle.focus();
			return;
		}
		document.querySelectorAll( '.coletivo-menu > li' ).forEach( function ( li ) {
			if ( li.querySelector( 'ul' ) && li.matches( ':hover, :focus-within' ) ) {
				item = li;
			}
		} );
		if ( item ) {
			item.classList.add( 'submenu-closed' );
			if ( item.contains( document.activeElement ) ) {
				item.querySelector( 'a' ).focus();
			}
			[ 'mouseleave', 'focusout' ].forEach( function ( type ) {
				item.addEventListener( type, function open( e ) {
					if ( ! e.relatedTarget || ! item.contains( e.relatedTarget ) ) {
						item.classList.remove( 'submenu-closed' );
						item.removeEventListener( type, open );
					}
				} );
			} );
		}
	} );

	// Button to stop what moves by itself in the Hero and in the sliders.
	function motion( section ) {
		var players = [], button, playing = true;
		var slideshow = $( section ).data( 'backstretch' );
		if ( slideshow && slideshow.images.length > 1 ) {
			players.push( [ function () { slideshow.pause(); }, function () { slideshow.resume(); } ] );
		}
		$( section ).find( '.js-rotating' ).each( function () {
			var text = $( this ).data( 'plugin_Morphext' );
			if ( text && text.phrases.length > 1 ) {
				players.push( [ function () { text.stop(); }, function () { text.start(); } ] );
			}
		} );
		var slider = $( section ).data( 'owlCarousel' );
		if ( slider && slider.options.autoPlay ) {
			// The slider starts again after the mouse leaves, unless the option is off.
			players.push( [ function () { slider.options.autoPlay = false; slider.stop(); }, function () { slider.options.autoPlay = 4000; slider.play(); } ] );
		}
		if ( ! players.length ) {
			return;
		}
		function set( play ) {
			playing = play;
			players.forEach( function ( player ) {
				player[ play ? 1 : 0 ]();
			} );
			button.setAttribute( 'aria-label', play ? texts.pause : texts.play );
			button.title = play ? texts.pause : texts.play;
			button.firstChild.className = 'fa ' + ( play ? 'fa-pause' : 'fa-play' );
		}
		button = document.createElement( 'button' );
		button.type = 'button';
		button.className = 'motion-toggle';
		button.innerHTML = '<i aria-hidden="true"></i>';
		button.addEventListener( 'click', function () {
			set( ! playing );
		} );
		section.appendChild( button );
		button.firstChild.className = 'fa fa-pause';
		button.setAttribute( 'aria-label', texts.pause );
		button.title = texts.pause;
		if ( reduced ) {
			set( false );
		}
	}
	// After the ready functions of the theme, that create the sliders. The block
	// templates do not have them, nor jQuery.
	if ( $ ) {
		$( function () {
			window.setTimeout( start );
		} );
	}
	function start() {
		document.querySelectorAll( '.hero-slideshow-wrapper, .gallery-slider, .gallery-carousel' ).forEach( motion );
		// The arrows of the sliders are not buttons.
		$( '.owl-prev, .owl-next' ).each( function () {
			$( this ).attr( { role: 'button', tabindex: 0, 'aria-label': $( this ).hasClass( 'owl-prev' ) ? texts.previous : texts.next } );
		} ).on( 'keydown', function ( event ) {
			if ( 'Enter' === event.key || ' ' === event.key ) {
				event.preventDefault();
				$( this ).trigger( 'mouseup' );
			}
		} );
	}
}( window.jQuery ) );
