<?php
/**
 * Color palettes and variations of the Hero, cards and header.
 *
 * Every option starts in "default", that keeps the look of the style. The
 * stylesheet is only loaded when a variation is used.
 *
 * @package coletivo
 * @since 2.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the color palettes. All the colors can be read with white text.
 *
 * @return array Name, primary and secondary color of each palette.
 */
function coletivo_get_palettes() {
	return apply_filters( 'coletivo_palettes', array(
		'lagoon'   => array( esc_html__( 'Lagoon', 'coletivo' ), '#0b7285', '#10272e' ),
		'forest'   => array( esc_html__( 'Forest', 'coletivo' ), '#2b7a4b', '#13261b' ),
		'clay'     => array( esc_html__( 'Clay', 'coletivo' ), '#b5452c', '#2e1a12' ),
		'amber'    => array( esc_html__( 'Amber', 'coletivo' ), '#a85800', '#2a2114' ),
		'wine'     => array( esc_html__( 'Wine', 'coletivo' ), '#9b2c4e', '#2b1020' ),
		'flamingo' => array( esc_html__( 'Flamingo', 'coletivo' ), '#c2255c', '#1f1d3d' ),
		'night'    => array( esc_html__( 'Night', 'coletivo' ), '#4553c4', '#161a3a' ),
		'graphite' => array( esc_html__( 'Graphite', 'coletivo' ), '#3a3f45', '#17191c' ),
	) );
}

/**
 * Get the options of a variation.
 *
 * @param string $type "hero", "cards" or "header".
 * @return array
 */
function coletivo_get_variations( $type ) {
	$default = array( 'default' => esc_html__( 'Default of the style', 'coletivo' ) );
	switch ( $type ) {
		case 'hero':
			return $default + array(
				'left'   => esc_html__( 'Text on the left', 'coletivo' ),
				'center' => esc_html__( 'Text in the center', 'coletivo' ),
				'box'    => esc_html__( 'Text in a box', 'coletivo' ),
				'split'  => esc_html__( 'Photo on the side', 'coletivo' ),
				'color'  => esc_html__( 'Solid color, without photo', 'coletivo' ),
			);
		case 'cards':
			return $default + array(
				'border' => esc_html__( 'With border', 'coletivo' ),
				'shadow' => esc_html__( 'With shadow', 'coletivo' ),
				'filled' => esc_html__( 'With background color', 'coletivo' ),
				'plain'  => esc_html__( 'Without background', 'coletivo' ),
			);
		case 'header':
			return $default + array(
				'left'   => esc_html__( 'Menu beside the logo', 'coletivo' ),
				'center' => esc_html__( 'Logo in the center, menu below', 'coletivo' ),
			);
	}
	return $default;
}

/**
 * Get the variation in use.
 *
 * @param string $type "hero", "cards" or "header".
 * @return string
 */
function coletivo_get_variation( $type ) {
	$value = get_theme_mod( 'coletivo_' . $type . '_variation', 'default' );
	if ( ! is_string( $value ) || ! array_key_exists( $value, coletivo_get_variations( $type ) ) ) {
		return 'default';
	}
	// The second layout of the Hero already has an image on the side.
	if ( 'hero' === $type && 'split' === $value && 2 === (int) get_theme_mod( 'coletivo_hero_layout', 1 ) ) {
		return 'default';
	}
	return $value;
}

/**
 * Check if the site uses any variation, also in the copies of the Hero and in
 * the pages with their own sections.
 *
 * @return bool
 */
function coletivo_has_variations() {
	if ( coletivo_get_header_button() || 'default' !== coletivo_get_variation( 'cards' ) || 'default' !== coletivo_get_variation( 'header' ) || 'default' !== coletivo_get_variation( 'hero' ) ) {
		return true;
	}
	foreach ( (array) get_theme_mods() as $name => $value ) {
		if ( 0 === strpos( (string) $name, 'coletivo_hero_variation' ) && 'default' !== $value ) {
			return true;
		}
	}
	return false;
}

/**
 * Load the stylesheet of the variations.
 */
function coletivo_variations_scripts() {
	if ( ! coletivo_has_variations() ) {
		return;
	}
	$modern    = coletivo_is_modern_style();
	$primary   = coletivo_get_color_mod( 'coletivo_primary_color', $modern ? '#0b7285' : '#03c4eb' );
	$secondary = coletivo_get_secondary_color();
	$dark      = '#10181b';
	$css       = sprintf(
		':root{--coletivo-primary:%s;--coletivo-on-primary:%s;--coletivo-secondary:%s;--coletivo-on-secondary:%s;--coletivo-light:%s}',
		$primary,
		// The buttons of the Classic style are always white.
		$modern && coletivo_get_luminance( $primary ) > 0.3 ? $dark : '#ffffff',
		$secondary,
		coletivo_get_luminance( $secondary ) > 0.3 ? $dark : '#ffffff',
		coletivo_get_light_color()
	);
	wp_enqueue_style( 'coletivo-variations', get_template_directory_uri() . '/assets/css/variations.css', array( $modern ? 'coletivo-modern' : 'coletivo-style' ), wp_get_theme( get_template() )->get( 'Version' ) );
	wp_add_inline_style( 'coletivo-variations', $css );
}
add_action( 'wp_enqueue_scripts', 'coletivo_variations_scripts', 12 );

