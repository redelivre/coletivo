<?php
/**
 * Customizer: Section: Widgets.
 *
 * Loaded by coletivo_customize_register(), which provides $wp_customize.
 *
 * @package coletivo
 * @since 2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

coletivo_customize_add_section_panel( $wp_customize, 'widgets', esc_html__( 'Section: Widgets', 'coletivo' ) );
coletivo_customize_add_field( $wp_customize, 'coletivo_widgets_columns', 'coletivo_widgets_settings', array(
	'type'        => 'select',
	'label'       => esc_html__( 'Number of columns', 'coletivo' ),
	'description' => esc_html__( 'Each column is a widget area. Add the widgets in Appearance > Widgets.', 'coletivo' ),
	'choices'     => array( 1 => 1, 2 => 2, 3 => 3, 4 => 4 ),
), 3, 'coletivo_sanitize_choice' );
