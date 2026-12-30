<?php
/**
 * E-mail addresses hidden from the robots that collect them: the address is
 * only written in the page after a click.
 *
 * @package coletivo
 * @since 3.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Check if the addresses are protected.
 *
 * @return bool
 */
function coletivo_is_email_protected() {
	return 1 == get_theme_mod( 'coletivo_protect_email' );
}

/**
 * Change the links to e-mails to buttons that show the address.
 *
 * @param string $html
 * @return string
 */
function coletivo_protect_email_links( $html ) {
	if ( ! is_string( $html ) || false === stripos( $html, 'mailto:' ) || ! coletivo_is_email_protected() || is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST && current_user_can( 'edit_posts' ) ) ) {
		return $html;
	}
	return (string) preg_replace_callback( '#<a\b([^>]*?)\shref=(["\'])\s*mailto:(.*?)\2([^>]*)>(.*?)</a>#is', 'coletivo_protected_email_button', $html );
}
add_filter( 'render_block', 'coletivo_protect_email_links', 20 );
add_filter( 'the_content', 'coletivo_protect_email_links', 20 );
add_filter( 'widget_text', 'coletivo_protect_email_links', 20 );

/**
 * Get the button of an address.
 *
 * @param array $link Match with the attributes, the address and the text of the link.
 * @return string
 */
function coletivo_protected_email_button( $link ) {
	$label = false === strpos( html_entity_decode( $link[5], ENT_QUOTES, 'UTF-8' ), '@' ) ? $link[5] : esc_html__( 'Show e-mail', 'coletivo' );
	// There are no scripts in the feeds.
	if ( is_feed() ) {
		return $label;
	}
	wp_enqueue_script( 'coletivo-protect-email', get_template_directory_uri() . '/assets/js/protect-email.js', array(), wp_get_theme( get_template() )->get( 'Version' ), array(
		'in_footer' => true,
		'strategy'  => 'defer',
	) );
	$attributes = preg_replace( '/\s(?:target|rel|type)=(["\']).*?\1/i', '', $link[1] . $link[4] );
	if ( ! preg_match( '/\sclass=/i', $attributes ) ) {
		$attributes .= ' class="email-link"';
	}
	$address = strrev( base64_encode( html_entity_decode( $link[3], ENT_QUOTES, 'UTF-8' ) ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions -- Only hides the address.
	return '<button type="button"' . $attributes . ' data-email="' . esc_attr( $address ) . '">' . $label . '</button>';
}

/**
 * Add the option to the Customizer.
 *
 * @param WP_Customize_Manager $wp_customize
 */
function coletivo_customize_register_protect_email( $wp_customize ) {
	coletivo_customize_add_field( $wp_customize, 'coletivo_protect_email', 'coletivo_global_settings', array(
		'type'        => 'checkbox',
		'label'       => esc_html__( 'Hide the e-mails from robots', 'coletivo' ),
		'description' => esc_html__( 'The links to e-mails become buttons that show the address after a click. It reduces spam without the need of a form.', 'coletivo' ),
		'priority'    => 5,
	), '', 'coletivo_sanitize_checkbox' );
}
add_action( 'customize_register', 'coletivo_customize_register_protect_email', 20 );
