<?php
/**
 * Customizer panels of the sections created since 1.9.4.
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
 * Register the panel of the Store section.
 *
 * @since 1.9.8
 *
 * @param WP_Customize_Manager $wp_customize
 */
function coletivo_customize_register_store( $wp_customize ) {
	coletivo_customize_add_section_panel( $wp_customize, 'store', esc_html__( 'Section: Store', 'coletivo' ) );
	$wp_customize->add_section( 'coletivo_store_content', array(
		'priority' => 6,
		'title'    => esc_html__( 'Section Content', 'coletivo' ),
		'panel'    => 'coletivo_store',
	) );
	coletivo_customize_add_field( $wp_customize, 'coletivo_store_source', 'coletivo_store_content', array(
		'type'    => 'select',
		'label'   => esc_html__( 'What to show', 'coletivo' ),
		'choices' => array(
			'products'   => esc_html__( 'Products', 'coletivo' ),
			'categories' => esc_html__( 'Product categories', 'coletivo' ),
		),
	), 'products', 'coletivo_sanitize_choice' );
	coletivo_customize_add_field( $wp_customize, 'coletivo_store_number', 'coletivo_store_content', array(
		'type'        => 'number',
		'label'       => esc_html__( 'Maximum number of items', 'coletivo' ),
		'input_attrs' => array( 'min' => 1, 'max' => 48 ),
	), 4, 'absint' );
	coletivo_customize_add_field( $wp_customize, 'coletivo_store_columns', 'coletivo_store_content', array(
		'type'    => 'select',
		'label'   => esc_html__( 'Items per row', 'coletivo' ),
		'choices' => array( 1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5, 6 => 6 ),
	), 4, 'coletivo_sanitize_choice' );
	coletivo_customize_add_field( $wp_customize, 'coletivo_store_orderby', 'coletivo_store_content', array(
		'type'        => 'select',
		'label'       => esc_html__( 'Order by', 'coletivo' ),
		'description' => esc_html__( 'Categories can only be ordered by name or by their own order.', 'coletivo' ),
		'choices'     => array(
			'title'      => esc_html__( 'Name', 'coletivo' ),
			'menu_order' => esc_html__( 'Own order', 'coletivo' ),
			'date'       => esc_html__( 'Date', 'coletivo' ),
			'popularity' => esc_html__( 'Sales', 'coletivo' ),
			'rating'     => esc_html__( 'Rating', 'coletivo' ),
			'rand'       => esc_html__( 'Random', 'coletivo' ),
		),
	), 'date', 'coletivo_sanitize_choice' );
	coletivo_customize_add_field( $wp_customize, 'coletivo_store_order', 'coletivo_store_content', array(
		'type'    => 'select',
		'label'   => esc_html__( 'Direction', 'coletivo' ),
		'choices' => array(
			'ASC'  => esc_html__( 'Ascending', 'coletivo' ),
			'DESC' => esc_html__( 'Descending', 'coletivo' ),
		),
	), 'DESC', 'coletivo_sanitize_choice' );
	coletivo_customize_add_field( $wp_customize, 'coletivo_store_on_sale', 'coletivo_store_content', array(
		'type'  => 'checkbox',
		'label' => esc_html__( 'Show only products on sale?', 'coletivo' ),
	), '', 'coletivo_sanitize_checkbox' );
	coletivo_customize_add_field( $wp_customize, 'coletivo_store_more_text', 'coletivo_store_content', array(
		'label'       => esc_html__( 'Button text', 'coletivo' ),
		'description' => esc_html__( 'The button opens the store page. Leave empty to hide it.', 'coletivo' ),
	), esc_html__( 'Browse our store', 'coletivo' ) );
}

/**
 * Register the panels.
 *
 * @param WP_Customize_Manager $wp_customize
 */
function coletivo_customize_register_sections( $wp_customize ) {

	// Section: Content.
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

	// Section: Widgets.
	coletivo_customize_add_section_panel( $wp_customize, 'widgets', esc_html__( 'Section: Widgets', 'coletivo' ) );
	coletivo_customize_add_field( $wp_customize, 'coletivo_widgets_columns', 'coletivo_widgets_settings', array(
		'type'        => 'select',
		'label'       => esc_html__( 'Number of columns', 'coletivo' ),
		'description' => esc_html__( 'Each column is a widget area. Add the widgets in Appearance > Widgets.', 'coletivo' ),
		'choices'     => array( 1 => 1, 2 => 2, 3 => 3, 4 => 4 ),
	), 3, 'coletivo_sanitize_choice' );

	// Section: Store.
	if ( class_exists( 'WooCommerce' ) ) {
		coletivo_customize_register_store( $wp_customize );
	}
}
add_action( 'customize_register', 'coletivo_customize_register_sections', 20 );
