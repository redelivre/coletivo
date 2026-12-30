<?php
/**
 * Title: Call to action
 * Slug: coletivo/call-to-action
 * Categories: coletivo, call-to-action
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
<div class="wp-block-group alignfull has-<?php echo esc_attr( $color ); ?>-color has-secondary-background-color has-text-color has-background" style="padding-top:clamp(3.5rem, 8vw, 7rem);padding-right:1rem;padding-bottom:clamp(3.5rem, 8vw, 7rem);padding-left:1rem"><!-- wp:group {"layout":{"type":"constrained","contentSize":"640px","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Come and take part', 'coletivo' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"medium"} -->
<p class="has-medium-font-size"><?php esc_html_e( 'Say what happens after the click.', 'coletivo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Get in touch', 'coletivo' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
