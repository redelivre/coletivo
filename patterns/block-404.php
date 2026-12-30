<?php
/**
 * Title: Page not found (block mode)
 * Slug: coletivo/block-404
 * Categories: coletivo
 * Inserter: no
 *
 * @package coletivo
 * @since 3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"clamp(3.5rem, 8vw, 7rem)"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-top:clamp(3.5rem, 8vw, 7rem)"><!-- wp:paragraph {"textColor":"primary","fontSize":"xx-large"} -->
<p class="has-primary-color has-text-color has-xx-large-font-size">404</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"large"} -->
<h1 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'coletivo' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'coletivo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'coletivo' ); ?>","showLabel":false,"buttonText":"<?php echo esc_attr__( 'Search', 'coletivo' ); ?>"} /-->

<!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'News', 'coletivo' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:latest-posts {"displayPostDate":true} /--></div>
<!-- /wp:group -->
