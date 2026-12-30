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
	return 1 == get_theme_mod( 'coletivo_block_mode' ) || coletivo_is_block_mode_preview();
}

/**
 * Check if an administrator is trying the block mode. Only they see it.
 *
 * @return bool
 */
function coletivo_is_block_mode_preview() {
	static $preview = null;
	if ( null === $preview ) {
		$nonce   = ! is_admin() && isset( $_GET['coletivo_block_preview'] ) && is_string( $_GET['coletivo_block_preview'] ) ? sanitize_key( $_GET['coletivo_block_preview'] ) : '';
		$preview = $nonce && wp_verify_nonce( $nonce, 'coletivo_block_preview' ) && current_user_can( 'edit_theme_options' );
	}
	return $preview;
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

/**
 * Check if the page is made with a block template. In the block mode the
 * templates made in PHP, e.g. Frontpage, still work.
 *
 * @return bool
 */
function coletivo_is_block_template() {
	return coletivo_is_block_mode() && ! empty( $GLOBALS['_wp_current_template_content'] );
}

/**
 * Get a color of the palette of the Site Editor.
 *
 * @param string $slug
 * @return string Color with 6 digits, or an empty string.
 */
function coletivo_get_palette_color( $slug ) {
	$palette = wp_get_global_settings( array( 'color', 'palette' ) );
	foreach ( array( 'custom', 'theme' ) as $origin ) {
		foreach ( isset( $palette[ $origin ] ) ? (array) $palette[ $origin ] : array() as $color ) {
			if ( isset( $color['slug'], $color['color'] ) && $slug === $color['slug'] && preg_match( '/^#[0-9a-f]{6}$/i', $color['color'] ) ) {
				return $color['color'];
			}
		}
	}
	return '';
}

/**
 * Start the block mode with the colors and the fonts chosen in the Customizer.
 * What is chosen in the Site Editor comes after and wins.
 *
 * @param WP_Theme_JSON_Data $theme_json
 * @return WP_Theme_JSON_Data
 */
function coletivo_block_mode_theme_json( $theme_json ) {
	$mods = get_theme_mods();
	if ( ! coletivo_is_block_mode() || ! is_array( $mods ) ) {
		return $theme_json;
	}
	$data = $theme_json->get_data();
	$new  = array();
	if ( ! empty( $mods['coletivo_primary_color'] ) || ! empty( $mods['coletivo_secondary_color'] ) ) {
		// The texts of the buttons are white.
		$primary = coletivo_get_readable_color( coletivo_get_customizer_color( 'coletivo_primary_color', '#0b7285' ) );
		$colors  = array(
			'primary'   => $primary,
			'secondary' => coletivo_get_readable_color( coletivo_get_customizer_color( 'coletivo_secondary_color', '#10272e' ) ),
			'light'     => coletivo_get_tint( $primary ),
		);
		$palette = isset( $data['settings']['color']['palette']['theme'] ) ? $data['settings']['color']['palette']['theme'] : array();
		foreach ( $palette as $i => $color ) {
			if ( isset( $colors[ $color['slug'] ] ) ) {
				$palette[ $i ]['color'] = $colors[ $color['slug'] ];
			}
		}
		$new['color']['palette'] = $palette;
	}
	if ( isset( $mods['coletivo_modern_fonts'] ) && 'system' === $mods['coletivo_modern_fonts'] ) {
		$new['typography']['fontFamilies'] = array(
			array(
				'slug'       => 'title',
				'name'       => __( 'System', 'coletivo' ),
				'fontFamily' => 'system-ui, sans-serif',
			),
			array(
				'slug'       => 'text',
				'name'       => __( 'System', 'coletivo' ),
				'fontFamily' => 'system-ui, sans-serif',
			),
		);
	}
	return $new ? $theme_json->update_with( array(
		'version'  => 3,
		'settings' => $new,
	) ) : $theme_json;
}
add_filter( 'wp_theme_json_data_theme', 'coletivo_block_mode_theme_json' );

/**
 * Get the templates that exist in the two modes. In the classic mode the name
 * ends with ".php".
 *
 * @return array
 */
function coletivo_get_shared_templates() {
	return array( 'template-blocks', 'template-fullwidth', 'template-withsidebar' );
}

/**
 * Get the template of the page with the name of the mode in use, so the pages
 * do not need to be changed when the mode changes.
 *
 * @param mixed  $value
 * @param int    $post_id
 * @param string $key
 * @param bool   $single
 * @return mixed
 */
function coletivo_get_page_template_meta( $value, $post_id, $key, $single ) {
	if ( '_wp_page_template' !== $key || null !== $value ) {
		return $value;
	}
	remove_filter( 'get_post_metadata', 'coletivo_get_page_template_meta', 10 );
	$template = get_metadata( 'post', $post_id, $key, true );
	add_filter( 'get_post_metadata', 'coletivo_get_page_template_meta', 10, 4 );
	if ( ! is_string( $template ) || ! in_array( basename( $template, '.php' ), coletivo_get_shared_templates(), true ) ) {
		return $value;
	}
	$template = basename( $template, '.php' ) . ( coletivo_is_block_mode() ? '' : '.php' );
	return $single ? $template : array( $template );
}
add_filter( 'get_post_metadata', 'coletivo_get_page_template_meta', 10, 4 );

/**
 * In the block mode, do not offer the PHP templates that have a block one.
 *
 * @param array $templates
 * @return array
 */
function coletivo_block_mode_page_templates( $templates ) {
	if ( coletivo_is_block_mode() ) {
		foreach ( coletivo_get_shared_templates() as $name ) {
			unset( $templates[ $name . '.php' ] );
		}
	}
	return $templates;
}
add_filter( 'theme_page_templates', 'coletivo_block_mode_page_templates' );

/**
 * Load the styles of the block mode. The block templates do not need the ones
 * of the classic mode, nor its scripts.
 */
function coletivo_block_mode_scripts() {
	if ( ! coletivo_is_block_mode() ) {
		return;
	}
	$version = wp_get_theme( get_template() )->get( 'Version' );
	$uri     = get_template_directory_uri() . '/assets/';
	if ( ! coletivo_is_block_template() ) {
		wp_enqueue_style( 'coletivo-block-theme', $uri . 'css/block-theme.css', array( 'coletivo-modern' ), $version );
		return;
	}
	wp_enqueue_style( 'coletivo-modern-blocks', $uri . 'css/modern-blocks.css', array(), $version );
	wp_enqueue_style( 'coletivo-block-theme', $uri . 'css/block-theme.css', array( 'coletivo-modern-blocks' ), $version );
	wp_add_inline_style( 'coletivo-block-theme', coletivo_get_modern_variables() );
	if ( is_child_theme() ) {
		wp_enqueue_style( 'coletivo-style-child', get_stylesheet_uri(), array( 'coletivo-block-theme' ), wp_get_theme()->get( 'Version' ) );
	}
	wp_enqueue_script( 'coletivo-accessibility', $uri . 'js/accessibility.js', array(), $version, array(
		'in_footer' => true,
		'strategy'  => 'defer',
	) );
	wp_localize_script( 'coletivo-accessibility', 'coletivo_accessibility', array( 'new_tab' => __( 'opens in a new tab', 'coletivo' ) ) );
}
add_action( 'wp_enqueue_scripts', 'coletivo_block_mode_scripts', 11 );

/**
 * Do not load the styles and the scripts of the classic mode in the block
 * templates.
 */
function coletivo_block_mode_remove_scripts() {
	if ( ! coletivo_is_block_template() ) {
		return;
	}
	remove_action( 'wp_enqueue_scripts', 'coletivo_scripts' );
	remove_action( 'wp_enqueue_scripts', 'coletivo_modern_style_scripts', 11 );
	remove_action( 'wp_enqueue_scripts', 'coletivo_variations_scripts', 12 );
	remove_action( 'wp_enqueue_scripts', 'coletivo_accessibility_scripts', 30 );
	remove_action( 'wp_enqueue_scripts', 'coletivo_custom_inline_style', 100 );
}
add_action( 'wp_enqueue_scripts', 'coletivo_block_mode_remove_scripts', 0 );

/**
 * Use the same styles in the Site Editor.
 */
function coletivo_block_mode_editor_style() {
	if ( coletivo_is_block_mode() ) {
		remove_editor_styles();
		add_theme_support( 'editor-styles' );
		add_editor_style( array( 'assets/css/modern-blocks.css', 'assets/css/modern-editor.css', 'assets/css/block-theme.css' ) );
	}
}
add_action( 'after_setup_theme', 'coletivo_block_mode_editor_style', 21 );

/**
 * Print the header or the footer of the Site Editor in the PHP templates.
 *
 * @param string $name  "header" or "footer".
 * @param bool   $print False only prepares it: the blocks need to be ready
 *                      before wp_head(), to load their styles.
 * @return bool
 */
function coletivo_block_part( $name, $print = true ) {
	static $parts = array();
	if ( ! coletivo_is_block_mode() ) {
		return false;
	}
	if ( ! isset( $parts[ $name ] ) ) {
		$parts[ $name ] = do_blocks( '<!-- wp:template-part {"slug":"' . $name . '","tagName":"' . $name . '"} /-->' );
	}
	if ( $print ) {
		echo $parts[ $name ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Printed by the blocks.
	}
	return true;
}

/**
 * Hide the title of the pages with the option "Hide Page Title". It is still
 * available to screen readers and search engines.
 *
 * @param string $content
 * @param array  $block
 * @return string
 */
function coletivo_block_mode_hide_title( $content, $block ) {
	if ( empty( $block['attrs']['className'] ) || 'page-band' !== $block['attrs']['className'] || ! is_page() || ! coletivo_is_title_hidden( get_queried_object_id() ) ) {
		return $content;
	}
	return '<h1 class="screen-reader-text">' . get_the_title( get_queried_object_id() ) . '</h1>';
}
add_filter( 'render_block_core/group', 'coletivo_block_mode_hide_title', 10, 2 );

/**
 * The Blocks template has no title. Add a main heading for screen readers when
 * the content of the page does not have one.
 *
 * @param string $content
 * @return string
 */
function coletivo_block_mode_main_heading( $content ) {
	if ( ! coletivo_is_block_template() || ! is_page() || get_the_ID() !== get_queried_object_id() || 'template-blocks' !== get_page_template_slug() || '' === coletivo_main_heading_level( $content ) ) {
		return $content;
	}
	return '<h1 class="screen-reader-text">' . get_the_title() . '</h1>' . $content;
}
add_filter( 'render_block_core/post-content', 'coletivo_block_mode_main_heading' );

/**
 * Without comments there is no title above the one of the form.
 *
 * @param array $defaults
 * @return array
 */
function coletivo_block_comment_form_title( $defaults ) {
	if ( coletivo_is_block_template() && ! get_comments_number() ) {
		$defaults['title_reply_before'] = '<h2 id="reply-title" class="comment-reply-title has-large-font-size">';
		$defaults['title_reply_after']  = '</h2>';
	}
	return $defaults;
}
add_filter( 'comment_form_defaults', 'coletivo_block_comment_form_title' );

/**
 * Point the section links of the menu (e.g. "#contact") to the front page when
 * they are clicked from any other page.
 *
 * @param array $block
 * @return array
 */
function coletivo_block_menu_section_links( $block ) {
	if ( in_array( $block['blockName'], array( 'core/navigation-link', 'core/navigation-submenu' ), true ) && ! is_front_page() && isset( $block['attrs']['url'] ) && preg_match( '/^#./', $block['attrs']['url'] ) ) {
		$block['attrs']['url'] = home_url( '/' . $block['attrs']['url'] );
	}
	return $block;
}
add_filter( 'render_block_data', 'coletivo_block_menu_section_links' );

/**
 * Register the block with the button of the dark mode.
 */
function coletivo_register_scheme_toggle_block() {
	register_block_type( 'coletivo/scheme-toggle', array(
		'api_version'     => 3,
		'title'           => __( 'Dark mode button', 'coletivo' ),
		'category'        => 'theme',
		'supports'        => array(
			'html'     => false,
			'multiple' => false,
		),
		'render_callback' => 'coletivo_render_scheme_toggle',
	) );
}
add_action( 'init', 'coletivo_register_scheme_toggle_block' );

/**
 * Get the button of the dark mode. Its icons do not need the icon font.
 *
 * @return string
 */
function coletivo_get_scheme_toggle_html() {
	$label = esc_attr__( 'Dark mode', 'coletivo' );
	$icon  = '<svg class="%s" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%s</svg>';
	return '<button type="button" class="scheme-toggle" aria-pressed="false" aria-label="' . $label . '" title="' . $label . '">'
		. sprintf( $icon, 'fa-moon', '<path d="M20 14.5A8.5 8.5 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5z"/>' )
		. sprintf( $icon, 'fa-sun', '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>' )
		. '</button>';
}

/**
 * Print the button of the dark mode, when the option is on.
 *
 * @return string
 */
function coletivo_render_scheme_toggle() {
	return coletivo_has_scheme_toggle() ? coletivo_get_scheme_toggle_html() : '';
}

/**
 * Load the block of the dark mode in the editors.
 */
function coletivo_scheme_toggle_block_assets() {
	if ( ! coletivo_is_block_mode() ) {
		return;
	}
	wp_enqueue_script( 'coletivo-scheme-toggle-block', get_template_directory_uri() . '/assets/js/scheme-toggle-block.js', array( 'wp-blocks', 'wp-element', 'wp-block-editor' ), wp_get_theme( get_template() )->get( 'Version' ), true );
	wp_localize_script( 'coletivo-scheme-toggle-block', 'coletivoSchemeToggle', array(
		'title'       => __( 'Dark mode button', 'coletivo' ),
		'description' => __( 'It is shown when the button of the dark mode is on in the Customizer, in Theme Options.', 'coletivo' ),
		'button'      => str_replace( '<button type="button"', '<button type="button" disabled', coletivo_get_scheme_toggle_html() ),
		'active'      => coletivo_has_scheme_toggle() ? '1' : '',
	) );
}
add_action( 'enqueue_block_editor_assets', 'coletivo_scheme_toggle_block_assets' );

/**
 * Remove from the Customizer what is chosen in the Site Editor. The panels of
 * the sections are still shown in the pages with the Frontpage template.
 *
 * @param WP_Customize_Manager $wp_customize
 */
function coletivo_block_mode_customizer( $wp_customize ) {
	if ( ! coletivo_is_block_mode() ) {
		return;
	}
	foreach ( array( 'coletivo_header_settings', 'coletivo_footer_settings', 'coletivo_blog_page' ) as $section ) {
		$wp_customize->remove_section( $section );
	}
	foreach ( $wp_customize->controls() as $control ) {
		if ( in_array( $control->section, array( 'coletivo_header_settings', 'coletivo_footer_settings', 'coletivo_blog_page' ), true ) ) {
			$wp_customize->remove_control( $control->id );
		}
	}
	foreach ( array( 'coletivo_style', 'coletivo_palettes', 'coletivo_primary_color', 'coletivo_secondary_color', 'coletivo_modern_fonts', 'coletivo_header_transparent' ) as $control ) {
		$wp_customize->remove_control( $control );
	}
}
add_action( 'customize_register', 'coletivo_block_mode_customizer', 1000 );

/**
 * Change the mode of the site.
 *
 * @param bool $on
 */
function coletivo_set_block_mode( $on ) {
	if ( $on ) {
		set_theme_mod( 'coletivo_block_mode', 1 );
		// The Site Editor reads the logo from the options.
		if ( get_theme_mod( 'custom_logo' ) && ! get_option( 'site_logo' ) ) {
			update_option( 'site_logo', (int) get_theme_mod( 'custom_logo' ) );
		}
	} else {
		remove_theme_mod( 'coletivo_block_mode' );
	}
	wp_get_theme()->cache_delete();
	wp_clean_theme_json_cache();
}

/**
 * Change the mode of the site from the dashboard of the theme.
 */
function coletivo_handle_block_mode() {
	check_admin_referer( 'coletivo_block_mode' );
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to change the theme.', 'coletivo' ), 403 );
	}
	coletivo_set_block_mode( ! empty( $_POST['coletivo_block_mode'] ) );
	wp_safe_redirect( admin_url( 'themes.php?page=ft_coletivo' ) );
	exit;
}
add_action( 'admin_post_coletivo_block_mode', 'coletivo_handle_block_mode' );

/**
 * Print the options of the mode in the dashboard of the theme.
 */
function coletivo_block_mode_box() {
	$on = coletivo_is_block_mode();
	?>
	<div class="theme_link">
		<h3><?php esc_html_e( 'Site Editor', 'coletivo' ); ?></h3>
		<?php if ( $on ) : ?>
			<p class="about"><?php esc_html_e( 'The header, the footer and the templates are changed in the Site Editor. The sections of the front page, the dark mode and the accessibility are still in the Customizer.', 'coletivo' ); ?></p>
		<?php else : ?>
			<p class="about"><?php esc_html_e( 'Change the header, the footer and the templates with blocks. The colors, the logo and the menu of the site are kept, and also the sections of the front page. The widgets are shown as blocks. You can go back at any time.', 'coletivo' ); ?></p>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="coletivo_block_mode">
			<?php wp_nonce_field( 'coletivo_block_mode' ); ?>
			<p>
				<?php if ( $on ) : ?>
					<a class="button button-primary" href="<?php echo esc_url( admin_url( 'site-editor.php' ) ); ?>"><?php esc_html_e( 'Open the Site Editor', 'coletivo' ); ?></a>
					<button type="submit" class="button button-secondary"><?php esc_html_e( 'Go back to the Customizer', 'coletivo' ); ?></button>
				<?php else : ?>
					<button type="submit" class="button button-primary" name="coletivo_block_mode" value="1"><?php esc_html_e( 'Turn on', 'coletivo' ); ?></button>
					<a class="button button-secondary" target="_blank" href="<?php echo esc_url( add_query_arg( 'coletivo_block_preview', wp_create_nonce( 'coletivo_block_preview' ), home_url( '/' ) ) ); ?>"><?php esc_html_e( 'See how it looks', 'coletivo' ); ?></a>
				<?php endif; ?>
			</p>
		</form>
	</div>
	<?php
}
