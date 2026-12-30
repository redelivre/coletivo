<?php
/**
 * Customizer: functions to register panels and fields.
 *
 * @package coletivo
 * @since 1.9.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add the panel of a section with the options that every section has.
 *
 * New sections are hidden by default, so updating the theme does not change
 * existing sites.
 *
 * @param WP_Customize_Manager $wp_customize
 * @param string               $section Section name, e.g. "content".
 * @param string               $label   Panel title.
 */
function coletivo_customize_add_section_panel( $wp_customize, $section, $label ) {
	$prefix = 'coletivo_' . $section;
	$wp_customize->add_panel( $prefix, array(
		'priority'        => coletivo_get_customizer_priority( $prefix ),
		'title'           => $label,
		'active_callback' => 'coletivo_showon_frontpage',
	) );
	$wp_customize->add_section( $prefix . '_settings', array(
		'priority' => 3,
		'title'    => esc_html__( 'Section Settings', 'coletivo' ),
		'panel'    => $prefix,
	) );
	coletivo_customize_add_field( $wp_customize, $prefix . '_disable', $prefix . '_settings', array(
		'type'        => 'checkbox',
		'label'       => esc_html__( 'Hide this section?', 'coletivo' ),
		'description' => esc_html__( 'Check this box to hide this section.', 'coletivo' ),
	), 1, 'coletivo_sanitize_checkbox' );
	coletivo_customize_add_field( $wp_customize, $prefix . '_id', $prefix . '_settings', array(
		'label'       => esc_html__( 'Section ID:', 'coletivo' ),
		'description' => esc_html__( 'The section id, we will use this for link anchor.', 'coletivo' ),
	), $section );
	coletivo_customize_add_field( $wp_customize, $prefix . '_title', $prefix . '_settings', array(
		'label' => esc_html__( 'Section Title', 'coletivo' ),
	) );
	coletivo_customize_add_field( $wp_customize, $prefix . '_subtitle', $prefix . '_settings', array(
		'label' => esc_html__( 'Section Subtitle', 'coletivo' ),
	) );
}

/**
 * Add a setting and its control.
 *
 * @param WP_Customize_Manager $wp_customize
 * @param string               $id
 * @param string               $section  Customizer section.
 * @param array                $control  Arguments of the control.
 * @param mixed                $default
 * @param callable             $sanitize
 */
function coletivo_customize_add_field( $wp_customize, $id, $section, $control, $default = '', $sanitize = 'sanitize_text_field' ) {
	$wp_customize->add_setting( $id, array(
		'default'           => $default,
		'sanitize_callback' => $sanitize,
	) );
	$wp_customize->add_control( $id, array_merge( array( 'section' => $section ), $control ) );
}

/**
 * Accept only the values offered by the control of the setting.
 *
 * @param mixed                $value
 * @param WP_Customize_Setting $setting
 * @return mixed
 */
function coletivo_sanitize_choice( $value, $setting ) {
	$control = $setting->manager->get_control( $setting->id );
	return is_scalar( $value ) && $control && isset( $control->choices[ $value ] ) ? $value : $setting->default;
}

/**
 * Get the pages as options of a select field.
 *
 * @param string $first Text of the first option.
 * @return array
 */
function coletivo_get_page_choices( $first ) {
	$choices = array( 0 => $first );
	foreach ( get_pages() as $page ) {
		$choices[ $page->ID ] = $page->post_title;
	}
	return $choices;
}

/**
 * Add the fields of how the posts of a section are displayed.
 *
 * @param WP_Customize_Manager $wp_customize
 * @param string               $section News or portfolio.
 */
function coletivo_customize_add_posts_fields( $wp_customize, $section ) {
	$prefix = 'coletivo_' . $section;
	coletivo_customize_add_field( $wp_customize, $prefix . '_layout', $prefix . '_settings', array(
		'type'    => 'select',
		'label'   => esc_html__( 'Layout', 'coletivo' ),
		'choices' => array(
			'list'  => esc_html__( 'List', 'coletivo' ),
			'cards' => esc_html__( 'Cards', 'coletivo' ),
			'grid'  => esc_html__( 'Grid of images', 'coletivo' ),
		),
	), 'list', 'coletivo_sanitize_choice' );
	coletivo_customize_add_field( $wp_customize, $prefix . '_columns', $prefix . '_settings', array(
		'type'        => 'select',
		'label'       => esc_html__( 'Items per row', 'coletivo' ),
		'description' => esc_html__( 'For cards and grid.', 'coletivo' ),
		'choices'     => array( 1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5, 6 => 6 ),
	), 3, 'coletivo_sanitize_choice' );
}

/**
 * Get the types of content that can be shown in the Portfolio section.
 *
 * @return array
 */
function coletivo_get_post_type_choices() {
	$choices = array( 'jetpack-portfolio' => esc_html__( 'Projects (Jetpack)', 'coletivo' ) );
	foreach ( get_post_types( array( 'public' => true ), 'objects' ) as $type ) {
		if ( 'attachment' !== $type->name ) {
			$choices[ $type->name ] = $type->label;
		}
	}
	return $choices;
}
