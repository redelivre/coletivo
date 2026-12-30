<?php
/**
 * Resources of the block editor: category of the patterns, block styles and
 * pages created from the patterns.
 *
 * The patterns are in /patterns and are registered by WordPress.
 *
 * @package coletivo
 * @since 2.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the category of the patterns and the styles of the blocks.
 */
function coletivo_register_block_resources() {
	register_block_pattern_category( 'coletivo', array( 'label' => esc_html__( 'Coletivo', 'coletivo' ) ) );

	register_block_style( 'core/group', array(
		'name'         => 'coletivo-card',
		'label'        => esc_html__( 'Card', 'coletivo' ),
		'inline_style' => '.wp-block-group.is-style-coletivo-card{padding:2rem;border:1px solid var(--line,#e9e9e9);border-radius:var(--radius,2px)}.wp-block-column>.is-style-coletivo-card:only-child{height:100%}.wp-block-group.is-style-coletivo-card:not(.has-background){background-color:#fff}',
	) );
	register_block_style( 'core/list', array(
		'name'         => 'coletivo-check',
		'label'        => esc_html__( 'Check marks', 'coletivo' ),
		'inline_style' => '.wp-block-list.is-style-coletivo-check{padding-left:0;margin-left:0;list-style:none}.wp-block-list.is-style-coletivo-check>li{position:relative;padding-left:1.75em}.wp-block-list.is-style-coletivo-check>li::before{position:absolute;left:0;content:"\2713" / "";font-weight:700}',
	) );
	register_block_style( 'core/list', array(
		'name'         => 'coletivo-plain',
		'label'        => esc_html__( 'Without markers', 'coletivo' ),
		'inline_style' => '.wp-block-list.is-style-coletivo-plain{padding-left:0;margin-left:0;list-style:none}',
	) );

	foreach ( array( 'core/categories', 'core/tag-cloud', 'core/post-terms' ) as $block ) {
		$class = '.wp-block-' . substr( $block, 5 ) . '.is-style-coletivo-pills';
		register_block_style( $block, array(
			'name'         => 'coletivo-pills',
			'label'        => esc_html__( 'Pills', 'coletivo' ),
			'inline_style' => "$class{display:flex;flex-wrap:wrap;gap:.6rem;margin-left:0;padding-left:0;list-style:none}$class li{margin:0;padding:0;list-style:none}$class a{display:inline-block;padding:.45em 1.1em;border:1px solid var(--line,#ccc);border-radius:99em;font-size:1rem!important;line-height:1.4;text-decoration:none}$class a:is(:hover,:focus){border-color:currentColor}$class .wp-block-post-terms__separator{display:none}",
		) );
	}

	// These styles are in modern-blocks.css.
	if ( ! coletivo_is_modern_style() ) {
		unregister_block_pattern( 'coletivo/hero-slides' );
		return;
	}
	register_block_style( 'core/gallery', array(
		'name'  => 'coletivo-slides',
		'label' => esc_html__( 'Background slides', 'coletivo' ),
	) );

	// Only there the texts are always readable over the colors of the site.
	if ( ! coletivo_is_block_mode() ) {
		return;
	}
	foreach ( array(
		'light'   => esc_html__( 'Light background', 'coletivo' ),
		'dark'    => esc_html__( 'Dark background', 'coletivo' ),
		'primary' => esc_html__( 'Primary color background', 'coletivo' ),
	) as $name => $label ) {
		register_block_style( 'core/group', array(
			'name'  => 'coletivo-section-' . $name,
			'label' => $label,
		) );
	}
}
// After WordPress registers the patterns of the theme.
add_action( 'init', 'coletivo_register_block_resources', 11 );

/**
 * Do not offer the products when there is no store.
 */
function coletivo_unregister_store_pattern() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		unregister_block_pattern( 'coletivo/store' );
	}
}
add_action( 'init', 'coletivo_unregister_store_pattern', 11 );

/**
 * Load the script of what moves by itself, only in the pages that need it.
 */
function coletivo_enqueue_motion() {
	if ( wp_script_is( 'coletivo-motion' ) ) {
		return;
	}
	wp_enqueue_script( 'coletivo-motion', get_template_directory_uri() . '/assets/js/motion.js', array(), wp_get_theme( get_template() )->get( 'Version' ), array(
		'strategy'  => 'defer',
		'in_footer' => true,
	) );
	wp_localize_script( 'coletivo-motion', 'coletivoMotion', array(
		'pause' => __( 'Pause the animations', 'coletivo' ),
		'play'  => __( 'Play the animations', 'coletivo' ),
		'speed' => max( 2000, absint( get_theme_mod( 'coletivo_hero_option_speed', 5000 ) ) ),
	) );
}

/**
 * Load the script when there is a gallery with the style "Background slides".
 *
 * @param string $content
 * @param array  $block
 * @return string
 */
function coletivo_gallery_slides( $content, $block ) {
	if ( isset( $block['attrs']['className'] ) && false !== strpos( $block['attrs']['className'], 'is-style-coletivo-slides' ) ) {
		coletivo_enqueue_motion();
	}
	return $content;
}
add_filter( 'render_block_core/gallery', 'coletivo_gallery_slides', 10, 2 );

/**
 * Words that change, in the texts with <span class="js-rotating">one|two</span>.
 * The first one is printed, so it can be read without the script. In the PHP
 * templates the script of the theme does it.
 *
 * @param string $content
 * @return string
 */
