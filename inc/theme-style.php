<?php
/**
 * Visual styles of the theme: Classic and Modern.
 *
 * The Modern style is a separate stylesheet, loaded after style.css, so nothing
 * changes in the sites that use the Classic one.
 *
 * @package coletivo
 * @since 2.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Check if the Modern style is used.
 *
 * @return bool
 */
function coletivo_is_modern_style() {
	return coletivo_is_block_mode() || 'modern' === get_theme_mod( 'coletivo_style', 'classic' );
}

/**
 * Get the relative luminance of a color, as defined by WCAG.
 *
 * @param string $hex Color with 6 digits, with "#".
 * @return float From 0 (black) to 1 (white).
 */
function coletivo_get_luminance( $hex ) {
	$channels = array();
	foreach ( str_split( ltrim( $hex, '#' ), 2 ) as $channel ) {
		$value      = hexdec( $channel ) / 255;
		$channels[] = $value <= 0.03928 ? $value / 12.92 : pow( ( $value + 0.055 ) / 1.055, 2.4 );
	}
	return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
}

/**
 * Darken a color until it can be read on a white background.
 *
 * @param string $hex Color with 6 digits, with "#".
 * @param float  $contrast Contrast with white, 4.5:1 by default.
 * @return string
 */
function coletivo_get_readable_color( $hex, $contrast = 4.5 ) {
	while ( 1.05 / ( coletivo_get_luminance( $hex ) + 0.05 ) < $contrast ) {
		$darker = '#';
		foreach ( str_split( ltrim( $hex, '#' ), 2 ) as $channel ) {
			$darker .= sprintf( '%02x', (int) floor( hexdec( $channel ) * 0.94 ) );
		}
		$hex = $darker;
	}
	return $hex;
}

/**
 * Get a color option as "#rrggbb".
 *
 * @param string $name
 * @param string $default
 * @return string
 */
function coletivo_get_color_mod( $name, $default ) {
	// In the block mode these colors are the ones of the Site Editor.
	if ( in_array( $name, array( 'coletivo_primary_color', 'coletivo_secondary_color' ), true ) && did_action( 'init' ) && coletivo_is_block_mode() ) {
		$color = coletivo_get_palette_color( str_replace( array( 'coletivo_', '_color' ), '', $name ) );
		return $color ? $color : $default;
	}
	return coletivo_get_customizer_color( $name, $default );
}

/**
 * Get a color chosen in the Customizer.
 *
 * @since 3.0
 *
 * @param string $name
 * @param string $default
 * @return string
 */
function coletivo_get_customizer_color( $name, $default ) {
	$color = sanitize_hex_color( '#' . ltrim( (string) get_theme_mod( $name ), '#' ) );
	if ( ! $color ) {
		return $default;
	}
	return 4 === strlen( $color ) ? '#' . $color[1] . $color[1] . $color[2] . $color[2] . $color[3] . $color[3] : $color;
}

/**
 * Get the secondary color.
 *
 * @since 2.2
 *
 * @return string
 */
function coletivo_get_secondary_color() {
	return coletivo_is_modern_style() ? coletivo_get_color_mod( 'coletivo_secondary_color', '#10272e' ) : '#222222';
}

/**
 * Get the color of the text used over the secondary color, from the palette.
 *
 * @since 2.2
 *
 * @return string
 */
function coletivo_get_secondary_text_slug() {
	return coletivo_get_luminance( coletivo_get_secondary_color() ) > 0.3 ? 'dark' : 'white';
}

/**
 * Get the light color of the palette. In the Modern style it is a tint of the
 * primary color, the same of the sections.
 *
 * @since 2.2
 *
 * @return string
 */
function coletivo_get_light_color() {
	if ( ! coletivo_is_modern_style() ) {
		return '#f8f9f9';
	}
	return coletivo_get_tint( coletivo_get_color_mod( 'coletivo_primary_color', '#0b7285' ) );
}

/**
 * Get a very light tint of a color, the same of the variable --tint.
 *
 * @since 3.0
 *
 * @param string $hex Color with 6 digits, with "#".
 * @return string
 */
function coletivo_get_tint( $hex ) {
	$light = '#';
	foreach ( str_split( ltrim( $hex, '#' ), 2 ) as $channel ) {
		$light .= sprintf( '%02x', (int) round( hexdec( $channel ) * 0.07 + 255 * 0.93 ) );
	}
	return $light;
}

