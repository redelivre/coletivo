<?php
/**
 * Customizer: Section: Store.
 *
 * Loaded by coletivo_customize_register(), which provides $wp_customize.
 *
 * @package coletivo
 * @since 2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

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
