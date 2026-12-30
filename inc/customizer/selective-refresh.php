<?php

/**
 * Load section template
 *
 * @since 1.2.1
 *
 * @param $template_names
 * @return string
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
function coletivo_customizer_load_template( $template_names ){
    $located = '';

    $is_child =  get_stylesheet_directory() != get_template_directory() ;
    foreach ( (array) $template_names as $template_name ) {
        if (  !$template_name )
            continue;
        if ( false === strpos( $template_name, '.php' ) ) {
            $template_name .= '.php';
        }
        $template_name = trim( $template_name );
        if ( $is_child && file_exists( get_stylesheet_directory() . '/' . $template_name ) ) {  // Child them
            $located = get_stylesheet_directory() . '/' . $template_name;
            break;

        } elseif ( defined( 'coletivo_PLUS_PATH' ) && file_exists( coletivo_PLUS_PATH  . $template_name ) ) { // Check part in the plugin
            $located = coletivo_PLUS_PATH . $template_name;
            break;
        } elseif ( file_exists( get_template_directory() . '/' . $template_name) ) { // current_theme
            $located =  get_template_directory() . '/' . $template_name;
            break;
        }
    }
    
    return $located;
}

/**
 * Render customizer section
 * @since 1.2.1
 *
 * @param $section_tpl
 * @param array $section
 * @return string
 */
function coletivo_get_customizer_section_content( $section_tpl, $section = array() ){
    ob_start();
    $GLOBALS['coletivo_is_selective_refresh'] = true; 
    $file = coletivo_customizer_load_template( $section_tpl );
    if ( $file ) {
        include $file;
    }
    $content = ob_get_clean();
    return trim( $content );
}


/**
 * Add customizer selective refresh
 *
 * @since 1.2.1
 *
 * @param $wp_customize
 */
function coletivo_customizer_partials( $wp_customize ) {

    // Abort if selective refresh is not available.
    if ( ! isset( $wp_customize->selective_refresh ) ) {
        return;
    }

    $selective_refresh_keys = coletivo_get_sections_partials( $wp_customize );

    $selective_refresh_keys = apply_filters( 'coletivo_customizer_partials_selective_refresh_keys', $selective_refresh_keys );

    foreach ( $selective_refresh_keys as $section ) {
        foreach ( $section['settings'] as $key ) {
            if ( $wp_customize->get_setting( $key ) ) {
                $wp_customize->get_setting( $key )->transport = 'postMessage';
            }
        }

        $wp_customize->selective_refresh->add_partial( 'section-'.$section['id'] , array(
            'selector' => $section['selector'],
            'settings' => $section['settings'],
            'render_callback' => 'coletivo_render_section_partial',
        ));
    }
	// Logo, description and favicon
    $wp_customize->get_setting( 'blogname' )->transport = 'postMessage';
    $wp_customize->get_setting( 'blogdescription' )->transport = 'postMessage';
    $wp_customize->get_setting( 'coletivo_hide_sitetitle' )->transport = 'postMessage';
    $wp_customize->get_setting( 'coletivo_hide_tagline' )->transport = 'postMessage';
    $wp_customize->selective_refresh->add_partial( 'header_brand', array(
        'selector' => '.site-header .site-branding',
        'settings' => array( 'blogname', 'blogdescription', 'coletivo_hide_sitetitle', 'coletivo_hide_tagline' ),
        'render_callback' => 'coletivo_site_logo',
    ) );
}
add_action( 'customize_register', 'coletivo_customizer_partials', 50 );



/**
 * Get the settings that refresh each section, from the controls of its panel.
 *
 * @since 1.9.9
 *
 * @param WP_Customize_Manager $wp_customize
 * @return array
 */
function coletivo_get_sections_partials( $wp_customize ) {
    // These also change styles or wrappers outside of the section.
    $full_refresh = array( 'coletivo_hero_parallax', 'coletivo_footer_bg' );

    $panels = array();
    foreach ( array_merge( array( 0 ), coletivo_get_pages_with_sections() ) as $page ) {
        foreach ( coletivo_customize_get_order( $wp_customize, $page ) as $section ) {
            list( $type, $copy ) = coletivo_parse_section( $section );
            $suffix = coletivo_get_section_suffix( $copy, $page );
            $panels[ coletivo_get_section_panel_id( $type ) . $suffix ] = $type . $suffix;
        }
    }

    $partials = array();
    foreach ( $wp_customize->controls() as $control ) {
        $group = $wp_customize->get_section( $control->section );
        if ( ! $group || ! isset( $panels[ $group->panel ] ) ) {
            continue;
        }
        $section = $panels[ $group->panel ];
        foreach ( $control->settings as $setting ) {
            if ( in_array( preg_replace( '/__p?\d+(_\d+)?$/', '', $setting->id ), $full_refresh, true ) ) {
                $setting->transport = 'refresh';
                continue;
            }
            if ( ! isset( $partials[ $section ] ) ) {
                $partials[ $section ] = array(
                    'id'       => $section,
                    'selector' => '[data-coletivo-section="' . $section . '"]',
                    'settings' => array(),
                );
            }
            $partials[ $section ]['settings'][] = $setting->id;
        }
    }
    return $partials;
}

/**
 * Render a section again in the Customizer preview.
 *
 * @since 1.9.9
 *
 * @param WP_Customize_Partial $partial
 */
function coletivo_render_section_partial( $partial ) {
    if ( preg_match( '/^section-(.+?)(?:__p(\d+))?(?:__?(\d+))?$/', $partial->id, $match ) ) {
        $match += array( 2 => 0, 3 => 0 );
        coletivo_render_section( $match[1] . ( $match[3] ? '__' . $match[3] : '' ), (int) $match[2] );
    }
}
