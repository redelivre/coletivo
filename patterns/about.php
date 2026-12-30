<?php
/**
 * Title: About, with photo
 * Slug: coletivo/about
 * Categories: coletivo, about
 *
 * @package coletivo
 * @since 2.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"clamp(3.5rem, 8vw, 7rem)","right":"1rem","bottom":"clamp(3.5rem, 8vw, 7rem)","left":"1rem"}}},"anchor":"about","layout":{"type":"constrained","contentSize":"1110px"}} -->
<div id="about" class="wp-block-group alignfull" style="padding-top:clamp(3.5rem, 8vw, 7rem);padding-right:1rem;padding-bottom:clamp(3.5rem, 8vw, 7rem);padding-left:1rem"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"aspectRatio":"4/3","scale":"cover"} -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/coletivo1.jpg' ) ); ?>" alt="" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Our story', 'coletivo' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Tell how it started, in two or three sentences. A real detail is worth more than a list of qualities.', 'coletivo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Then say what you are doing now and what comes next.', 'coletivo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#team"><?php esc_html_e( 'Meet the team', 'coletivo' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
