<?php
/**
 * Options of each page, shown in the page editor.
 *
 * @package coletivo
 * @since 1.9.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the box with the theme options for pages.
 */
function coletivo_add_page_options() {
	add_meta_box( 'coletivo-page-options', esc_html__( 'Page Options', 'coletivo' ), 'coletivo_page_options_box', 'page', 'side' );
}
add_action( 'add_meta_boxes_page', 'coletivo_add_page_options' );

/**
 * Print the options of the page.
 *
 * @param WP_Post $post
 */
function coletivo_page_options_box( $post ) {
	wp_nonce_field( 'coletivo_page_options', 'coletivo_page_options_nonce' );
	?>
	<p>
		<label>
			<input type="checkbox" name="coletivo_hide_title" value="1" <?php checked( coletivo_is_title_hidden( $post->ID ) ); ?>>
			<?php esc_html_e( 'Hide Page Title', 'coletivo' ); ?>
		</label>
	</p>
	<?php
	/**
	 * Hook to add other options to the page.
	 */
	do_action( 'coletivo_page_options', $post );
}

/**
 * Save the options of the page.
 *
 * @param int $post_id
 */
function coletivo_save_page_options( $post_id ) {
	if ( ! isset( $_POST['coletivo_page_options_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['coletivo_page_options_nonce'] ), 'coletivo_page_options' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( empty( $_POST['coletivo_hide_title'] ) ) {
		delete_post_meta( $post_id, '_coletivo_hide_title' );
	} else {
		update_post_meta( $post_id, '_coletivo_hide_title', 1 );
	}
	/**
	 * Hook to save other options of the page. Nonce and permission were checked.
	 */
	do_action( 'coletivo_save_page_options', $post_id );
}
add_action( 'save_post_page', 'coletivo_save_page_options' );

/**
 * Check if the title of a page is hidden.
 *
 * @param int $post_id Default: current page.
 * @return bool
 */
function coletivo_is_title_hidden( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	return (bool) apply_filters( 'coletivo_hide_page_title', (bool) get_post_meta( $post_id, '_coletivo_hide_title', true ), $post_id );
}

/**
 * Print the title of the page.
 *
 * A hidden title is still available to screen readers and search engines.
 *
 * @param string $tag    Heading tag.
 * @param string $class  Heading class.
 * @param string $before HTML before the title, only when it is visible.
 * @param string $after  HTML after the title, only when it is visible.
 */
function coletivo_page_title( $tag, $class, $before = '', $after = '' ) {
	$level = 'h1' === $tag ? '' : coletivo_main_heading_level( (string) get_post_field( 'post_content', get_queried_object_id() ) );
	if ( coletivo_is_title_hidden() ) {
		the_title( '<' . $tag . $level . ' id="page-title" class="screen-reader-text">', '</' . $tag . '>' );
		return;
	}
	the_title( $before . '<' . $tag . $level . ' id="page-title" class="' . esc_attr( $class ) . '">', '</' . $tag . '>' . $after );
}
