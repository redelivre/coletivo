<?php
/**
 * The sidebar containing the main widget area.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package coletivo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( 'no-sidebar' === coletivo_get_sidebar_class() ) {
	return;
}
?>

<div id="secondary" class="widget-area sidebar" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar', 'coletivo' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</div><!-- #secondary -->
