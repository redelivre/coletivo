<?php
/**
 * Optional dark mode of the Modern style.
 *
 * The page is always the same, so it works with page cache: a small script in
 * the head adds the class "is-dark" to the document before anything is shown.
 *
 * @package coletivo
 * @since 2.5
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the options of the color scheme.
 *
 * @return array
 */
function coletivo_get_color_schemes() {
	return array(
		'light' => esc_html__( 'Light', 'coletivo' ),
		'dark'  => esc_html__( 'Dark', 'coletivo' ),
		'auto'  => esc_html__( 'Automatic, same as the device of the visitor', 'coletivo' ),
	);
}

/**
 * Get the color scheme in use.
 *
 * @return string
 */
function coletivo_get_color_scheme() {
	$value = get_theme_mod( 'coletivo_color_scheme', 'light' );
	return coletivo_is_modern_style() && is_string( $value ) && array_key_exists( $value, coletivo_get_color_schemes() ) ? $value : 'light';
}

/**
 * Check if the visitor can change the color scheme.
 *
 * @return bool
 */
function coletivo_has_scheme_toggle() {
	return coletivo_is_modern_style() && (bool) get_theme_mod( 'coletivo_scheme_toggle' );
}

/**
 * Check if the dark mode can be shown.
 *
 * @return bool
 */
function coletivo_has_dark_mode() {
	return coletivo_has_scheme_toggle() || 'light' !== coletivo_get_color_scheme();
}

/**
 * Mix a color with black or white.
 *
 * @param string $hex    Color with 6 digits, with "#".
 * @param int    $with   0 for black, 255 for white.
 * @param float  $amount Part of the original color, from 0 to 1.
 * @return string
 */
function coletivo_mix_color( $hex, $with, $amount ) {
	$mixed = '#';
	foreach ( str_split( ltrim( $hex, '#' ), 2 ) as $channel ) {
		$mixed .= sprintf( '%02x', (int) round( hexdec( $channel ) * $amount + $with * ( 1 - $amount ) ) );
	}
	return $mixed;
}

/**
 * Get the background of the page in the dark mode: the secondary color, darker.
 *
 * @return string
 */
function coletivo_get_dark_background() {
	$color = coletivo_mix_color( coletivo_get_secondary_color(), 0, 0.6 );
	while ( coletivo_get_luminance( $color ) > 0.009 ) {
		$color = coletivo_mix_color( $color, 0, 0.9 );
	}
	return $color;
}

/**
 * Lighten a color until it can be read on the dark backgrounds.
 *
 * @param string $hex Color with 6 digits, with "#".
 * @return string
 */
function coletivo_get_readable_color_on_dark( $hex ) {
	// The cards are lighter than the page.
	$background = coletivo_get_luminance( coletivo_mix_color( coletivo_get_dark_background(), 255, 0.9 ) );
	while ( ( coletivo_get_luminance( $hex ) + 0.05 ) / ( $background + 0.05 ) < 5 ) {
		$hex = coletivo_mix_color( $hex, 255, 0.92 );
	}
	return $hex;
}

/**
 * Load the dark mode.
 */
function coletivo_dark_mode_scripts() {
	if ( ! coletivo_has_dark_mode() ) {
		return;
	}
	$version = wp_get_theme( get_template() )->get( 'Version' );
	$primary = coletivo_get_color_mod( 'coletivo_primary_color', '#0b7285' );
	$after   = wp_style_is( 'coletivo-variations' ) ? 'coletivo-variations' : ( coletivo_is_block_template() ? 'coletivo-block-theme' : 'coletivo-modern' );
	wp_enqueue_style( 'coletivo-dark', get_template_directory_uri() . '/assets/css/modern-dark.css', array( $after ), $version );
	wp_add_inline_style( 'coletivo-dark', sprintf(
		':root{--dark-page:%s;--dark-primary-text:%s;--light-primary-text:%s}',
		coletivo_get_dark_background(),
		coletivo_get_readable_color_on_dark( $primary ),
		coletivo_get_readable_color( $primary )
	) );
	if ( coletivo_has_scheme_toggle() ) {
		wp_enqueue_script( 'coletivo-scheme', get_template_directory_uri() . '/assets/js/color-scheme.js', array(), $version, array(
			'strategy'  => 'defer',
			'in_footer' => true,
		) );
	}
}
add_action( 'wp_enqueue_scripts', 'coletivo_dark_mode_scripts', 13 );

/**
 * Print the script that chooses the color scheme. The attributes keep it out
 * of the optimization of the cache plugins, that would show the page in the
 * light mode first.
 */
