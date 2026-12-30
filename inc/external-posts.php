<?php
/**
 * Posts published in other sites: the title goes to the original address.
 *
 * @package coletivo
 * @since 3.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the external address of a post.
 *
 * @param int|WP_Post $post Default: current post.
 * @return string
 */
function coletivo_get_external_url( $post = 0 ) {
	$post = get_post( $post );
	$url  = $post && 'post' === $post->post_type ? (string) get_post_meta( $post->ID, '_coletivo_external_url', true ) : '';
	return (string) apply_filters( 'coletivo_external_url', $url, $post );
}

/**
 * Get the posts with an external address.
 *
 * @return array
 */
function coletivo_get_external_posts() {
	return get_posts( array(
		'fields'       => 'ids',
		'numberposts'  => -1,
		'meta_key'     => '_coletivo_external_url',
		'meta_compare' => 'EXISTS',
	) );
}

/**
 * Register the box in the post editor.
 */
function coletivo_add_external_box() {
	add_meta_box( 'coletivo-external', esc_html__( 'Published in another site', 'coletivo' ), 'coletivo_external_box', 'post', 'side' );
}
add_action( 'add_meta_boxes_post', 'coletivo_add_external_box' );

/**
 * Print the field.
 *
 * @param WP_Post $post
 */
function coletivo_external_box( $post ) {
	wp_nonce_field( 'coletivo_external', 'coletivo_external_nonce' );
	?>
	<p>
		<label for="coletivo-external-url"><?php esc_html_e( 'Address of the original text', 'coletivo' ); ?></label>
		<input type="url" class="widefat" id="coletivo-external-url" name="coletivo_external_url" placeholder="https://" value="<?php echo esc_url( get_post_meta( $post->ID, '_coletivo_external_url', true ) ); ?>" aria-describedby="coletivo-external-help">
	</p>
	<p class="description" id="coletivo-external-help"><?php esc_html_e( 'The links of this post go straight to this address. Write a summary in the excerpt.', 'coletivo' ); ?></p>
	<?php
}

/**
 * Save the field.
 *
 * @param int $post_id
 */
function coletivo_save_external_url( $post_id ) {
	if ( ! isset( $_POST['coletivo_external_nonce'], $_POST['coletivo_external_url'] ) || ! wp_verify_nonce( sanitize_key( $_POST['coletivo_external_nonce'] ), 'coletivo_external' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$url = sanitize_url( trim( wp_unslash( $_POST['coletivo_external_url'] ) ), array( 'http', 'https' ) );
	if ( $url ) {
		update_post_meta( $post_id, '_coletivo_external_url', $url );
	} else {
		delete_post_meta( $post_id, '_coletivo_external_url' );
	}
}
add_action( 'save_post_post', 'coletivo_save_external_url' );

/**
 * Use the external address in the links of the site. The editor keeps the
 * address of the post.
 *
 * @param string  $link
 * @param WP_Post $post
 * @return string
 */
function coletivo_external_post_link( $link, $post ) {
	if ( is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || is_preview() ) {
		return $link;
	}
	$url = coletivo_get_external_url( $post );
	return $url ? $url : $link;
}
add_filter( 'post_link', 'coletivo_external_post_link', 10, 2 );

/**
 * Send who opens the address of the post to the original text.
 */
function coletivo_redirect_external_post() {
	$url = is_singular( 'post' ) && ! is_preview() ? coletivo_get_external_url( get_queried_object_id() ) : '';
	if ( $url ) {
		wp_redirect( $url, 302, 'Coletivo' ); // phpcs:ignore WordPress.Security.SafeRedirect -- Address chosen by the author.
		exit;
	}
}
// Before redirect_canonical().
add_action( 'template_redirect', 'coletivo_redirect_external_post', 5 );

/**
 * Show the name of the site beside the date.
 *
 * @param string   $html
 * @param array    $block
 * @param WP_Block $instance
 * @return string
 */
function coletivo_external_post_source( $html, $block, $instance ) {
	$url = isset( $instance->context['postId'] ) ? coletivo_get_external_url( $instance->context['postId'] ) : '';
	if ( ! $url ) {
		return $html;
	}
	$host = preg_replace( '/^www\./', '', (string) wp_parse_url( $url, PHP_URL_HOST ) );
	return preg_replace( '#</div>\s*$#', ' <span class="post-source">&middot; ' . esc_html( $host ) . '</span></div>', $html, 1 );
}
add_filter( 'render_block_core/post-date', 'coletivo_external_post_source', 10, 3 );

/**
 * Leave the external posts out of the sitemap of WordPress.
 *
 * @param array  $args
 * @param string $post_type
 * @return array
 */
function coletivo_external_posts_sitemap( $args, $post_type ) {
	if ( 'post' === $post_type ) {
		$args['post__not_in'] = array_merge( isset( $args['post__not_in'] ) ? $args['post__not_in'] : array(), coletivo_get_external_posts() );
	}
	return $args;
}
add_filter( 'wp_sitemaps_posts_query_args', 'coletivo_external_posts_sitemap', 10, 2 );

/**
 * Leave the external posts out of the sitemap of Yoast SEO.
 *
 * @param array $ids
 * @return array
 */
function coletivo_external_posts_yoast( $ids ) {
	return array_merge( (array) $ids, coletivo_get_external_posts() );
}
add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', 'coletivo_external_posts_yoast' );

/**
 * Leave the external posts out of the sitemap of Rank Math.
 *
 * @param array|false $entry
 * @param string      $type
 * @param object      $object
 * @return array|false
 */
function coletivo_external_posts_rank_math( $entry, $type, $object ) {
	return 'post' === $type && isset( $object->ID ) && coletivo_get_external_url( $object->ID ) ? false : $entry;
}
add_filter( 'rank_math/sitemap/entry', 'coletivo_external_posts_rank_math', 10, 3 );

/**
 * Leave the external posts out of the queries of Rank Math too, so an empty
 * sitemap of posts is not listed.
 *
 * @param string       $where
 * @param string|array $post_types
 * @return string
 */
function coletivo_external_posts_rank_math_where( $where, $post_types ) {
	$ids = in_array( 'post', (array) $post_types, true ) ? array_map( 'absint', coletivo_get_external_posts() ) : array();
	return $ids ? $where . ' AND p.ID NOT IN (' . implode( ',', $ids ) . ')' : $where;
}
add_filter( 'rank_math/sitemap/post_count/where', 'coletivo_external_posts_rank_math_where', 10, 2 );
add_filter( 'rank_math/sitemap/get_posts/where', 'coletivo_external_posts_rank_math_where', 10, 2 );
