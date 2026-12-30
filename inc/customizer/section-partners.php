<?php
/**
 * Customizer: Section: Partners.
 *
 * Loaded by coletivo_customize_register(), which provides $wp_customize.
 *
 * @package coletivo
 * @since 2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

coletivo_customize_add_section_panel( $wp_customize, 'partners', esc_html__( 'Section: Partners', 'coletivo' ) );
$wp_customize->add_section( 'coletivo_partners_content', array(
	'priority' => 6,
	'title'    => esc_html__( 'Section Content', 'coletivo' ),
	'panel'    => 'coletivo_partners',
) );
$wp_customize->add_setting( 'coletivo_partners_items', array(
	'sanitize_callback' => 'coletivo_sanitize_repeatable_data_field',
) );
$wp_customize->add_control( new coletivo_Customize_Repeatable_Control( $wp_customize, 'coletivo_partners_items', array(
	'label'         => esc_html__( 'Partners', 'coletivo' ),
	'section'       => 'coletivo_partners_content',
	'live_title_id' => 'name',
	'title_format'  => '[live_title]',
	'max_item'      => 60,
	'limited_msg'   => esc_html__( 'Only 60 partners allowed', 'coletivo' ),
	'fields'        => array(
		'name' => array(
			'title' => esc_html__( 'Name', 'coletivo' ),
			'type'  => 'text',
		),
		'logo' => array(
			'title' => esc_html__( 'Logo', 'coletivo' ),
			'type'  => 'media',
		),
		'link' => array(
			'title' => esc_html__( 'Link', 'coletivo' ),
			'type'  => 'text',
		),
	),
) ) );
coletivo_customize_add_field( $wp_customize, 'coletivo_partners_columns', 'coletivo_partners_settings', array(
	'type'    => 'select',
	'label'   => esc_html__( 'Items per row', 'coletivo' ),
	'choices' => array( 2 => 2, 3 => 3, 4 => 4, 5 => 5, 6 => 6 ),
), 4, 'coletivo_sanitize_choice' );
coletivo_customize_add_field( $wp_customize, 'coletivo_partners_gray', 'coletivo_partners_settings', array(
	'type'  => 'checkbox',
	'label' => esc_html__( 'Show the logos in gray until the mouse is over them?', 'coletivo' ),
), '', 'coletivo_sanitize_checkbox' );
