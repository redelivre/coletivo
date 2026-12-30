<?php
/**
 * Title: Schedule
 * Slug: coletivo/schedule
 * Categories: coletivo, text
 *
 * @package coletivo
 * @since 2.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"clamp(3.5rem, 8vw, 7rem)","right":"1rem","bottom":"clamp(3.5rem, 8vw, 7rem)","left":"1rem"}}},"layout":{"type":"constrained","contentSize":"1110px"}} -->
<div class="wp-block-group alignfull" style="padding-top:clamp(3.5rem, 8vw, 7rem);padding-right:1rem;padding-bottom:clamp(3.5rem, 8vw, 7rem);padding-left:1rem"><!-- wp:group {"layout":{"type":"constrained","contentSize":"640px","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Schedule', 'coletivo' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"medium"} -->
<p class="has-medium-font-size"><?php esc_html_e( 'Arrive ten minutes early.', 'coletivo' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:table -->
<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr><th><?php esc_html_e( 'Time', 'coletivo' ); ?></th><th><?php esc_html_e( 'Activity', 'coletivo' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( '10 am', 'coletivo' ); ?></td><td><?php esc_html_e( 'Opening', 'coletivo' ); ?></td></tr><tr><td><?php esc_html_e( '11 am', 'coletivo' ); ?></td><td><?php esc_html_e( 'Workshops', 'coletivo' ); ?></td></tr><tr><td><?php esc_html_e( '4 pm', 'coletivo' ); ?></td><td><?php esc_html_e( 'Closing', 'coletivo' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group -->
