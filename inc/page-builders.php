<?php
/**
 * Compatibility with page builders: Elementor, Beaver Builder, SiteOrigin Page
 * Builder and others.
 *
 * @package coletivo
 * @since 2.3
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tell the builders what the theme supports.
 */
function coletivo_page_builders_support() {
	// Beaver Themer.
	add_theme_support( 'fl-theme-builder-headers' );
	add_theme_support( 'fl-theme-builder-footers' );
}
add_action( 'after_setup_theme', 'coletivo_page_builders_support' );

/**
 * Register the header and the footer in the theme builder of Elementor Pro.
 *
 * @param \ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $manager
 */
function coletivo_elementor_locations( $manager ) {
	$manager->register_location( 'header' );
	$manager->register_location( 'footer' );
}
add_action( 'elementor/theme/register_locations', 'coletivo_elementor_locations' );

/**
 * Print the header or the footer made in a builder, if there is one.
 *
 * @param string $location "header" or "footer".
 * @return bool True when it was printed, so the theme must not print its own.
 */
function coletivo_builder_location( $location ) {
	if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( $location ) ) {
		return true;
	}
	$ids    = array( 'FLThemeBuilderLayoutData', 'get_current_page_' . $location . '_ids' );
	$render = array( 'FLThemeBuilderLayoutRenderer', 'render_' . $location );
	if ( is_callable( $ids ) && is_callable( $render ) && call_user_func( $ids ) ) {
		call_user_func( $render );
		return true;
	}
	/**
	 * Filter used by other builders: print the header or the footer and return
	 * true to replace the one of the theme.
	 *
	 * @param bool   $printed
	 * @param string $location
	 */
	return (bool) apply_filters( 'coletivo_builder_location', false, $location );
}

/**
 * Use the header or the footer made in a builder in the block templates too.
 *
 * @since 3.0
 * @param string|null $content
 * @param array       $block
 * @return string|null
 */
function coletivo_builder_block_part( $content, $block ) {
	if ( null !== $content || 'core/template-part' !== $block['blockName'] || ! coletivo_is_block_template() ) {
		return $content;
	}
	$location = isset( $block['attrs']['tagName'] ) ? $block['attrs']['tagName'] : '';
	if ( ! in_array( $location, array( 'header', 'footer' ), true ) ) {
		return $content;
	}
	ob_start();
	$printed = coletivo_builder_location( $location );
	$html    = ob_get_clean();
	return $printed ? $html : $content;
}
add_filter( 'pre_render_block', 'coletivo_builder_block_part', 10, 2 );

/**
 * Check if the page is open in the editor of a builder.
 *
 * @return bool
 */
function coletivo_is_builder_editing() {
	if ( class_exists( 'FLBuilderModel' ) && FLBuilderModel::is_builder_active() ) {
		return true;
	}
	return class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->preview ) && \Elementor\Plugin::$instance->preview->is_preview_mode();
}

/**
 * The Frontpage template prints the sections, not the content of the page, so
 * the builders can not open it. Use the Blocks template while editing.
 *
 * @param string $template
 * @return string
 */
function coletivo_builder_template( $template ) {
	if ( 'template-frontpage.php' === basename( $template ) && is_page() && coletivo_is_builder_editing() ) {
		$blocks = locate_template( 'template-blocks.php' );
		return $blocks ? $blocks : $template;
	}
	return $template;
}
add_filter( 'template_include', 'coletivo_builder_template', 5 );

/**
 * Change the template of a page from Frontpage to Blocks when its content is
 * published in a builder. Otherwise the content would not be shown.
 *
 * @param int $post_id
 */
function coletivo_builder_leave_frontpage( $post_id ) {
	if ( 'template-frontpage.php' === get_page_template_slug( $post_id ) ) {
		update_post_meta( $post_id, '_wp_page_template', 'template-blocks.php' );
	}
}

/**
 * The same, in Beaver Builder. The drafts and the empty layouts are ignored.
 *
 * @param int   $post_id
 * @param bool  $publish
 * @param array $data
 */
function coletivo_beaver_leave_frontpage( $post_id, $publish, $data ) {
	if ( $publish && ! empty( $data ) ) {
		coletivo_builder_leave_frontpage( $post_id );
	}
}
add_action( 'fl_builder_after_save_layout', 'coletivo_beaver_leave_frontpage', 10, 3 );

/**
 * The same, in Elementor. The drafts and the automatic saves are ignored.
 *
 * @param \Elementor\Core\Base\Document $document
 * @param array                         $data
 */
function coletivo_elementor_leave_frontpage( $document, $data ) {
	$post = $document->get_post();
	if ( ! empty( $data['elements'] ) && $post && 'page' === $post->post_type && 'publish' === $post->post_status ) {
		coletivo_builder_leave_frontpage( $post->ID );
	}
}
add_action( 'elementor/document/after_save', 'coletivo_elementor_leave_frontpage', 10, 2 );