function coletivo_print_color_scheme_script() {
	if ( ! coletivo_has_dark_mode() ) {
		return;
	}
	// In the Customizer the option is always shown as it was chosen.
	$stored = coletivo_has_scheme_toggle() && ! is_customize_preview() ? 'try{s=localStorage.getItem("coletivo-scheme")}catch(e){}' : '';
	$script = '(function(d,m,s){' . $stored . 'function f(){d.classList.toggle("is-dark",s?"dark"===s:"dark"===m||("auto"===m&&q.matches))}'
		. 'var q=matchMedia("(prefers-color-scheme: dark)");f();q.addEventListener&&q.addEventListener("change",function(){d.dataset.scheme||f()});if(s)d.dataset.scheme=s;'
		. '})(document.documentElement,' . wp_json_encode( coletivo_get_color_scheme() ) . ',"");';
	wp_print_inline_script_tag( $script, array(
		'id'               => 'coletivo-color-scheme',
		'data-no-optimize' => '1',
		'data-no-defer'    => '1',
		'data-cfasync'     => 'false',
	) );
}
add_action( 'wp_head', 'coletivo_print_color_scheme_script', 1 );

/**
 * Print the button that changes the color scheme.
 */
function coletivo_scheme_toggle() {
	if ( ! coletivo_has_scheme_toggle() ) {
		return;
	}
	?>
	<button type="button" class="scheme-toggle" aria-pressed="false" aria-label="<?php esc_attr_e( 'Dark mode', 'coletivo' ); ?>" title="<?php esc_attr_e( 'Dark mode', 'coletivo' ); ?>"><i class="fa fa-moon" aria-hidden="true"></i><i class="fa fa-sun" aria-hidden="true"></i></button>
	<?php
}

/**
 * Keep the header as it was designed when it has its own colors.
 *
 * @param array $classes
 * @return array
 */
function coletivo_dark_mode_body_class( $classes ) {
	if ( ! coletivo_has_dark_mode() ) {
		return $classes;
	}
	foreach ( array( 'header_bg_color', 'menu_color', 'logo_text_color' ) as $option ) {
		if ( get_theme_mod( 'coletivo_' . $option ) ) {
			$classes[] = 'header-own-colors';
			break;
		}
	}
	return $classes;
}
add_filter( 'body_class', 'coletivo_dark_mode_body_class' );

/**
 * Mark the sections with their own background: they keep the dark texts.
 *
 * @param string $class
 * @param string $section
 * @return string
 */
function coletivo_dark_mode_section_class( $class, $section = '' ) {
	$style = coletivo_get_section_style( $section );
	return isset( $style['bg_color'] ) || isset( $style['bg_image'] ) ? $class . ' has-own-background' : $class;
}
add_filter( 'coletivo_section_class', 'coletivo_dark_mode_section_class', 10, 2 );

/**
 * Print the logo of the dark mode after the logo of the site.
 *
 * @param string $html
 * @return string
 */
function coletivo_dark_logo( $html ) {
	$logo = absint( get_theme_mod( 'coletivo_dark_logo' ) );
	if ( ! $html || ! $logo || ! coletivo_has_dark_mode() ) {
		return $html;
	}
	$image = wp_get_attachment_image( $logo, 'full', false, array(
		'class'   => 'custom-logo custom-logo-dark',
		'loading' => false,
		'alt'     => get_bloginfo( 'name', 'display' ),
	) );
	return $image ? str_replace( '</a>', $image . '</a>', $html ) : $html;
}
add_filter( 'get_custom_logo', 'coletivo_dark_logo' );

/**
 * Register the options.
 *
 * @param WP_Customize_Manager $wp_customize
 */
function coletivo_customize_register_dark_mode( $wp_customize ) {
	coletivo_customize_add_field( $wp_customize, 'coletivo_color_scheme', 'coletivo_global_settings', array(
		'type'            => 'select',
		'label'           => esc_html__( 'The site opens in the mode', 'coletivo' ),
		'description'     => esc_html__( 'The sections and blocks with a background color chosen by you do not change.', 'coletivo' ),
		'priority'        => 3,
		'active_callback' => 'coletivo_is_modern_style',
		'choices'         => coletivo_get_color_schemes(),
	), 'light', 'coletivo_sanitize_choice' );
	coletivo_customize_add_field( $wp_customize, 'coletivo_scheme_toggle', 'coletivo_global_settings', array(
		'type'            => 'checkbox',
		'label'           => esc_html__( 'Let the visitor change between light and dark', 'coletivo' ),
		'description'     => esc_html__( 'Shows a button in the header. The choice of the visitor is remembered.', 'coletivo' ),
		'priority'        => 3,
		'active_callback' => 'coletivo_is_modern_style',
	), '', 'coletivo_sanitize_checkbox' );
	$wp_customize->add_setting( 'coletivo_dark_logo', array(
		'default'           => 0,
		'sanitize_callback' => 'absint',
	) );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'coletivo_dark_logo', array(
		'label'           => esc_html__( 'Logo for the dark mode', 'coletivo' ),
		'description'     => esc_html__( 'Use it if your logo has dark letters.', 'coletivo' ),
		'section'         => 'title_tagline',
		'priority'        => 9,
		'mime_type'       => 'image',
		'active_callback' => 'coletivo_has_dark_mode',
	) ) );
}
add_action( 'customize_register', 'coletivo_customize_register_dark_mode', 20 );
