<?php
/**
 * Title: Testimonials in cards
 * Slug: coletivo/testimonials
 * Categories: coletivo, testimonials
 *
 * @package coletivo
 * @since 2.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"clamp(3.5rem, 8vw, 7rem)","right":"1rem","bottom":"clamp(3.5rem, 8vw, 7rem)","left":"1rem"}}},"backgroundColor":"light","layout":{"type":"constrained","contentSize":"1110px"}} -->
<div class="wp-block-group alignfull has-light-background-color has-background" style="padding-top:clamp(3.5rem, 8vw, 7rem);padding-right:1rem;padding-bottom:clamp(3.5rem, 8vw, 7rem);padding-left:1rem"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Who took part tells', 'coletivo' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"style":{"spacing":{"margin":{"top":"2.5rem","bottom":"0"}}}} -->
<div class="wp-block-columns" style="margin-top:2.5rem;margin-bottom:0"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-coletivo-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-coletivo-card"><!-- wp:paragraph -->
<p><?php esc_html_e( 'One sentence about what changed after the workshop.', 'coletivo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Name, workshop', 'coletivo' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-coletivo-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-coletivo-card"><!-- wp:paragraph -->
<p><?php esc_html_e( 'One sentence about how the person was received.', 'coletivo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Name, neighborhood', 'coletivo' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-coletivo-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-coletivo-card"><!-- wp:paragraph -->
<p><?php esc_html_e( 'One sentence about what the person made here.', 'coletivo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Name, project', 'coletivo' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
