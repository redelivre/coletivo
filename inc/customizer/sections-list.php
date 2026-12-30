<?php
/**
 * Customizer: List of sections.
 *
 * Loaded by coletivo_customize_register(), which provides $wp_customize,
 * $option_pages and $option_users.
 *
 * @package coletivo
 * @since 2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wp_customize->add_section( 'coletivo_sections_options' ,
	array(
		'priority'    => 130,
		'title'       => esc_html__( 'Sections', 'coletivo' ),
		'description' => '',
	)
);
$wp_customize->add_setting( 'coletivo_sections_order',
	array(
		'sanitize_callback' => 'coletivo_sanitize_sections_order',
		'default'           => implode( ',', coletivo_get_default_sections_order() ),
	)
);
