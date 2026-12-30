<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$coletivo_store_id        = get_theme_mod( 'coletivo_store_id', 'store' );
$coletivo_store_disable   = get_theme_mod( 'coletivo_store_disable', 1 ) == 1;
$coletivo_store_title     = get_theme_mod( 'coletivo_store_title' );
$coletivo_store_subtitle  = get_theme_mod( 'coletivo_store_subtitle' );
$coletivo_store_more_text = get_theme_mod( 'coletivo_store_more_text', esc_html__( 'Browse our store', 'coletivo' ) );

if ( coletivo_is_selective_refresh() ) {
	$coletivo_store_disable = false;
}
$coletivo_store_items = $coletivo_store_disable ? '' : coletivo_get_section_store_items();
if ( $coletivo_store_items ) :
	$coletivo_store_link = wc_get_page_permalink( 'shop' );
	?>
	<?php if ( ! coletivo_is_selective_refresh() ) { ?>
	<section id="<?php echo esc_attr( $coletivo_store_id ); ?>" <?php do_action( 'coletivo_section_atts', 'store' ); ?>
		class="<?php echo esc_attr( apply_filters( 'coletivo_section_class', 'section-store section-padding onepage-section', 'store' ) ); ?>">
	<?php } ?>
		<?php do_action( 'coletivo_section_before_inner', 'store' ); ?>
		<div class="container">
			<?php if ( $coletivo_store_title || $coletivo_store_subtitle ) { ?>
			<div class="section-title-area">
				<?php if ( $coletivo_store_subtitle != '' ) echo '<h5 class="section-subtitle" role="presentation">' . esc_html( $coletivo_store_subtitle ) . '</h5>'; ?>
				<?php if ( $coletivo_store_title != '' ) echo '<h2 class="section-title">' . esc_html( $coletivo_store_title ) . '</h2>'; ?>
			</div>
			<?php } ?>
			<?php echo $coletivo_store_items; // HTML created by WooCommerce. ?>
			<?php if ( $coletivo_store_more_text && $coletivo_store_link ) { ?>
			<div class="all-products">
				<a class="btn btn-theme-primary btn-lg" href="<?php echo esc_url( $coletivo_store_link ); ?>"><?php echo esc_html( $coletivo_store_more_text ); ?></a>
			</div>
			<?php } ?>
		</div>
		<?php do_action( 'coletivo_section_after_inner', 'store' ); ?>
	<?php if ( ! coletivo_is_selective_refresh() ) { ?>
	</section>
	<?php } ?>
	<?php
endif;
