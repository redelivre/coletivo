<?php
/**
 * Accessibility, based on ABNT NBR 17225 and WCAG 2.2 AA.
 *
 * The structure, the keyboard and the reduced motion work in every site. The
 * changes that can be seen depend on the option "Accessible colors and links".
 *
 * @package coletivo
 * @since 2.6
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Check if the accessible colors and links are used.
 *
 * @return bool
 */
function coletivo_has_accessible_colors() {
	return 1 == get_theme_mod( 'coletivo_accessible_colors' );
}

/**
 * Load the scripts and the styles.
 */
function coletivo_accessibility_scripts() {
	$version = wp_get_theme( get_template() )->get( 'Version' );
	wp_enqueue_script( 'coletivo-accessibility', get_template_directory_uri() . '/assets/js/accessibility.js', array( 'jquery' ), $version, array(
		'in_footer' => true,
		'strategy'  => 'defer',
	) );
	wp_localize_script( 'coletivo-accessibility', 'coletivo_accessibility', array(
		'new_tab'  => __( 'opens in a new tab', 'coletivo' ),
		'pause'    => __( 'Pause the animations', 'coletivo' ),
		'play'     => __( 'Play the animations', 'coletivo' ),
		'previous' => __( 'Previous', 'coletivo' ),
		'next'     => __( 'Next', 'coletivo' ),
	) );

	if ( coletivo_has_accessible_colors() ) {
		wp_enqueue_style( 'coletivo-accessibility', get_template_directory_uri() . '/assets/css/accessibility.css', array( 'coletivo-style' ), $version );
	}
}
add_action( 'wp_enqueue_scripts', 'coletivo_accessibility_scripts', 30 );

/**
 * Darken the primary color until it can be read, without changing the option.
 *
 * @param string $color
 * @return string
 */
function coletivo_accessible_primary_color( $color ) {
	if ( is_admin() || ! coletivo_has_accessible_colors() ) {
		return $color;
	}
	$hex = sanitize_hex_color_no_hash( ltrim( (string) $color, '#' ) );
	if ( ! $hex ) {
		$hex = coletivo_is_modern_style() ? '0b7285' : '03c4eb';
	}
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	// A little more than needed on white, to be readable on light gray too.
	return ltrim( coletivo_get_readable_color( '#' . $hex, 5 ), '#' );
}
add_filter( 'theme_mod_coletivo_primary_color', 'coletivo_accessible_primary_color' );

/**
 * Add a class to the body when the accessible colors are used.
 *
 * @param array $classes
 * @return array
 */
function coletivo_accessibility_body_class( $classes ) {
	if ( coletivo_has_accessible_colors() ) {
		$classes[] = 'accessible-colors';
	}
	return $classes;
}
add_filter( 'body_class', 'coletivo_accessibility_body_class' );

/**
 * Check if the title of the site is already the main heading of the page.
 *
 * @return bool
 */
function coletivo_site_title_is_heading() {
	return ! coletivo_is_block_mode() && is_front_page() && ! is_home() && ! get_theme_mod( 'coletivo_hide_sitetitle', 0 );
}

/**
 * Get the attribute that makes a heading the main one of the page, without
 * changing its tag, so that the styles of the site keep working.
 *
 * @param string $content Content that may already have a main heading.
 * @return string
 */
function coletivo_main_heading_level( $content = '' ) {
	return coletivo_site_title_is_heading() || false !== stripos( $content, '<h1' ) ? '' : ' aria-level="1"';
}

/**
 * Get the alternative text of the image shown above the content.
 *
 * @return string
 */
function coletivo_get_header_image_alt() {
	return (string) get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true );
}

/**
 * Name the links of the images that have no alternative text.
 *
 * @param string $link
 * @param int    $id
 * @return string
 */
function coletivo_name_attachment_link( $link, $id ) {
	if ( false === strpos( $link, 'aria-label' ) && preg_match( '/<img[^>]+alt=(""|\'\')/', $link ) ) {
		$link = preg_replace( '/<a /', '<a aria-label="' . esc_attr( wp_strip_all_tags( get_the_title( $id ) ) ) . '" ', $link, 1 );
	}
	return $link;
}
add_filter( 'wp_get_attachment_link', 'coletivo_name_attachment_link', 10, 2 );

/**
 * Turn the accessible colors on in the sites that never used the theme.
 */
function coletivo_accessibility_new_site() {
	foreach ( array_keys( (array) get_theme_mods() ) as $name ) {
		if ( 0 === strpos( (string) $name, 'coletivo_' ) ) {
			return;
		}
	}
	if ( ! get_option( 'coletivo_initial_config' ) ) {
		set_theme_mod( 'coletivo_accessible_colors', 1 );
	}
}
// Before coletivo_initial_config(), that marks the site as configured.
add_action( 'after_switch_theme', 'coletivo_accessibility_new_site', 5 );

/**
 * Add the option to the Customizer.
 *
 * @param WP_Customize_Manager $wp_customize
 */
function coletivo_customize_register_accessibility( $wp_customize ) {
	coletivo_customize_add_field( $wp_customize, 'coletivo_accessible_colors', 'coletivo_global_settings', array(
		'type'        => 'checkbox',
		'label'       => esc_html__( 'Accessible colors and links', 'coletivo' ),
		'description' => esc_html__( 'Follows ABNT NBR 17225 and WCAG 2.2 AA: darkens the colors that are hard to read, underlines the links in the texts and limits the length of the lines.', 'coletivo' ),
		'priority'    => 4,
	), '', 'coletivo_sanitize_checkbox' );
}
add_action( 'customize_register', 'coletivo_customize_register_accessibility', 20 );
