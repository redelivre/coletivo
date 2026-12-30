<?php
/**
 * List, order and output of the front page sections.
 *
 * @package coletivo
 * @since 1.9.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the default order of the sections.
 *
 * @return array
 */
function coletivo_get_default_sections_order() {
	$sections = array( 'hero', 'features', 'yourslider', 'featuredpage', 'content', 'services', 'counter', 'portfolio', 'videolightbox', 'gallery', 'team', 'partners', 'widgets', 'news', 'contact', 'social' );
	if ( class_exists( 'WooCommerce' ) ) {
		array_splice( $sections, array_search( 'portfolio', $sections, true ) + 1, 0, array( 'store' ) );
	}
	$sections = apply_filters( 'coletivo_sections_order_default_value', implode( ',', $sections ) );
	return coletivo_parse_sections_order( $sections );
}

/**
 * Get the order of the sections chosen in the Customizer.
 *
 * Sections created after the order was saved are placed after the section that
 * comes before them in the default order.
 *
 * @param int|null $page Page with its own sections, 0 for the shared sections or
 *                       null for the page being displayed.
 * @return array
 */
function coletivo_get_sections_order( $page = null ) {
	$page  = null === $page ? coletivo_get_sections_page() : $page;
	$order = $page ? get_theme_mod( 'coletivo_sections_order__p' . $page, '' ) : '';
	$order = $order ? $order : get_theme_mod( 'coletivo_sections_order', '' );
	return coletivo_complete_sections_order( coletivo_parse_sections_order( $order ) );
}

/**
 * Add the sections that are missing in an order.
 *
 * @since 2.0
 *
 * @param array $order
 * @return array
 */
function coletivo_complete_sections_order( $order ) {
	$default = coletivo_get_default_sections_order();
	if ( ! $order ) {
		return $default;
	}
	$previous = null;
	foreach ( $default as $section ) {
		if ( ! in_array( $section, $order, true ) ) {
			$position = null === $previous ? 0 : array_search( $previous, $order, true ) + 1;
			array_splice( $order, $position, 0, array( $section ) );
		}
		$previous = $section;
	}
	return $order;
}

/**
 * Convert the saved order into a list of section names.
 *
 * @param string $order Names separated by commas.
 * @return array
 */
function coletivo_parse_sections_order( $order ) {
	$order = is_string( $order ) ? explode( ',', $order ) : array();
	return array_values( array_unique( array_filter( array_map( 'sanitize_key', $order ) ) ) );
}

/**
 * Sanitize the order of the sections.
 *
 * @param string $order
 * @return string
 */
function coletivo_sanitize_sections_order( $order ) {
	return implode( ',', coletivo_parse_sections_order( $order ) );
}

/**
 * Get the Customizer panel of a section.
 *
 * @since 1.9.7
 *
 * @param string $section
 * @return string
 */
function coletivo_get_section_panel_id( $section ) {
	$renamed = array(
		'hero'   => 'coletivo_hero_panel',
		'social' => 'coletivo_social_panel',
	);
	return isset( $renamed[ $section ] ) ? $renamed[ $section ] : 'coletivo_' . $section;
}

/**
 * Get the setting with the name of a section in the Customizer.
 *
 * @since 1.9.7
 *
 * @param string $section
 * @return string
 */
function coletivo_get_section_title_setting( $section ) {
	$renamed = array(
		'videolightbox' => 'coletivo_videolightbox_section_title',
		'social'        => 'coletivo_social_footer_title',
	);
	return isset( $renamed[ $section ] ) ? $renamed[ $section ] : 'coletivo_' . $section . '_title';
}

/**
 * Print the sections of the front page.
 */
function coletivo_render_sections() {
	$page     = coletivo_get_sections_page();
	$sections = apply_filters( 'coletivo_frontpage_sections_order', coletivo_get_sections_order( $page ) );
	foreach ( $sections as $section ) {
		/**
		 * Hook before section
		 */
		do_action( 'coletivo_before_section_' . $section );
		do_action( 'coletivo_before_section_part', $section );

		if ( is_customize_preview() ) {
			// Hidden sections also need a place to be shown without reloading.
			echo '<div data-coletivo-section="' . esc_attr( coletivo_get_section_key( $section, $page ) ) . '">';
			coletivo_render_section( $section, $page );
			echo '</div>';
		} else {
			coletivo_render_section( $section, $page );
		}

		/**
		 * Hook after section
		 */
		do_action( 'coletivo_after_section_part', $section );
		do_action( 'coletivo_after_section_' . $section );
	}
}
