<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$coletivo_content_id       = get_theme_mod( 'coletivo_content_id', 'content' );
$coletivo_content_disable  = get_theme_mod( 'coletivo_content_disable', 1 ) == 1;
$coletivo_content_title    = get_theme_mod( 'coletivo_content_title' );
$coletivo_content_subtitle = get_theme_mod( 'coletivo_content_subtitle' );
$coletivo_content_full     = get_theme_mod( 'coletivo_content_fullwidth' ) == 1;
$coletivo_content_page     = coletivo_get_content_section_page();

if ( coletivo_is_selective_refresh() ) {
	$coletivo_content_disable = false;
}
if ( ! $coletivo_content_disable && $coletivo_content_page ) :
	global $post;
	$post = $coletivo_content_page;
	setup_postdata( $post );
	?>
	<?php if ( ! coletivo_is_selective_refresh() ) { ?>
	<section id="<?php echo esc_attr( $coletivo_content_id ); ?>" <?php do_action( 'coletivo_section_atts', 'content' ); ?>
		class="<?php echo esc_attr( apply_filters( 'coletivo_section_class', 'section-content-home section-padding onepage-section' . ( $coletivo_content_full ? ' section-content-full' : '' ), 'content' ) ); ?>">
	<?php } ?>
		<?php do_action( 'coletivo_section_before_inner', 'content' ); ?>
		<?php if ( $coletivo_content_title || $coletivo_content_subtitle ) { ?>
			<div class="container">
				<div class="section-title-area">
					<?php if ( $coletivo_content_subtitle != '' ) echo '<h5 class="section-subtitle" role="presentation">' . esc_html( $coletivo_content_subtitle ) . '</h5>'; ?>
					<?php if ( $coletivo_content_title != '' ) echo '<h2 class="section-title">' . esc_html( $coletivo_content_title ) . '</h2>'; ?>
				</div>
			</div>
		<?php } ?>
		<div class="<?php echo $coletivo_content_full ? 'content-fullwidth' : 'container'; ?>">
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</div>
		<?php do_action( 'coletivo_section_after_inner', 'content' ); ?>
	<?php if ( ! coletivo_is_selective_refresh() ) { ?>
	</section>
	<?php } ?>
	<?php
	wp_reset_postdata();
endif;
