<?php
/**
 * Background and text color of each section.
 *
 * @package coletivo
 * @since 1.9.6
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the style options that a section supports.
 *
 * Hero, Featured Page, Video and Social already have their own background
 * options, so they only receive what is missing.
 *
 * @param string $section
 * @return array Any of "bg_color", "bg_image" and "text_color".
 */
function coletivo_get_section_style_options( $section ) {
	$special = array(
		'hero'          => array(),
		'featuredpage'  => array( 'text_color' ),
		'videolightbox' => array( 'bg_color', 'text_color' ),
		'social'        => array( 'text_color' ),
	);
	$options = isset( $special[ $section ] ) ? $special[ $section ] : array( 'bg_color', 'bg_image', 'text_color' );
	return apply_filters( 'coletivo_section_style_options', $options, $section );
}

/**
 * Get the style options chosen for a section.
 *
 * @param string $section
 * @return array
 */
function coletivo_get_section_style( $section ) {
	$style = array();
	foreach ( coletivo_get_section_style_options( $section ) as $option ) {
		$value = get_theme_mod( 'coletivo_' . $section . '_' . $option );
		$value = 'bg_image' === $option ? esc_url_raw( $value ) : sanitize_hex_color( $value );
		if ( $value ) {
			$style[ $option ] = $value;
		}
	}
	return $style;
}

/**
 * Get the CSS declarations of a section.
 *
 * @param string $section
 * @return string Not escaped.
 */
function coletivo_get_section_css( $section ) {
	$style = coletivo_get_section_style( $section );
	$css   = '';
	if ( isset( $style['bg_color'] ) ) {
		$css .= 'background-color:' . $style['bg_color'] . ';';
	}
	if ( isset( $style['bg_image'] ) ) {
		$url  = str_replace( array( '"', "'", '(', ')', '\\' ), array( '%22', '%27', '%28', '%29', '%5C' ), $style['bg_image'] );
		$css .= 'background-image:url("' . $url . '");';
	}
	if ( 'hero' === $section || 'featuredpage' === $section ) {
		$overlay = coletivo_hex_to_rgba( get_theme_mod( 'coletivo_' . $section . '_overlay_color', '#000000' ), get_theme_mod( 'coletivo_' . $section . '_overlay_opacity', .3 ) );
		if ( $overlay ) {
			$css .= '--section-overlay:' . $overlay . ';';
		}
	}
	if ( isset( $style['text_color'] ) ) {
		$css .= 'color:' . $style['text_color'] . ';';
	}
	return $css;
}

/**
 * Print the style attribute of a section.
 *
 * @param string $section
 */
function coletivo_print_section_style( $section ) {
	// The Featured Page has its own style attribute.
	$css = 'featuredpage' === $section ? '' : coletivo_get_section_css( $section );
	if ( $css ) {
		echo ' style="' . esc_attr( $css ) . '" ';
	}
}
add_action( 'coletivo_section_atts', 'coletivo_print_section_style' );

/**
 * Add the classes used by the styles of the section.
 *
 * @param string $class
 * @param string $section
 * @return string
 */
function coletivo_section_style_class( $class, $section = '' ) {
	$style = coletivo_get_section_style( $section );
	if ( isset( $style['bg_image'] ) ) {
		$class .= ' has-section-image';
	}
	if ( isset( $style['text_color'] ) ) {
		$class .= ' has-section-color';
	}
	return $class;
}
add_filter( 'coletivo_section_class', 'coletivo_section_style_class', 10, 2 );

/**
 * Register the style fields of every section.
 *
 * @param WP_Customize_Manager $wp_customize
 */
function coletivo_customize_register_section_styles( $wp_customize ) {
	$renamed = array(
		'services' => 'coletivo_service_settings',
	);
	$labels  = array(
		'bg_color'   => esc_html__( 'Section background color', 'coletivo' ),
		'bg_image'   => esc_html__( 'Section background image', 'coletivo' ),
		'text_color' => esc_html__( 'Section text color', 'coletivo' ),
	);
	foreach ( coletivo_get_default_sections_order() as $section ) {
		$group = isset( $renamed[ $section ] ) ? $renamed[ $section ] : 'coletivo_' . $section . '_settings';
		if ( ! $wp_customize->get_section( $group ) ) {
			continue;
		}
		foreach ( coletivo_get_section_style_options( $section ) as $option ) {
			$id = 'coletivo_' . $section . '_' . $option;
			$wp_customize->add_setting( $id, array(
				'default'           => '',
				'sanitize_callback' => 'bg_image' === $option ? 'esc_url_raw' : 'sanitize_hex_color',
			) );
			$class = 'bg_image' === $option ? 'WP_Customize_Image_Control' : 'WP_Customize_Color_Control';
			$wp_customize->add_control( new $class( $wp_customize, $id, array(
				'label'    => $labels[ $option ],
				'section'  => $group,
				'priority' => 50,
			) ) );
		}
	}
}
add_action( 'customize_register', 'coletivo_customize_register_section_styles', 30 );
