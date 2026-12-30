<?php
/**
 * Title: Footer (block mode)
 * Slug: coletivo/block-footer
 * Categories: coletivo
 * Inserter: no
 *
 * @package coletivo
 * @since 3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$text = esc_html( get_theme_mod( 'coletivo_footer_text', __( 'Few Rights Reserved', 'coletivo' ) ) );
$link = get_theme_mod( 'coletivo_footer_text_link' );
if ( '' !== $text && $link ) {
	$text = '<a href="' . esc_url( $link ) . '">' . $text . '</a>';
}
?>
<!-- wp:group {"align":"full","className":"footer-bar","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"spacing":{"padding":{"top":"2.5rem","bottom":"2.5rem"}}},"backgroundColor":"secondary","textColor":"white","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull footer-bar has-white-color has-secondary-background-color has-text-color has-background has-link-color has-small-font-size" style="padding-top:2.5rem;padding-bottom:2.5rem"><?php echo coletivo_get_footer_widgets_blocks(); // phpcs:ignore -- Blocks made with the widgets of the site. ?><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php if ( '' !== $text ) : ?><!-- wp:paragraph -->
<p><?php echo $text; // phpcs:ignore -- Escaped above. ?></p>
<!-- /wp:paragraph -->

<?php endif; ?><!-- wp:paragraph -->
<p><?php echo esc_html( get_bloginfo( 'name' ) . ' ' . wp_date( 'Y' ) ); ?> &ndash; <?php printf( esc_html__( 'Proudly Powered by %1$s', 'coletivo' ), '<a href="https://wordpress.org">WordPress</a>' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php if ( 1 != get_theme_mod( 'coletivo_btt_disable' ) ) : ?>

<!-- wp:paragraph -->
<p><a href="#top"><?php esc_html_e( 'Back To Top', 'coletivo' ); ?></a></p>
<!-- /wp:paragraph -->
<?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
