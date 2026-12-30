<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package coletivo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
    <?php if ( ! coletivo_builder_location( 'footer' ) && ! coletivo_block_part( 'footer' ) ) : ?>
    <footer id="colophon" class="site-footer" role="contentinfo">
        <?php coletivo_footer_widgets(); ?>
        <?php $coletivo_btt_disable = get_theme_mod( 'coletivo_btt_disable' ); ?>
        <div class="site-info">
            <div class="container">
                <?php if ( $coletivo_btt_disable != '1' ) : ?>
                    <div class="btt">
                        <a class="back-top-top" href="#page" aria-label="<?php esc_attr_e( 'Back To Top', 'coletivo' ); ?>" title="<?php echo esc_html__('Back To Top', 'coletivo') ?>"><i aria-hidden="true" class="fa fa-angle-double-up wow flash" data-wow-duration="2s"></i></a>
                    </div><!-- btt -->
                <?php endif; ?>
                
                <?php
                    /**
                     * Hooked: coletivo_footer_site_info
                     *
                     * @see coletivo_footer_site_info
                     */
                    do_action( 'coletivo_footer_site_info' );
                ?>
            </div><!-- container -->
        </div><!-- .site-info -->
    </footer><!-- #colophon -->
    <?php endif; ?>
    <?php
        /**
         * Hooked: coletivo_site_footer
         *
         * @see coletivo_site_footer
         */
        do_action( 'coletivo_site_end' );
    ?>
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
