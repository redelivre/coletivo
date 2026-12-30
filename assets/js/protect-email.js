/**
 * Show the e-mail address after a click.
 */
document.addEventListener( 'click', function ( event ) {
	var button = event.target.closest( 'button[data-email]' );
	if ( ! button ) {
		return;
	}
	var address = atob( button.dataset.email.split( '' ).reverse().join( '' ) );
	var link    = document.createElement( 'a' );
	link.className   = button.className;
	link.style.cssText = button.style.cssText;
	link.href        = 'mailto:' + address;
	link.textContent = address.split( '?' )[ 0 ];
	button.replaceWith( link );
	link.focus();
} );