/**
 * Get the CSS variables of the Modern style.
 *
 * @return string
 */
function coletivo_get_modern_variables() {
	if ( coletivo_is_block_mode() ) {
		// The colors and the fonts are chosen in the Site Editor.
		return ':root{--primary:var(--wp--preset--color--primary);--on-primary:var(--wp--preset--color--white);--primary-text:var(--wp--preset--color--primary);'
			. '--secondary:var(--wp--preset--color--secondary);--on-secondary:var(--wp--preset--color--white);--heading:var(--wp--preset--color--dark);'
			. '--font-title:var(--wp--preset--font-family--title);--font-text:var(--wp--preset--font-family--text);}';
	}
	$primary   = coletivo_get_color_mod( 'coletivo_primary_color', '#0b7285' );
	$secondary = coletivo_get_secondary_color();
	$is_light  = function( $color ) {
		return coletivo_get_luminance( $color ) > 0.3;
	};
	$variables = array(
		'primary'      => $primary,
		'on-primary'   => $is_light( $primary ) ? '#10181b' : '#ffffff',
		'primary-text' => coletivo_get_readable_color( $primary ),
		'secondary'    => $secondary,
		'on-secondary' => $is_light( $secondary ) ? '#10181b' : '#ffffff',
	);
	if ( 'system' !== get_theme_mod( 'coletivo_modern_fonts', 'theme' ) ) {
		$variables['font-title'] = '"Bricolage Grotesque", system-ui, sans-serif';
		$variables['font-text']  = 'Figtree, system-ui, sans-serif';
	}
	$css = '';
	foreach ( $variables as $name => $value ) {
		$css .= '--' . $name . ':' . $value . ';';
	}
	return ':root{' . $css . '}';
}

/**
 * Load the Modern style.
 */
function coletivo_modern_style_scripts() {
	if ( ! coletivo_is_modern_style() ) {
		return;
	}
	$version = wp_get_theme( get_template() )->get( 'Version' );
	$uri     = get_template_directory_uri() . '/assets/css/';
	// In the block mode the fonts come from theme.json.
	if ( ! coletivo_is_block_mode() && 'system' !== get_theme_mod( 'coletivo_modern_fonts', 'theme' ) ) {
		wp_enqueue_style( 'coletivo-modern-fonts', $uri . 'modern-fonts.css', array(), $version );
	}
	wp_enqueue_style( 'coletivo-modern-blocks', $uri . 'modern-blocks.css', array( 'coletivo-style' ), $version );
	wp_enqueue_style( 'coletivo-modern', $uri . 'modern.css', array( 'coletivo-modern-blocks' ), $version );
	wp_add_inline_style( 'coletivo-modern', coletivo_get_modern_variables() );
}
add_action( 'wp_enqueue_scripts', 'coletivo_modern_style_scripts', 11 );

/**
 * Add the class of the style to the body.
 *
 * @param array $classes
 * @return array
 */
function coletivo_modern_body_class( $classes ) {
	if ( coletivo_is_modern_style() ) {
		$classes[] = 'style-modern';
	}
	return $classes;
}
add_filter( 'body_class', 'coletivo_modern_body_class' );

/**
 * The Modern style has its own fonts.
 *
 * @param bool $load
 * @return bool
 */
function coletivo_modern_google_fonts( $load ) {
	return coletivo_is_modern_style() ? false : $load;
}
add_filter( 'coletivo_load_default_fonts', 'coletivo_modern_google_fonts' );

/**
 * The Modern style does not hide the content to animate it.
 *
 * @param array $settings
 * @return array
 */
function coletivo_modern_js_settings( $settings ) {
	if ( coletivo_is_modern_style() ) {
		$settings['coletivo_disable_animation'] = 1;
	}
	return $settings;
}
add_filter( 'coletivo_js_settings', 'coletivo_modern_js_settings' );

/**
 * Use the primary color of the Modern style when none was chosen.
 *
 * @param string|false $color
 * @return string|false
 */
function coletivo_modern_primary_color( $color ) {
	$mods = get_theme_mods();
	return empty( $mods['coletivo_primary_color'] ) && coletivo_is_modern_style() ? '#0b7285' : $color;
}
add_filter( 'theme_mod_coletivo_primary_color', 'coletivo_modern_primary_color' );