function coletivo_rotating_words( $content ) {
	if ( false === strpos( $content, 'js-rotating' ) || ! coletivo_is_block_template() ) {
		return $content;
	}
	coletivo_enqueue_motion();
	return preg_replace_callback( '#<span class="js-rotating">([^<]+)</span>#', function( $match ) {
		$words = array_values( array_filter( array_map( 'trim', explode( '|', $match[1] ) ), 'strlen' ) );
		return $words ? '<span class="rotating-words" data-words="' . esc_attr( implode( '|', $words ) ) . '">' . $words[0] . '</span>' : '';
	}, $content );
}
add_filter( 'render_block_core/heading', 'coletivo_rotating_words' );
add_filter( 'render_block_core/paragraph', 'coletivo_rotating_words' );

/**
 * Get the pages that can be created from the patterns.
 *
 * @return array Name of the pattern => title of the page.
 */
function coletivo_get_block_pages() {
	return array(
		'page-home'     => __( 'Home', 'coletivo' ),
		'page-about'    => __( 'About', 'coletivo' ),
		'page-services' => __( 'Services', 'coletivo' ),
		'page-projects' => __( 'Projects', 'coletivo' ),
		'page-event'    => __( 'Event', 'coletivo' ),
		'page-blog'     => __( 'Blog', 'coletivo' ),
		'page-contact'  => __( 'Contact', 'coletivo' ),
	);
}

/**
 * Create a page with the Blocks template and the content of a pattern.
 *
 * @param string $name   Key of coletivo_get_block_pages().
 * @param string $status Status of the page.
 * @return int ID of the page, or 0.
 */
function coletivo_create_block_page( $name, $status = 'draft' ) {
	$pages   = coletivo_get_block_pages();
	$pattern = isset( $pages[ $name ] ) ? WP_Block_Patterns_Registry::get_instance()->get_registered( 'coletivo/' . $name ) : null;
	if ( ! $pattern ) {
		return 0;
	}
	$content = $pattern['content'];
	if ( function_exists( 'resolve_pattern_blocks' ) ) {
		$content = serialize_blocks( resolve_pattern_blocks( parse_blocks( $content ) ) );
	}
	return wp_insert_post( array(
		'post_type'     => 'page',
		'post_status'   => $status,
		'post_title'    => $pages[ $name ],
		'post_content'  => wp_slash( $content ),
		'page_template' => coletivo_is_block_mode() ? 'template-blocks' : 'template-blocks.php',
	) );
}

/**
 * Create the page asked in the dashboard of the theme and open the editor.
 */
function coletivo_handle_create_block_page() {
	check_admin_referer( 'coletivo_create_page' );
	if ( ! current_user_can( 'edit_theme_options' ) || ! current_user_can( 'edit_pages' ) ) {
		wp_die( esc_html__( 'You are not allowed to create pages.', 'coletivo' ), 403 );
	}
	$name = isset( $_POST['coletivo_page'] ) && is_string( $_POST['coletivo_page'] ) ? sanitize_key( wp_unslash( $_POST['coletivo_page'] ) ) : '';
	$id   = coletivo_create_block_page( $name );
	wp_safe_redirect( $id ? get_edit_post_link( $id, 'raw' ) : admin_url( 'themes.php?page=ft_coletivo' ) );
	exit;
}
add_action( 'admin_post_coletivo_create_page', 'coletivo_handle_create_block_page' );

/**
 * Print the buttons that create the pages, in the dashboard of the theme.
 */
function coletivo_block_pages_box() {
	?>
	<div class="theme_link">
		<h3><?php esc_html_e( 'Pages ready to use', 'coletivo' ); ?></h3>
		<p class="about"><?php esc_html_e( 'Create a draft with the sections in place and change the texts and photos in the editor. Your current pages are not changed.', 'coletivo' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="coletivo_create_page">
			<?php wp_nonce_field( 'coletivo_create_page' ); ?>
			<p>
				<?php foreach ( coletivo_get_block_pages() as $name => $title ) : ?>
					<button type="submit" class="button button-secondary" name="coletivo_page" value="<?php echo esc_attr( $name ); ?>"><?php echo esc_html( $title ); ?></button>
				<?php endforeach; ?>
			</p>
		</form>
	</div>
	<?php
}

/**
 * Load the script that chooses the Blocks template when a page starts from the
 * patterns of the theme.
 */
function coletivo_block_editor_assets() {
	$screen = get_current_screen();
	if ( ! $screen || 'page' !== $screen->post_type || 'post' !== $screen->base ) {
		return;
	}
	wp_enqueue_script( 'coletivo-block-editor', get_template_directory_uri() . '/assets/js/block-editor.js', array( 'wp-data', 'wp-notices', 'wp-editor', 'wp-block-editor' ), wp_get_theme( get_template() )->get( 'Version' ), true );
	wp_localize_script( 'coletivo-block-editor', 'coletivoBlockEditor', array(
		'template' => coletivo_is_block_mode() ? 'template-blocks' : 'template-blocks.php',
		'notice'   => esc_html__( 'The page now uses the Blocks template, without title and sidebar. You can change it in the Page panel.', 'coletivo' ),
		'notices'  => coletivo_get_converted_notices(),
	) );
}
add_action( 'enqueue_block_editor_assets', 'coletivo_block_editor_assets' );
