<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$id       = get_theme_mod( 'coletivo_gallery_id', esc_html__('gallery', 'coletivo') );
$disable  = get_theme_mod( 'coletivo_gallery_disable', 1 ) ==  1 ? true : false;
$title    = get_theme_mod( 'coletivo_gallery_title', esc_html__('Gallery', 'coletivo' ));
$subtitle = get_theme_mod( 'coletivo_gallery_subtitle', esc_html__('Section subtitle', 'coletivo' ));
$desc     = get_theme_mod( 'coletivo_gallery_desc' );

if ( coletivo_is_selective_refresh() ) {
    $disable = false;
}
$layout = get_theme_mod( 'coletivo_gallery_layout', 'default' );

?>
<?php if ( ! $disable ) { ?>
    <?php if ( ! coletivo_is_selective_refresh() ){ ?>
        <section id="<?php echo esc_attr( $id ); ?>" <?php do_action('coletivo_section_atts', 'gallery'); ?>
        class="<?php echo esc_attr(apply_filters('coletivo_section_class', 'section-gallery '.( ( $title || $subtitle || $desc ) ? 'section-padding' : '' ).' section-meta onepage-section', 'gallery' )); ?>">
    <?php } ?>
    <?php do_action('coletivo_section_before_inner', 'gallery'); ?>
    <div class="g-layout-<?php echo esc_attr( $layout ); ?> container">
        <?php if ( $title || $subtitle || $desc ){ ?>
            <div class="section-title-area">
                <?php if ($subtitle != '') echo '<h5 class="section-subtitle" role="presentation">' . esc_html($subtitle) . '</h5>'; ?>
                <?php if ($title != '') echo '<h2 class="section-title">' . esc_html($title) . '</h2>'; ?>
                <?php if ( $desc ) {
                    echo '<div class="section-desc">' . apply_filters( 'the_content', wp_kses_post( $desc ) ) . '</div>';
                } ?>
            </div>
        <?php } ?>
        <div class="gallery-content">
            <?php
            coletivo_gallery_generate();
            ?>
        </div>
        <?php
        $readmore_link = get_theme_mod( 'coletivo_g_readmore_link' );
        $readmore_text = get_theme_mod( 'coletivo_g_readmore_text', esc_html__('View More', 'coletivo') );
        if ( $readmore_link ) {
        ?>
        <div class="all-gallery">
            <a class="btn btn-theme-primary btn-lg" href="<?php echo esc_url( $readmore_link ); ?>"><?php echo esc_html( $readmore_text ); ?></a>
        </div>
        <?php } ?>

    </div>
    <?php do_action('coletivo_section_after_inner', 'gallery'); ?>
    <?php if ( ! coletivo_is_selective_refresh() ){ ?>
        </section>
    <?php } ?>
<?php }

