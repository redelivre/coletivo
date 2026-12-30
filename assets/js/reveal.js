/**
 * Light animations when scrolling, without jQuery.
 *
 * Only what is below the first screen is hidden, so the page never waits for
 * this file to show its content.
 */
( function () {
	var animation = window.coletivoReveal;
	var selector = [
		'.onepage-section .section-title-area',
		'.feature-item',
		'.section-services .row > div',
		'.team-member',
		'.posts-columns > .post-card',
		'.blog-entry',
		'.counter-item',
		'.contact-form',
		'.address-box',
		'.blocks-page .entry-content h2',
		'.blocks-page .wp-block-column',
		'.blocks-page .wp-block-media-text',
		'.blocks-page .wp-block-gallery',
		'.blocks-page .is-layout-grid > .wp-block-group',
		'.blocks-page .wp-block-post',
		'.page-content .wp-block-post'
	].join( ',' );

	if ( ! animation || ! ( 'IntersectionObserver' in window ) || window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	function clean( item ) {
		item.classList.remove( 'coletivo-reveal', 'coletivo-reveal-' + animation, 'is-visible' );
		item.style.removeProperty( '--reveal-delay' );
	}

	var observer = new IntersectionObserver( function ( entries ) {
		var delays = new Map();
		entries.forEach( function ( entry ) {
			if ( ! entry.isIntersecting ) {
				return;
			}
			var item = entry.target;
			var delay = delays.get( item.parentNode ) || 0;
			delays.set( item.parentNode, delay + 80 );
			observer.unobserve( item );
			item.style.setProperty( '--reveal-delay', Math.min( delay, 400 ) + 'ms' );
			item.classList.add( 'is-visible' );
			// Without the classes, the item does not keep a transform.
			setTimeout( clean, Math.min( delay, 400 ) + 700, item );
		} );
	}, { rootMargin: '0px 0px -8% 0px' } );

	document.querySelectorAll( selector ).forEach( function ( item ) {
		// An item inside another one follows it.
		if ( item.parentNode.closest( '.coletivo-reveal' ) || item.getBoundingClientRect().top < window.innerHeight ) {
			return;
		}
		item.classList.add( 'coletivo-reveal', 'coletivo-reveal-' + animation );
		observer.observe( item );
	} );

	// A link to a section or the search of the browser can jump over the items.
	window.addEventListener( 'beforeprint', function () {
		document.querySelectorAll( '.coletivo-reveal' ).forEach( clean );
	} );
} )();
