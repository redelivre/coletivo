<?php
/**
 * Block with an icon of Font Awesome, the same icons of the Customizer.
 *
 * @package coletivo
 * @since 3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the block. The icon font is only loaded in the pages that use it.
 */
function coletivo_register_icon_block() {
	register_block_type( 'coletivo/icon', array(
		'api_version'     => 3,
		'title'           => __( 'Icon of the theme', 'coletivo' ),
		'category'        => 'design',
		'attributes'      => array(
			'icon' => array(
				'type'    => 'string',
				'default' => 'fa-solid fa-star',
			),
		),
		'supports'        => array( 'html' => false ),
		'render_callback' => 'coletivo_render_icon_block',
	) );
}
add_action( 'init', 'coletivo_register_icon_block' );

/**
 * Print the icon.
 *
 * @param array $attributes
 * @return string
 */
function coletivo_render_icon_block( $attributes ) {
	$icon = coletivo_icon_class( $attributes['icon'] );
	if ( '' === $icon ) {
		return '';
	}
	wp_enqueue_style( 'coletivo-fa', get_template_directory_uri() . '/assets/css/font-awesome.min.css', array(), '6.7.2' );
	return '<div ' . get_block_wrapper_attributes() . '><i class="' . esc_attr( $icon ) . '" aria-hidden="true"></i></div>';
}

/**
 * Load the block in the editors.
 */
function coletivo_icon_block_assets() {
	$version = wp_get_theme( get_template() )->get( 'Version' );
	wp_enqueue_script( 'coletivo-icon-block', get_template_directory_uri() . '/assets/js/icon-block.js', array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components' ), $version, true );
	wp_localize_script( 'coletivo-icon-block', 'coletivoIconBlock', array(
		'title'       => __( 'Icon of the theme', 'coletivo' ),
		'description' => __( 'The same icons of the sections of the Customizer.', 'coletivo' ),
		'label'       => __( 'Icon', 'coletivo' ),
		'placeholder' => __( 'Type to search, for example: heart', 'coletivo' ),
		'icons'       => include get_template_directory() . '/inc/list-icons.php',
	) );
}
add_action( 'enqueue_block_editor_assets', 'coletivo_icon_block_assets' );

/**
 * Load the icon font inside of the canvas of the editor.
 */
function coletivo_icon_block_editor_font() {
	if ( is_admin() ) {
		wp_enqueue_style( 'coletivo-fa', get_template_directory_uri() . '/assets/css/font-awesome.min.css', array(), '6.7.2' );
	}
}
add_action( 'enqueue_block_assets', 'coletivo_icon_block_editor_font' );
