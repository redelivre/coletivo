<?php
/**
 * The two modes of the theme.
 *
 * In the classic mode the site is made in the Customizer. In the block mode it
 * is made in the Site Editor, with theme.json and the block templates. WordPress
 * chooses the mode by looking for those files, so they are hidden from it while
 * the block mode is off, and the sites that already use the theme do not change.
 *
 * @package coletivo
 * @since 3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Check if the site uses the block mode.
 *
 * @return bool
 */
function coletivo_is_block_mode() {
	return 1 == get_theme_mod( 'coletivo_block_mode' );
}

/**
 * Hide the files of the block mode while it is off. Files of a child theme are
 * never hidden.
 *
 * @param string $path
 * @param string $file
 * @return string
 */
function coletivo_hide_block_theme_files( $path, $file ) {
	if ( ! in_array( $file, array( 'theme.json', 'templates/index.html' ), true ) || coletivo_is_block_mode() ) {
		return $path;
	}
	return 0 === strpos( $path, get_template_directory() . '/' ) ? '' : $path;
}
add_filter( 'theme_file_path', 'coletivo_hide_block_theme_files', 10, 2 );

// A plugin may have asked for the theme before the filter: forget the answer.
wp_get_theme()->cache_delete();
