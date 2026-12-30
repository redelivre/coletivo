<?php
/**
 * Title: Sidebar (block mode)
 * Slug: coletivo/block-sidebar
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
<!-- wp:group {"style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'coletivo' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'coletivo' ); ?>"} /-->

<!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'News', 'coletivo' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:latest-posts {"displayPostDate":true} /-->

<!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Categories', 'coletivo' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:categories /--></div>
<!-- /wp:group -->
