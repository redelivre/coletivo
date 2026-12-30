<?php
/**
 * Title: Hero with several photos
 * Slug: coletivo/hero-slides
 * Categories: coletivo, banner
 *
 * @package coletivo
 * @since 3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"hero-slides","style":{"dimensions":{"minHeight":"620px"},"spacing":{"padding":{"top":"3.5rem","right":"1rem","bottom":"3.5rem","left":"1rem"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"secondary","textColor":"white","layout":{"type":"constrained","contentSize":"1110px"}} -->
<div class="wp-block-group alignfull hero-slides has-white-color has-secondary-background-color has-text-color has-background" style="min-height:620px;margin-top:0;margin-bottom:0;padding-top:3.5rem;padding-right:1rem;padding-bottom:3.5rem;padding-left:1rem"><!-- wp:gallery {"columns":3,"linkTo":"none","className":"is-style-coletivo-slides"} -->
<figure class="wp-block-gallery has-nested-images columns-3 is-cropped is-style-coletivo-slides"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/coletivo1.jpg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/parallax.jpg' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></figure>
<!-- /wp:gallery -->

<!-- wp:group {"layout":{"type":"constrained","contentSize":"640px","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":1,"fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Say what you do in one sentence', 'coletivo' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"medium"} -->
<p class="has-medium-font-size"><?php esc_html_e( 'Tell who it is for and what changes in the life of who arrives here.', 'coletivo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Get in touch', 'coletivo' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
