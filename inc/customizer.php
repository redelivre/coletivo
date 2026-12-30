<?php
/**
 * coletivo Theme Customizer.
 *
 * @package coletivo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function coletivo_customize_register( $wp_customize ) {

	// Load custom controls.
	require get_template_directory() . '/inc/customizer/controls.php';
	// Remove default sections.
	$wp_customize->remove_section( 'colors' );
	$wp_customize->remove_section( 'background_image' );
	// Custom WP default control & settings.
	$wp_customize->get_section( 'title_tagline' )->title = esc_html__('Site Title, Tagline & Logo', 'coletivo');
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';
	/**
	 * Hook to add other customize
	 */
	do_action( 'coletivo_customize_before_register', $wp_customize );
	$pages  =  get_pages();
	$option_pages = array();
	$option_pages[0] = __( 'Select page', 'coletivo' );
	foreach( $pages as $p ){
		$option_pages[ $p->ID ] = $p->post_title;
	}
	$users = get_users( array(
		'orderby'      => 'display_name',
		'order'        => 'ASC',
		'number'       => '',
	) );
	$option_users[0] = __( 'Select member', 'coletivo' );
	foreach( $users as $user ){
		$option_users[ $user->ID ] = $user->display_name;
	}
	$files = array(
		'site-identity',
		'options',
		'section-hero',
		'section-features',
		'section-yourslider',
		'section-featuredpage',
		'section-services',
		'section-portfolio',
		'section-videolightbox',
		'section-gallery',
		'section-team',
		'section-news',
		'section-contact',
		'section-social',
		'section-content',
		'section-widgets',
		'section-store',
		'sections-list',
	);
	foreach ( $files as $file ) {
		require get_template_directory() . '/inc/customizer/' . $file . '.php';
	}

	/**
	 * Hook to add other customize
	 */
	do_action( 'coletivo_customize_after_register', $wp_customize );

}

add_action( 'customize_register', 'coletivo_customize_register' );

/**
 * Functions used to register the fields.
 */
require get_template_directory() . '/inc/customizer/sanitize.php';
require get_template_directory() . '/inc/customizer/helpers.php';
require get_template_directory() . '/inc/customizer/section-copies.php';

/**
 * Update the preview without reloading the page.
 */
require get_template_directory() . '/inc/customizer/selective-refresh.php';

function coletivo_showon_frontpage() {
	return is_page_template( 'template-frontpage.php' );
}

function coletivo_is_jetpack_active() {
	return is_page_template( 'template-frontpage.php' ) && class_exists( 'Jetpack' );
}
/**
 * Remove deactivated sections
 * @param array $sections
 * @return array
 */
function coletivo_remove_deactivated_sections( $sections ) {
	if ( in_array( 'portfolio', $sections ) && ! coletivo_is_jetpack_active() ) {
		$key = array_search( 'portfolio', $sections );
		unset( $sections[ $key ] );
	}
	return $sections;
}
add_filter( 'coletivo_frontpage_sections_order', 'coletivo_remove_deactivated_sections', 9999 );
/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function coletivo_customize_preview_js() {
    wp_enqueue_script( 'coletivo_customizer_liveview', get_template_directory_uri() . '/assets/js/customizer-liveview.js', array( 'customize-preview', 'customize-selective-refresh' ), false, true );
}
add_action( 'customize_preview_init', 'coletivo_customize_preview_js', 65 );


add_action( 'customize_controls_enqueue_scripts', 'opneress_customize_js_settings' );
function opneress_customize_js_settings(){
    if ( ! function_exists( 'coletivo_get_actions_required' ) ) {
        return;
    }
    $actions = coletivo_get_actions_required();
    $n = array_count_values( $actions );
    $number_action =  0;
    if ( $n && isset( $n['active'] ) ) {
        $number_action = $n['active'];
    }

    wp_localize_script( 'customize-controls', 'coletivo_customizer_settings', array(
        'number_action' => $number_action,
        'is_plus_activated' => class_exists( 'coletivo_PLus' ) ? 'y' : 'n',
        'action_url' => admin_url( 'themes.php?page=ft_coletivo&tab=actions_required' )
    ) );
}

/**
 * Customizer Icon picker
 */
function coletivo_customize_controls_enqueue_scripts(){
    wp_localize_script( 'customize-controls', 'C_Icon_Picker',
        apply_filters( 'c_icon_picker_js_setup',
            array(
                'search'    => esc_html__( 'Search', 'coletivo' ),
                'fonts' => array(
                    'font-awesome' => array(
                        // Name of icon
                        'name' => esc_html__( 'Font Awesome', 'coletivo' ),
                        // prefix class example for font-awesome fa-fa-{name}
                        'prefix' => 'fa',
                        // font url
                        'url' => esc_url( add_query_arg( array( 'ver'=> '6.7.2' ), get_template_directory_uri() .'/assets/css/font-awesome.min.css' ) ),
                        // Icon class name, separated by |
                        'icons' => require get_template_directory() . '/inc/list-icons.php'
                        ),
                )
            )
        )
    );
}
add_action( 'customize_controls_enqueue_scripts', 'coletivo_customize_controls_enqueue_scripts' );

/**
 * Get customizer panel priority
 * @param string $panel
 * @return int
 */
function coletivo_get_customizer_priority ( $panel ) {
	$panel = str_replace( array( 'coletivo_', '_panel' ), '', $panel );
	$order = coletivo_get_sections_order();
	$index = 129;
	foreach ( $order as $key => $value ) {
		$index++;
		if ( $panel === $value ) {
			break;
		}
	}
	return $index;
}

/**
 * List of sections, added after all panels.
 *
 * @since 1.9.7
 *
 * @param WP_Customize_Manager $wp_customize
 */
function coletivo_customize_register_sections_list( $wp_customize ) {
	require_once get_template_directory() . '/inc/customizer/sections-control.php';
	foreach ( array_merge( array( 0 ), coletivo_get_pages_with_sections() ) as $page ) {
		$wp_customize->add_control( new Coletivo_Sections_Control( $wp_customize, 'coletivo_sections_order' . coletivo_get_section_suffix( 0, $page ), array(
			'page'        => $page,
			/* translators: %s: page title */
			'label'       => $page ? sprintf( esc_html__( 'Sections of the page %s', 'coletivo' ), get_the_title( $page ) ) : esc_html__( 'Sections', 'coletivo' ),
			'description' => esc_html__( 'Drag to change the order. Use the icons to show or hide, edit and duplicate a section.', 'coletivo' ),
			'section'     => 'coletivo_sections_options',
		) ) );
	}
}
add_action( 'customize_register', 'coletivo_customize_register_sections_list', 40 );
