<?php
/**
 * Title: Title of the blog (block mode)
 * Slug: coletivo/block-blog-title
 * Categories: coletivo
 * Inserter: no
 *
 * @package coletivo
 * @since 3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$page  = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_for_posts' ) : 0;
$title = $page ? wp_strip_all_tags( get_the_title( $page ) ) : get_bloginfo( 'name' );
?>
<!-- wp:group {"align":"full","className":"page-band","style":{"spacing":{"padding":{"top":"clamp(2rem, 5vw, 4rem)","bottom":"clamp(2rem, 5vw, 4rem)"}}},"backgroundColor":"light","layout":{"type":"constrained","contentSize":"1110px"}} -->
<div class="wp-block-group alignfull page-band has-light-background-color has-background" style="padding-top:clamp(2rem, 5vw, 4rem);padding-bottom:clamp(2rem, 5vw, 4rem)"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html( $title ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group -->
