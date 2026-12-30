<?php
/**
 * Customizer: Section: Counter.
 *
 * Loaded by coletivo_customize_register(), which provides $wp_customize.
 *
 * @package coletivo
 * @since 2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

coletivo_customize_add_section_panel( $wp_customize, 'counter', esc_html__( 'Section: Counter', 'coletivo' ) );
$wp_customize->add_section( 'coletivo_counter_content', array(
	'priority' => 6,
	'title'    => esc_html__( 'Section Content', 'coletivo' ),
	'panel'    => 'coletivo_counter',
) );
$wp_customize->add_setting( 'coletivo_counter_items', array(
	'sanitize_callback' => 'coletivo_sanitize_repeatable_data_field',
) );
$wp_customize->add_control( new coletivo_Customize_Repeatable_Control( $wp_customize, 'coletivo_counter_items', array(
	'label'         => esc_html__( 'Numbers', 'coletivo' ),
	'section'       => 'coletivo_counter_content',
	'live_title_id' => 'title',
	'title_format'  => '[live_title]',
	'max_item'      => 12,
	'limited_msg'   => esc_html__( 'Only 12 numbers allowed', 'coletivo' ),
	'fields'        => array(
		'title'  => array(
			'title' => esc_html__( 'Title', 'coletivo' ),
			'type'  => 'text',
		),
		'number' => array(
			'title' => esc_html__( 'Number', 'coletivo' ),
			'type'  => 'text',
		),
		'before' => array(
			'title' => esc_html__( 'Text before the number', 'coletivo' ),
			'type'  => 'text',
		),
		'after'  => array(
			'title' => esc_html__( 'Text after the number', 'coletivo' ),
			'type'  => 'text',
		),
	),
) ) );
