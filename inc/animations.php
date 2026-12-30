<?php
/**
 * Light animations when scrolling, without jQuery.
 *
 * In "default" each style works as before: the Classic one uses WOW and the
 * Modern one has no animation.
 *
 * @package coletivo
 * @since 2.5
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the options of the animation.
 *
 * @return array
 */
function coletivo_get_animations() {
	return array(
		'default' => esc_html__( 'Default of the style', 'coletivo' ),
		'fade'    => esc_html__( 'Appear', 'coletivo' ),
		'up'      => esc_html__( 'Appear and rise', 'coletivo' ),
		'zoom'    => esc_html__( 'Appear and grow', 'coletivo' ),
	);
}

/**
 * Get the light animation in use.
 *
 * @return string Empty when it is not used.
 */
function coletivo_get_animation() {
	$value = get_theme_mod( 'coletivo_animation', 'default' );
	if ( get_theme_mod( 'coletivo_animation_disable' ) || ! is_string( $value ) || 'default' === $value || ! array_key_exists( $value, coletivo_get_animations() ) ) {
		return '';
	}
	return $value;
}

/**
 * Load the light animations.
 */
function coletivo_animation_scripts() {
	$animation = coletivo_get_animation();
	if ( ! $animation ) {
		return;
	}
	$version = wp_get_theme( get_template() )->get( 'Version' );
	wp_enqueue_style( 'coletivo-reveal', get_template_directory_uri() . '/assets/css/reveal.css', array(), $version );
	wp_enqueue_script( 'coletivo-reveal', get_template_directory_uri() . '/assets/js/reveal.js', array(), $version, array(
		'strategy'  => 'defer',
		'in_footer' => true,
	) );
	wp_add_inline_script( 'coletivo-reveal', 'window.coletivoReveal=' . wp_json_encode( $animation ) . ';', 'before' );
}
add_action( 'wp_enqueue_scripts', 'coletivo_animation_scripts', 12 );

/**
 * The light animations replace WOW.
 *
 * @param array $settings
 * @return array
 */
function coletivo_animation_js_settings( $settings ) {
	if ( coletivo_get_animation() ) {
		$settings['coletivo_disable_animation'] = 1;
	}
	return $settings;
}
add_filter( 'coletivo_js_settings', 'coletivo_animation_js_settings' );

/**
 * Register the option.
 *
 * @param WP_Customize_Manager $wp_customize
 */
function coletivo_customize_register_animation( $wp_customize ) {
	coletivo_customize_add_field( $wp_customize, 'coletivo_animation', 'coletivo_global_settings', array(
		'type'        => 'select',
		'label'       => esc_html__( 'Animation when scrolling', 'coletivo' ),
		'description' => esc_html__( 'Light animations, also in the pages with the Blocks template. They are not shown to visitors who prefer less motion.', 'coletivo' ),
		'priority'    => 5,
		'choices'     => coletivo_get_animations(),
	), 'default', 'coletivo_sanitize_choice' );
}
add_action( 'customize_register', 'coletivo_customize_register_animation', 20 );
