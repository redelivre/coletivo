<?php
/**
 * Copies of sections and pages with their own sections.
 *
 * Every section reads its options with get_theme_mod(), e.g. the title of the
 * Features section is "coletivo_features_title". A copy or a page keeps its
 * options under the same name with a suffix:
 *
 * - coletivo_features_title__2      second Features section
 * - coletivo_features_title__p12    Features section of the page 12
 * - coletivo_features_title__p12_2  second Features section of the page 12
 *
 * While one of these sections is printed, the options with suffix replace the
 * original ones, so the templates of the sections do not change. Options that
 * were never changed keep following the original section.
 *
 * @package coletivo
 * @since 2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Split the name used in the order of the sections, e.g. "features__2".
 *
 * @param string $section
 * @return array Type of the section and number of the copy, 0 for the original.
 */
function coletivo_parse_section( $section ) {
	if ( preg_match( '/^(.+)__(\d+)$/', $section, $match ) ) {
		return array( $match[1], (int) $match[2] );
	}
	return array( $section, 0 );
}

/**
 * Get the pages with their own sections.
 *
 * @return array
 */
function coletivo_get_pages_with_sections() {
	return array_filter( array_map( 'absint', (array) get_option( 'coletivo_pages_with_sections', array() ) ) );
}

/**
 * Get the page being displayed, if it has its own sections.
 *
 * @return int 0 when the page uses the shared sections.
 */
function coletivo_get_sections_page() {
	if ( ! did_action( 'wp' ) || ! is_page_template( 'template-frontpage.php' ) ) {
		return 0;
	}
	$page = get_queried_object_id();
	return in_array( $page, coletivo_get_pages_with_sections(), true ) ? $page : 0;
}

/**
 * Get the suffix of the options of a section.
 *
 * @param int $copy
 * @param int $page
 * @return string
 */
function coletivo_get_section_suffix( $copy, $page ) {
	if ( $page ) {
		return '__p' . $page . ( $copy ? '_' . $copy : '' );
	}
	return $copy ? '__' . $copy : '';
}

/**
 * Get the unique name of a section, e.g. "features__p12_2".
 *
 * @param string $section
 * @param int    $page
 * @return string
 */
function coletivo_get_section_key( $section, $page ) {
	list( $type, $copy ) = coletivo_parse_section( $section );
	return $type . coletivo_get_section_suffix( $copy, $page );
}

/**
 * Get the suffixes where the options of a section are searched, in order.
 *
 * @param int $copy
 * @param int $page
 * @return array Without the original option, that has no suffix.
 */
function coletivo_get_section_suffixes( $copy, $page ) {
	$suffixes = array();
	if ( $page && $copy ) {
		$suffixes[] = coletivo_get_section_suffix( $copy, $page );
	}
	if ( $copy ) {
		$suffixes[] = coletivo_get_section_suffix( $copy, 0 );
	}
	if ( $page ) {
		$suffixes[] = coletivo_get_section_suffix( 0, $page );
	}
	return $suffixes;
}

/**
 * Get an option of a copy or of a page.
 *
 * @param string $name     Name of the original option.
 * @param array  $suffixes
 * @param mixed  $original Value of the original option.
 * @param int    $copy     Number of the copy.
 * @return mixed
 */
function coletivo_get_suffixed_mod( $name, $suffixes, $original, $copy ) {
	$is_disable = '_disable' === substr( $name, -8 ) && 'coletivo_contact_cf7_disable' !== $name;
	$is_id      = '_id' === substr( $name, -3 );
	$missing    = new stdClass();
	foreach ( $suffixes as $suffix ) {
		// A copy does not follow the page or the original here, see below.
		if ( $copy && ( $is_disable || $is_id ) && substr( $suffix, -strlen( '_' . $copy ) ) !== '_' . $copy ) {
			continue;
		}
		$value = get_theme_mod( $name . $suffix, $missing );
		if ( $missing !== $value ) {
			return $value;
		}
		if ( 'coletivo_contact_profiles' === $name ) {
			// A copy can still have the separate fields used before the list.
			$old = coletivo_get_old_contact_profiles( $suffix );
			if ( null !== $old ) {
				return $old;
			}
		}
	}
	if ( $copy && $is_disable ) {
		return 0;
	}
	if ( $copy && $is_id && $original ) {
		return $original . '-' . $copy;
	}
	return $original;
}

