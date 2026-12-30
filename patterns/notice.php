<?php
/**
 * Title: Notice
 * Slug: coletivo/notice
 * Categories: coletivo, banner
 *
 * @package coletivo
 * @since 2.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$color = coletivo_get_secondary_text_slug();
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"1rem","right":"1rem","bottom":"1rem","left":"1rem"}}},"backgroundColor":"secondary","textColor":"<?php echo esc_attr( $color ); ?>","layout":{"type":"constrained","contentSize":"1110px"}} -->
<div class="wp-block-group alignfull has-<?php echo esc_attr( $color ); ?>-color has-secondary-background-color has-text-color has-background" style="padding-top:1rem;padding-right:1rem;padding-bottom:1rem;padding-left:1rem"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Registration is open until Friday. Choose your workshop and secure your place.', 'coletivo' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
