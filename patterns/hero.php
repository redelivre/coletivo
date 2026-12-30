<?php
/**
 * Title: Hero with photo
 * Slug: coletivo/hero
 * Categories: coletivo, banner
 *
 * @package coletivo
 * @since 2.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/coletivo1.jpg' ) ); ?>","dimRatio":70,"overlayColor":"secondary","isUserOverlayColor":true,"minHeight":620,"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"right":"1rem","left":"1rem"}}},"layout":{"type":"constrained","contentSize":"1110px"}} -->
<div class="wp-block-cover alignfull" style="margin-top:0;margin-bottom:0;padding-right:1rem;padding-left:1rem;min-height:620px"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/coletivo1.jpg' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-secondary-background-color has-background-dim-70 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"layout":{"type":"constrained","contentSize":"640px","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":1,"fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Say what you do in one sentence', 'coletivo' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"medium"} -->
<p class="has-medium-font-size"><?php esc_html_e( 'Tell who it is for and what changes in the life of who arrives here.', 'coletivo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Get in touch', 'coletivo' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#about"><?php esc_html_e( 'See how it works', 'coletivo' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
