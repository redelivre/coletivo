<?php
/**
 * Title: Hero with text and photo
 * Slug: coletivo/hero-split
 * Categories: coletivo, banner
 *
 * @package coletivo
 * @since 2.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"clamp(3.5rem, 8vw, 7rem)","right":"1rem","bottom":"clamp(3.5rem, 8vw, 7rem)","left":"1rem"}}},"backgroundColor":"light","layout":{"type":"constrained","contentSize":"1110px"}} -->
<div class="wp-block-group alignfull has-light-background-color has-background" style="padding-top:clamp(3.5rem, 8vw, 7rem);padding-right:1rem;padding-bottom:clamp(3.5rem, 8vw, 7rem);padding-left:1rem"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"level":1,"fontSize":"xx-large"} -->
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
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"aspectRatio":"4/3","scale":"cover"} -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/parallax.jpg' ) ); ?>" alt="" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
