<?php
/**
 * Title: Sidebar of the pages (block mode)
 * Slug: coletivo/block-sidebar-page
 * Categories: coletivo
 * Inserter: no
 *
 * @package coletivo
 * @since 3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$widgets = coletivo_get_widgets_blocks( 'sidebar-2' );
?>
<?php if ( $widgets ) : ?>
<!-- wp:group {"style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><?php echo $widgets; // phpcs:ignore -- Blocks made with the widgets of the site. ?></div>
<!-- /wp:group -->
<?php else : ?>
<!-- wp:pattern {"slug":"coletivo/block-sidebar"} /-->
<?php endif; ?>
