<?php
/**
 * Title: Numbers
 * Slug: coletivo/numbers
 * Categories: coletivo, featured
 *
 * @package coletivo
 * @since 2.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$color = coletivo_get_secondary_text_slug();
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"clamp(3.5rem, 8vw, 7rem)","right":"1rem","bottom":"clamp(3.5rem, 8vw, 7rem)","left":"1rem"}}},"backgroundColor":"secondary","textColor":"<?php echo esc_attr( $color ); ?>","layout":{"type":"constrained","contentSize":"1110px"}} -->
<div class="wp-block-group alignfull has-<?php echo esc_attr( $color ); ?>-color has-secondary-background-color has-text-color has-background" style="padding-top:clamp(3.5rem, 8vw, 7rem);padding-right:1rem;padding-bottom:clamp(3.5rem, 8vw, 7rem);padding-left:1rem"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'In numbers', 'coletivo' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"style":{"spacing":{"margin":{"top":"2.5rem","bottom":"0"}}}} -->
<div class="wp-block-columns" style="margin-top:2.5rem;margin-bottom:0"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"fontSize":"xx-large"} -->
<p class="has-xx-large-font-size">120</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'people in the workshops', 'coletivo' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"fontSize":"xx-large"} -->
<p class="has-xx-large-font-size">36</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'radio shows on air', 'coletivo' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"fontSize":"xx-large"} -->
<p class="has-xx-large-font-size">12</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'partner groups', 'coletivo' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