/**
 * Offer the colors of the theme in the color picker of Beaver Builder.
 *
 * @param array $colors
 * @return array
 */
function coletivo_beaver_colors( $colors ) {
	$palette = get_theme_support( 'editor-color-palette' );
	foreach ( is_array( $palette ) ? $palette[0] : array() as $color ) {
		$colors[] = ltrim( $color['color'], '#' );
	}
	return array_values( array_unique( $colors ) );
}
add_filter( 'fl_builder_color_presets', 'coletivo_beaver_colors' );

/**
 * Mark the rows of SiteOrigin with a font color, so the titles follow it.
 *
 * @param array $attributes
 * @param array $style
 * @return array
 */
function coletivo_siteorigin_row_attributes( $attributes, $style ) {
	if ( ! empty( $style['font_color'] ) ) {
		$attributes['class'][] = 'coletivo-font-color';
	}
	return $attributes;
}
add_filter( 'siteorigin_panels_row_style_attributes', 'coletivo_siteorigin_row_attributes', 10, 2 );
add_filter( 'siteorigin_panels_cell_style_attributes', 'coletivo_siteorigin_row_attributes', 10, 2 );
add_filter( 'siteorigin_panels_widget_style_attributes', 'coletivo_siteorigin_row_attributes', 10, 2 );

/**
 * Get the global colors of Elementor that match the theme.
 *
 * @return array
 */
function coletivo_get_elementor_colors() {
	$modern  = coletivo_is_modern_style();
	$primary = coletivo_get_color_mod( 'coletivo_primary_color', $modern ? '#0b7285' : '#03c4eb' );
	return array(
		array(
			'_id'   => 'primary',
			'title' => __( 'Titles', 'coletivo' ),
			'color' => $modern ? '#10181b' : '#333333',
		),
		array(
			'_id'   => 'secondary',
			'title' => __( 'Secondary Color', 'coletivo' ),
			'color' => coletivo_get_secondary_color(),
		),
		array(
			'_id'   => 'text',
			'title' => __( 'Text', 'coletivo' ),
			'color' => $modern ? '#3b484d' : '#777777',
		),
		array(
			'_id'   => 'accent',
			'title' => __( 'Primary Color', 'coletivo' ),
			// Elementor writes in white over it.
			'color' => coletivo_get_readable_color( $primary ),
		),
	);
}

/**
 * Apply the look of the theme to the global settings of Elementor.
 */
function coletivo_handle_elementor_setup() {
	check_admin_referer( 'coletivo_elementor_setup' );
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to change the options of the theme.', 'coletivo' ), 403 );
	}
	$done = 0;
	$kit  = class_exists( '\Elementor\Plugin' ) ? \Elementor\Plugin::$instance->kits_manager->get_active_kit() : null;
	if ( $kit && $kit->get_id() ) {
		// Without a family, Elementor does not load Google Fonts.
		$fonts = array();
		foreach ( array( 'primary', 'secondary', 'text', 'accent' ) as $id ) {
			$fonts[] = array(
				'_id'                    => $id,
				'typography_typography'  => '',
				'typography_font_family' => '',
			);
		}
		$kit->update_settings( array(
			'system_typography'     => $fonts,
			'system_colors'         => coletivo_get_elementor_colors(),
			'default_page_template' => 'elementor_header_footer',
		) );
		// The widgets use the fonts of the theme.
		update_option( 'elementor_disable_typography_schemes', 'yes' );
		\Elementor\Plugin::$instance->files_manager->clear_cache();
		$done = 1;
	}
	wp_safe_redirect( admin_url( 'themes.php?page=ft_coletivo&coletivo_elementor=' . $done ) );
	exit;
}
add_action( 'admin_post_coletivo_elementor_setup', 'coletivo_handle_elementor_setup' );

/**
 * Print the box of Elementor in the dashboard of the theme.
 */
function coletivo_elementor_box() {
	if ( ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}
	?>
	<div class="theme_link">
		<h3><?php esc_html_e( 'Elementor', 'coletivo' ); ?></h3>
		<?php if ( ! empty( $_GET['coletivo_elementor'] ) ) : ?>
			<p><strong><?php esc_html_e( 'Done. Elementor now uses the colors and fonts of the theme.', 'coletivo' ); ?></strong></p>
		<?php endif; ?>
		<p class="about"><?php esc_html_e( 'Use the colors and fonts of the theme in Elementor and start the new pages in full width. It replaces the four global colors and fonts of Elementor.', 'coletivo' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="coletivo_elementor_setup">
			<?php wp_nonce_field( 'coletivo_elementor_setup' ); ?>
			<p><button type="submit" class="button button-secondary"><?php esc_html_e( 'Use the look of the theme', 'coletivo' ); ?></button></p>
		</form>
	</div>
	<?php
}
