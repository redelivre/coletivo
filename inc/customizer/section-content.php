<?php
/**
 * Customizer: Section: Content.
 *
 * Loaded by coletivo_customize_register(), which provides $wp_customize.
 *
 * @package coletivo
 * @since 2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

coletivo_customize_add_section_panel( $wp_customize, 'content', esc_html__( 'Section: Content', 'coletivo' ) );
$wp_customize->add_section( 'coletivo_content_content', array(
	'priority' => 6,
	'title'    => esc_html__( 'Section Content', 'coletivo' ),
	'panel'    => 'coletivo_content',
) );
coletivo_customize_add_field( $wp_customize, 'coletivo_content_page', 'coletivo_content_content', array(
	'type'        => 'select',
	'label'       => esc_html__( 'Page with the content', 'coletivo' ),
	'description' => esc_html__( 'The content is edited in the page editor.', 'coletivo' ),
	'choices'     => coletivo_get_page_choices( esc_html__( 'The page being displayed', 'coletivo' ) ),
), 0, 'coletivo_sanitize_choice' );
coletivo_customize_add_field( $wp_customize, 'coletivo_content_fullwidth', 'coletivo_content_content', array(
	'type'  => 'checkbox',
	'label' => esc_html__( 'Use the full width of the window?', 'coletivo' ),
), '', 'coletivo_sanitize_checkbox' );
