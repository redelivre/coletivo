<?php
/**
 * Title: Testimonial
 * Slug: coletivo/quote
 * Categories: coletivo, testimonials
 *
 * @package coletivo
 * @since 2.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"clamp(3.5rem, 8vw, 7rem)","right":"1rem","bottom":"clamp(3.5rem, 8vw, 7rem)","left":"1rem"}}},"layout":{"type":"constrained","contentSize":"1110px"}} -->
<div class="wp-block-group alignfull" style="padding-top:clamp(3.5rem, 8vw, 7rem);padding-right:1rem;padding-bottom:clamp(3.5rem, 8vw, 7rem);padding-left:1rem"><!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Write here the words of someone who took part, the way they said them.', 'coletivo' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'Name, how they took part', 'coletivo' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group -->