/**
 * Print a section, using the options of its copy and page.
 *
 * @param string $section Name used in the order, e.g. "features__2".
 * @param int    $page    Page with its own sections or 0.
 */
function coletivo_render_section( $section, $page = 0 ) {
	coletivo_with_section( $section, $page, function( $type ) {
		get_template_part( 'section-parts/section', $type );
	} );
}

/**
 * Run a function while the options of a copy and page replace the original.
 *
 * @since 3.0
 *
 * @param string   $section  Name used in the order, e.g. "features__2".
 * @param int      $page     Page with its own sections or 0.
 * @param callable $callback Receives the type of the section.
 * @return mixed Result of the function.
 */
function coletivo_with_section( $section, $page, $callback ) {
	list( $type, $copy ) = coletivo_parse_section( $section );
	$suffixes = coletivo_get_section_suffixes( $copy, $page );
	$filters  = array();
	foreach ( coletivo_get_suffixed_names( $type, $suffixes ) as $name ) {
		$filters[ $name ] = function( $value ) use ( $name, $suffixes, $copy ) {
			return coletivo_get_suffixed_mod( $name, $suffixes, $value, $copy );
		};
		// After the Customizer, that filters the original option in the preview.
		add_filter( 'theme_mod_' . $name, $filters[ $name ], PHP_INT_MAX );
	}
	$previous = isset( $GLOBALS['coletivo_section_suffix'] ) ? $GLOBALS['coletivo_section_suffix'] : '';
	$GLOBALS['coletivo_section_suffix'] = coletivo_get_section_suffix( $copy, $page );

	$result = $callback( $type );

	$GLOBALS['coletivo_section_suffix'] = $previous;
	foreach ( $filters as $name => $filter ) {
		remove_filter( 'theme_mod_' . $name, $filter, PHP_INT_MAX );
	}
	return $result;
}

/**
 * Get the suffix of the section being printed.
 *
 * @return string
 */
function coletivo_get_current_section_suffix() {
	return isset( $GLOBALS['coletivo_section_suffix'] ) ? $GLOBALS['coletivo_section_suffix'] : '';
}

/**
 * Get the names of the options that exist with some of the suffixes.
 *
 * @param string $type
 * @param array  $suffixes
 * @return array
 */
function coletivo_get_suffixed_names( $type, $suffixes ) {
	global $wp_customize;
	if ( ! $suffixes ) {
		return array();
	}
	$names = array( 'coletivo_' . $type . '_id', 'coletivo_' . $type . '_disable' );
	if ( 'contact' === $type ) {
		$names[] = 'coletivo_contact_profiles';
	}
	$ids   = array_keys( (array) get_theme_mods() );
	if ( is_customize_preview() ) {
		$ids = array_merge( $ids, array_keys( $wp_customize->settings() ) );
	}
	$pattern = '/^(coletivo_.+)(?:' . implode( '|', array_map( 'preg_quote', $suffixes ) ) . ')$/';
	foreach ( $ids as $id ) {
		if ( preg_match( $pattern, $id, $match ) ) {
			$names[] = $match[1];
		}
	}
	return array_diff( array_unique( $names ), array( 'coletivo_sections_order' ) );
}

/**
 * Get an option of a section outside of its template.
 *
 * @param string $name
 * @param string $section
 * @param int    $page
 * @param mixed  $default
 * @return mixed
 */
function coletivo_get_section_mod( $name, $section, $page, $default = false ) {
	list( , $copy ) = coletivo_parse_section( $section );
	return coletivo_get_suffixed_mod( $name, coletivo_get_section_suffixes( $copy, $page ), get_theme_mod( $name, $default ), $copy );
}

