<?php
/**
 * Customizer: fields of the copies of sections and of the pages with their own
 * sections.
 *
 * @package coletivo
 * @since 2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the order of the sections, including changes not published yet.
 *
 * @param WP_Customize_Manager $wp_customize
 * @param int                  $page
 * @return array
 */
function coletivo_customize_get_order( $wp_customize, $page ) {
	$setting = $wp_customize->get_setting( 'coletivo_sections_order' . coletivo_get_section_suffix( 0, $page ) );
	$order   = $setting ? $setting->post_value( null ) : null;
	if ( null === $order ) {
		return coletivo_get_sections_order( $page );
	}
	return coletivo_complete_sections_order( coletivo_parse_sections_order( $order ) );
}

/**
 * Create the panels of the copies and of the pages.
 *
 * @param WP_Customize_Manager $wp_customize
 */
function coletivo_customize_register_copies( $wp_customize ) {
	foreach ( coletivo_get_pages_with_sections() as $page ) {
		$wp_customize->add_setting( 'coletivo_sections_order__p' . $page, array(
			'sanitize_callback' => 'coletivo_sanitize_sections_order',
			'default'           => implode( ',', coletivo_get_sections_order( 0 ) ),
		) );
	}
	$groups   = $wp_customize->sections();
	$controls = $wp_customize->controls();
	foreach ( array_merge( array( 0 ), coletivo_get_pages_with_sections() ) as $page ) {
		foreach ( coletivo_customize_get_order( $wp_customize, $page ) as $position => $section ) {
			list( $type, $copy ) = coletivo_parse_section( $section );
			if ( $copy || $page ) {
				coletivo_customize_copy_panel( $wp_customize, $groups, $controls, $type, $copy, $page, 130 + $position );
			}
		}
	}
}
add_action( 'customize_register', 'coletivo_customize_register_copies', 35 );

/**
 * Copy the panel of a section with all its fields.
 *
 * @param WP_Customize_Manager $wp_customize
 * @param array                $groups       Original sections of the Customizer.
 * @param array                $controls     Original controls.
 * @param string               $type
 * @param int                  $copy
 * @param int                  $page
 * @param int                  $priority
 */
function coletivo_customize_copy_panel( $wp_customize, $groups, $controls, $type, $copy, $page, $priority ) {
	$panel = $wp_customize->get_panel( coletivo_get_section_panel_id( $type ) );
	if ( ! $panel ) {
		return;
	}
	$suffix   = coletivo_get_section_suffix( $copy, $page );
	$suffixes = array_slice( coletivo_get_section_suffixes( $copy, $page ), 1 );
	$wp_customize->add_panel( $panel->id . $suffix, array(
		'priority'        => $priority,
		'title'           => $panel->title . ( $copy ? ' (' . $copy . ')' : '' ),
		'active_callback' => $panel->active_callback,
	) );
	foreach ( $groups as $group ) {
		if ( $group->panel !== $panel->id ) {
			continue;
		}
		$wp_customize->add_section( $group->id . $suffix, array(
			'priority'    => $group->priority,
			'title'       => $group->title,
			'description' => $group->description,
			'panel'       => $panel->id . $suffix,
		) );
		foreach ( $controls as $control ) {
			if ( $control->section !== $group->id ) {
				continue;
			}
			$settings = array();
			foreach ( $control->settings as $key => $setting ) {
				$original = get_theme_mod( $setting->id, $setting->default );
				$settings[ $key ] = $wp_customize->add_setting( $setting->id . $suffix, array(
					'default'              => coletivo_get_suffixed_mod( $setting->id, $suffixes, $original, $copy ),
					'transport'            => $setting->transport,
					'sanitize_callback'    => $setting->sanitize_callback,
					'sanitize_js_callback' => $setting->sanitize_js_callback,
				) );
			}
			$new           = clone $control;
			$new->id       = $control->id . $suffix;
			$new->section  = $group->id . $suffix;
			$new->settings = $settings;
			$new->setting  = isset( $settings['default'] ) ? $settings['default'] : reset( $settings );
			$wp_customize->add_control( $new );
		}
	}
}

/**
 * Show only the panels of the sections of the displayed page.
 *
 * @param bool               $active
 * @param WP_Customize_Panel $panel
 * @return bool
 */
function coletivo_customize_panel_active( $active, $panel ) {
	static $panels = null;
	if ( null === $panels ) {
		$panels = array_map( 'coletivo_get_section_panel_id', coletivo_get_default_sections_order() );
	}
	if ( ! $active || ! in_array( preg_replace( '/__(p?\d+(_\d+)?)$/', '', $panel->id ), $panels, true ) ) {
		return $active;
	}
	$page = preg_match( '/__p(\d+)(_\d+)?$/', $panel->id, $match ) ? (int) $match[1] : 0;
	return coletivo_get_sections_page() === $page;
}
add_filter( 'customize_panel_active', 'coletivo_customize_panel_active', 10, 2 );

/**
 * Remove the options of the copies that were removed.
 *
 * @param WP_Customize_Manager $wp_customize
 */
function coletivo_customize_clean_copies( $wp_customize ) {
	// Type of the section of each original option.
	$panels = array();
	foreach ( coletivo_get_default_sections_order() as $type ) {
		$panels[ coletivo_get_section_panel_id( $type ) ] = $type;
	}
	$types = array();
	foreach ( $wp_customize->controls() as $control ) {
		$group = $wp_customize->get_section( $control->section );
		if ( $group && isset( $panels[ $group->panel ] ) ) {
			foreach ( $control->settings as $setting ) {
				$types[ $setting->id ] = $panels[ $group->panel ];
			}
		}
	}

	$used = array();
	foreach ( array_merge( array( 0 ), coletivo_get_pages_with_sections() ) as $page ) {
		foreach ( coletivo_get_sections_order( $page ) as $section ) {
			list( $type, $copy ) = coletivo_parse_section( $section );
			if ( $copy ) {
				$used[] = $type . coletivo_get_section_suffix( $copy, $page );
				$used[] = $type . coletivo_get_section_suffix( $copy, 0 );
			}
		}
	}

	foreach ( array_keys( (array) get_theme_mods() ) as $name ) {
		if ( ! preg_match( '/^(coletivo_.+?)(__\d+|__p(\d+)_\d+)$/', $name, $match ) || ! isset( $types[ $match[1] ] ) ) {
			continue;
		}
		// The options of a page are kept while its own sections are turned off.
		if ( isset( $match[3] ) && ! in_array( (int) $match[3], coletivo_get_pages_with_sections(), true ) ) {
			continue;
		}
		if ( ! in_array( $types[ $match[1] ] . $match[2], $used, true ) ) {
			remove_theme_mod( $name );
		}
	}
}
add_action( 'customize_save_after', 'coletivo_customize_clean_copies' );
