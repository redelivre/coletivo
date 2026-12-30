<?php
/**
 * Customizer: sanitize and conditional functions.
 *
 * @package coletivo
 * @since 2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function coletivo_sanitize_file_url( $file_url ) {
	$output = '';
	$filetype = wp_check_filetype( $file_url );
	if ( $filetype["ext"] ) {
		$output = esc_url( $file_url );
	}
	return $output;
}

/**
 * Conditional to show more hero settings
 *
 * @param $control
 * @return bool
 */
function coletivo_hero_fullscreen_callback ( $control ) {
	if ( $control->manager->get_setting( 'coletivo_hero_fullscreen' . strstr( $control->id, '__' ) )->value() == '' ) {
        return true;
    } else {
        return false;
    }
}


/**
 * Show the developer fields only when the credit is enabled.
 *
 * @since 1.9.3
 *
 * @param WP_Customize_Control $control
 * @return bool
 */
function coletivo_is_footer_dev_enabled( $control ) {
	return 1 == $control->manager->get_setting( 'coletivo_footer_dev_show' )->value();
}

function coletivo_sanitize_number( $input ) {
    return is_numeric( $input ) ? $input + 0 : '';
}

function coletivo_sanitize_hex_color( $color ) {
	if ( $color === '' ) {
		return '';
	}
	if ( preg_match('|^#([A-Fa-f0-9]{3}){1,2}$|', $color ) ) {
		return $color;
	}
	return null;
}

function coletivo_sanitize_checkbox( $input ) {
    if ( $input == 1 ) {
		return 1;
    } else {
		return 0;
    }
}

function coletivo_sanitize_text( $string ) {
	return wp_kses_post( balanceTags( $string ) );
}

function coletivo_sanitize_html_input( $string ) {
	return wp_kses_post( $string );
}

/**
 * Keep only the valid e-mails, one per line.
 *
 * @since 2.0
 *
 * @param string $value
 * @return string
 */
function coletivo_sanitize_emails( $value ) {
	return implode( "\n", array_filter( array_map( 'sanitize_email', preg_split( '/[\s,;]+/', (string) $value ) ) ) );
}

/**
 * Sanitize the width of the logo.
 *
 * @since 3.1
 * @param mixed $value
 * @return int|string
 */
function coletivo_sanitize_logo_width( $value ) {
	$value = absint( $value );
	return $value ? min( 600, max( 40, $value ) ) : '';
}