/**
 * Get the original and the copies of a type of section in an order.
 *
 * @param string $type
 * @param int    $page
 * @return array
 */
function coletivo_get_sections_of_type( $type, $page ) {
	return array_filter( coletivo_get_sections_order( $page ), function( $section ) use ( $type ) {
		list( $name ) = coletivo_parse_section( $section );
		return $name === $type;
	} );
}

/**
 * Get the suffixes of the Widgets sections that need their own areas.
 *
 * Areas with widgets are always listed: WordPress discards the widgets of areas
 * that no longer exist.
 *
 * @return array Suffix => name of the copy and page.
 */
function coletivo_get_widgets_suffixes() {
	$used     = array_keys( array_filter( (array) get_option( 'sidebars_widgets', array() ), 'is_array' ) );
	$suffixes = array();
	foreach ( array_merge( array( 0 ), coletivo_get_pages_with_sections() ) as $page ) {
		foreach ( coletivo_get_sections_of_type( 'widgets', $page ) as $section ) {
			list( , $copy ) = coletivo_parse_section( $section );
			$suffix = coletivo_get_section_suffix( $copy, $page );
			$active = ! $suffix || ! coletivo_get_section_mod( 'coletivo_widgets_disable', $section, $page, 1 );
			if ( $active || preg_grep( '/^section-widgets-\d' . $suffix . '$/', $used ) ) {
				$suffixes[ $suffix ] = trim( ( $page ? get_the_title( $page ) : '' ) . ( $copy ? ' (' . $copy . ')' : '' ) );
			}
		}
	}
	return $suffixes;
}

/**
 * Print the option in the page editor.
 *
 * @param WP_Post $post
 */
function coletivo_own_sections_field( $post ) {
	?>
	<p>
		<label>
			<input type="checkbox" name="coletivo_own_sections" value="1" <?php checked( in_array( $post->ID, coletivo_get_pages_with_sections(), true ) ); ?>>
			<?php esc_html_e( 'Use its own sections', 'coletivo' ); ?>
		</label>
	</p>
	<p class="description"><?php esc_html_e( 'For pages with the Frontpage template. The sections start as a copy of the shared ones and are edited in the Customizer, while the page is displayed.', 'coletivo' ); ?></p>
	<?php
}
add_action( 'coletivo_page_options', 'coletivo_own_sections_field' );

/**
 * Save the option of the page editor.
 *
 * The options of the sections are kept when it is turned off.
 *
 * @param int $post_id
 */
function coletivo_save_own_sections( $post_id ) {
	// Nonce and permission checked by coletivo_save_page_options().
	$pages = array_diff( coletivo_get_pages_with_sections(), array( $post_id ) );
	if ( ! empty( $_POST['coletivo_own_sections'] ) ) {
		$pages[] = $post_id;
	}
	update_option( 'coletivo_pages_with_sections', array_values( $pages ) );
}
add_action( 'coletivo_save_page_options', 'coletivo_save_own_sections' );

/**
 * Forget the sections of a deleted page.
 *
 * @param int $post_id
 */
function coletivo_delete_own_sections( $post_id ) {
	$pages = coletivo_get_pages_with_sections();
	if ( in_array( $post_id, $pages, true ) ) {
		update_option( 'coletivo_pages_with_sections', array_values( array_diff( $pages, array( $post_id ) ) ) );
		coletivo_remove_suffixed_mods( '/^coletivo_.+__p' . $post_id . '(_\d+)?$/' );
	}
}
add_action( 'deleted_post', 'coletivo_delete_own_sections' );

/**
 * Remove the options whose names match a pattern.
 *
 * @param string $pattern
 */
function coletivo_remove_suffixed_mods( $pattern ) {
	foreach ( preg_grep( $pattern, array_keys( (array) get_theme_mods() ) ) as $name ) {
		remove_theme_mod( $name );
	}
}