/**
 * Add the classes of the cards and of the header to the body.
 *
 * @param array $classes
 * @return array
 */
function coletivo_variations_body_class( $classes ) {
	foreach ( array( 'cards', 'header' ) as $type ) {
		$value = coletivo_get_variation( $type );
		if ( 'default' !== $value ) {
			$classes[] = $type . '-variation-' . $value;
		}
	}
	return $classes;
}
add_filter( 'body_class', 'coletivo_variations_body_class' );

/**
 * Open or close the box of an item. The items are columns, so the background
 * needs an element inside them. Nothing is printed without a variation.
 *
 * @param bool $open
 */
function coletivo_card_box( $open = true ) {
	if ( 'default' !== coletivo_get_variation( 'cards' ) ) {
		echo $open ? '<div class="card-box">' : '</div>';
	}
}

/**
 * Get the button of the header.
 *
 * @return array Empty when it is not used.
 */
function coletivo_get_header_button() {
	$text = trim( (string) get_theme_mod( 'coletivo_header_button_text' ) );
	$link = trim( (string) get_theme_mod( 'coletivo_header_button_link' ) );
	if ( '' === $text || '' === $link ) {
		return array();
	}
	// The sections are in the front page.
	if ( '#' === $link[0] && strlen( $link ) > 1 && ! is_front_page() ) {
		$link = home_url( '/' . $link );
	}
	return array(
		'text' => $text,
		'link' => $link,
	);
}

/**
 * Print the button of the header. In small screens it is the last item of the
 * menu.
 *
 * @param bool $in_menu
 */
function coletivo_header_button( $in_menu = false ) {
	$button = coletivo_get_header_button();
	if ( ! $button ) {
		return;
	}
	$link = '<a class="%s" href="' . esc_url( $button['link'] ) . '">' . esc_html( $button['text'] ) . '</a>';
	if ( $in_menu ) {
		echo '<li class="menu-item header-button-item">' . sprintf( $link, 'header-button-link' ) . '</li>';
	} else {
		echo sprintf( $link, 'btn btn-theme-primary header-button' );
	}
}

/**
 * Register the options.
 *
 * @param WP_Customize_Manager $wp_customize
 */
function coletivo_customize_register_variations( $wp_customize ) {
	require_once get_template_directory() . '/inc/customizer/palettes-control.php';
	$wp_customize->add_control( new Coletivo_Palettes_Control( $wp_customize, 'coletivo_palettes', array(
		'label'       => esc_html__( 'Color palettes', 'coletivo' ),
		'description' => esc_html__( 'Choose one to fill in the colors below. You can still change them.', 'coletivo' ),
		'section'     => 'coletivo_global_settings',
		'priority'    => 0,
		'settings'    => array(),
	) ) );
	coletivo_customize_add_field( $wp_customize, 'coletivo_cards_variation', 'coletivo_global_settings', array(
		'type'        => 'select',
		'label'       => esc_html__( 'Cards', 'coletivo' ),
		'description' => esc_html__( 'Features, Services, Team and the posts shown as cards.', 'coletivo' ),
		'priority'    => 4,
		'choices'     => coletivo_get_variations( 'cards' ),
	), 'default', 'coletivo_sanitize_choice' );
	coletivo_customize_add_field( $wp_customize, 'coletivo_header_variation', 'coletivo_header_settings', array(
		'type'        => 'select',
		'label'       => esc_html__( 'Layout', 'coletivo' ),
		'description' => esc_html__( 'For computers. The menu of the small screens is the same.', 'coletivo' ),
		'priority'    => 1,
		'choices'     => coletivo_get_variations( 'header' ),
	), 'default', 'coletivo_sanitize_choice' );
	coletivo_customize_add_field( $wp_customize, 'coletivo_header_button_text', 'coletivo_header_settings', array(
		'label'       => esc_html__( 'Button text', 'coletivo' ),
		'description' => esc_html__( 'A button at the end of the menu. Leave it empty to hide the button.', 'coletivo' ),
		'priority'    => 2,
	) );
	coletivo_customize_add_field( $wp_customize, 'coletivo_header_button_link', 'coletivo_header_settings', array(
		'label'       => esc_html__( 'Button link', 'coletivo' ),
		'description' => esc_html__( 'A page or a section, e.g. #contact', 'coletivo' ),
		'priority'    => 3,
	), '', 'esc_url_raw' );
	coletivo_customize_add_field( $wp_customize, 'coletivo_hero_variation', 'coletivo_hero_content_layout1', array(
		'type'        => 'select',
		'label'       => esc_html__( 'Look', 'coletivo' ),
		'description' => esc_html__( 'The photo on the side works in the Layout 1.', 'coletivo' ),
		'priority'    => 1,
		'choices'     => coletivo_get_variations( 'hero' ),
	), 'default', 'coletivo_sanitize_choice' );
}
add_action( 'customize_register', 'coletivo_customize_register_variations', 20 );