/**
 * New sites start with the Modern style. The sites that already have options
 * of the theme, and the child themes, keep the Classic one.
 */
function coletivo_set_initial_style() {
	if ( is_child_theme() || get_option( 'coletivo_initial_config' ) ) {
		return;
	}
	foreach ( array_keys( (array) get_theme_mods() ) as $name ) {
		if ( 0 === strpos( (string) $name, 'coletivo_' ) ) {
			return;
		}
	}
	set_theme_mod( 'coletivo_style', 'modern' );
}
// Before coletivo_initial_config(), that runs in the first load of the theme.
add_action( 'after_setup_theme', 'coletivo_set_initial_style', 5 );

/**
 * Use the Modern style in the editors, with more options in the blocks.
 */
function coletivo_modern_editor_style() {
	if ( ! coletivo_is_modern_style() ) {
		return;
	}
	if ( ! coletivo_is_block_mode() && 'system' !== get_theme_mod( 'coletivo_modern_fonts', 'theme' ) ) {
		add_editor_style( 'assets/css/modern-fonts.css' );
	}
	add_editor_style( array( 'assets/css/modern-blocks.css', 'assets/css/modern-editor.css' ) );

	// Spacing, borders, line height and link color.
	add_theme_support( 'appearance-tools' );
	add_theme_support( 'custom-units' );

	add_theme_support( 'editor-font-sizes', array(
		array(
			'name' => esc_html__( 'Small', 'coletivo' ),
			'slug' => 'small',
			'size' => '0.9375rem',
		),
		array(
			'name' => esc_html__( 'Medium', 'coletivo' ),
			'slug' => 'medium',
			'size' => '1.25rem',
		),
		array(
			'name' => esc_html__( 'Large', 'coletivo' ),
			'slug' => 'large',
			'size' => 'clamp(1.5rem, 3vw, 2rem)',
		),
		array(
			'name' => esc_html__( 'Extra large', 'coletivo' ),
			'slug' => 'x-large',
			'size' => 'clamp(2rem, 4.2vw, 3.25rem)',
		),
		array(
			'name' => esc_html__( 'Huge', 'coletivo' ),
			'slug' => 'xx-large',
			'size' => 'clamp(2.75rem, 6vw, 4.5rem)',
		),
	) );
}
add_action( 'after_setup_theme', 'coletivo_modern_editor_style', 20 );

/**
 * Print the variables of the Modern style in the block editor.
 *
 * @param array $settings
 * @return array
 */
function coletivo_modern_block_editor_settings( $settings ) {
	if ( coletivo_is_modern_style() ) {
		$settings['styles'][] = array( 'css' => coletivo_get_modern_variables() );
	}
	return $settings;
}
add_filter( 'block_editor_settings_all', 'coletivo_modern_block_editor_settings' );

/**
 * Print the variables of the Modern style in the classic editor.
 *
 * @param array $settings
 * @return array
 */
function coletivo_modern_tinymce_settings( $settings ) {
	if ( coletivo_is_modern_style() ) {
		$css                       = str_replace( '"', "'", coletivo_get_modern_variables() );
		$settings['content_style'] = ( isset( $settings['content_style'] ) ? $settings['content_style'] . ' ' : '' ) . $css;
	}
	return $settings;
}
add_filter( 'tiny_mce_before_init', 'coletivo_modern_tinymce_settings' );

/**
 * Print the width of the logo chosen in the Customizer.
 *
 * @since 3.1
 */
function coletivo_logo_width_style() {
	$width = absint( get_theme_mod( 'coletivo_logo_width' ) );
	if ( $width && ! coletivo_is_block_mode() ) {
		echo '<style id="coletivo-logo-width">.site-branding .custom-logo{width:' . $width . 'px;max-width:100%;height:auto}</style>' . "\n";
	}
}
add_action( 'wp_head', 'coletivo_logo_width_style', 101 );

/**
 * Check if the lists of posts show the space of the image. In the Modern
 * style it is left out when no post of the page has a featured image.
 *
 * @return bool
 */
function coletivo_has_list_thumb() {
	global $wp_query;
	if ( has_post_thumbnail() || ! coletivo_is_modern_style() || ! is_main_query() || ! in_the_loop() ) {
		return true;
	}
	return (bool) array_filter( $wp_query->posts, 'has_post_thumbnail' );
}
