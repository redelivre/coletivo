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
	// The values between quotes are matched whole: they can have ">" and "href=".
	$result = preg_replace_callback( '#(<a\s(?:[^>"\']|"[^"]*"|\'[^\']*\')*+>)(.*?)</a>#is', 'coletivo_protected_email_button', $html );
	return is_string( $result ) ? $result : $html;
}
add_filter( 'render_block', 'coletivo_protect_email_links', 20 );
add_filter( 'the_content', 'coletivo_protect_email_links', 20 );
add_filter( 'widget_text', 'coletivo_protect_email_links', 20 );

/**
 * Get the button of an address.
 *
 * @param array $link Match with the whole link, its opening tag and its content.
 * @return string The same link when it is not to an e-mail.
 */
function coletivo_protected_email_button( $link ) {
	$tag = new WP_HTML_Tag_Processor( $link[1] );
	if ( ! $tag->next_tag( 'a' ) ) {
		return $link[0];
	}
	$href = trim( (string) $tag->get_attribute( 'href' ) );
	if ( 0 !== stripos( $href, 'mailto:' ) ) {
		return $link[0];
	}
	$label = false === strpos( html_entity_decode( $link[2], ENT_QUOTES, 'UTF-8' ), '@' ) ? $link[2] : esc_html__( 'Show e-mail', 'coletivo' );
	// There are no scripts in the feeds.
	if ( is_feed() ) {
		return $label;
	}
	wp_enqueue_script( 'coletivo-protect-email', get_template_directory_uri() . '/assets/js/protect-email.js', array(), wp_get_theme( get_template() )->get( 'Version' ), array(
		'in_footer' => true,
		'strategy'  => 'defer',
	) );
	// The attributes are read and written one by one, never copied as text, so
	// the quotes of a value can not open another attribute.
	$attributes = '';
	foreach ( (array) $tag->get_attribute_names_with_prefix( '' ) as $name ) {
		if ( in_array( $name, array( 'href', 'target', 'rel', 'type', 'download', 'data-email' ), true ) ) {
			continue;
		}
		$value       = $tag->get_attribute( $name );
		$attributes .= ' ' . $name . ( true === $value ? '' : '="' . esc_attr( $value ) . '"' );
	}
	if ( null === $tag->get_attribute( 'class' ) ) {
		$attributes .= ' class="email-link"';
	}
	$address = strrev( base64_encode( substr( $href, strlen( 'mailto:' ) ) ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions -- Only hides the address.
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
