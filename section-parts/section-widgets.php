<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$coletivo_widgets_id       = get_theme_mod( 'coletivo_widgets_id', 'widgets' );
$coletivo_widgets_disable  = get_theme_mod( 'coletivo_widgets_disable', 1 ) == 1;
$coletivo_widgets_title    = get_theme_mod( 'coletivo_widgets_title' );
$coletivo_widgets_subtitle = get_theme_mod( 'coletivo_widgets_subtitle' );
$coletivo_widgets_columns  = min( 4, max( 1, absint( get_theme_mod( 'coletivo_widgets_columns', 3 ) ) ) );
$coletivo_widgets_areas    = array();

for ( $i = 1; $i <= $coletivo_widgets_columns; $i++ ) {
	$coletivo_widgets_areas[] = 'section-widgets-' . $i . coletivo_get_current_section_suffix();
}
if ( coletivo_is_selective_refresh() ) {
	$coletivo_widgets_disable = false;
}
// The Customizer only offers the areas that were printed, even when empty.
if ( ! $coletivo_widgets_disable && ( is_customize_preview() || array_filter( $coletivo_widgets_areas, 'is_active_sidebar' ) ) ) :
	?>
	<?php if ( ! coletivo_is_selective_refresh() ) { ?>
	<section id="<?php echo esc_attr( $coletivo_widgets_id ); ?>" <?php do_action( 'coletivo_section_atts', 'widgets' ); ?>
		class="<?php echo esc_attr( apply_filters( 'coletivo_section_class', 'section-widgets section-padding onepage-section', 'widgets' ) ); ?>">
	<?php } ?>
		<?php do_action( 'coletivo_section_before_inner', 'widgets' ); ?>
		<div class="container">
			<?php if ( $coletivo_widgets_title || $coletivo_widgets_subtitle ) { ?>
			<div class="section-title-area">
				<?php if ( $coletivo_widgets_subtitle != '' ) echo '<h5 class="section-subtitle" role="presentation">' . esc_html( $coletivo_widgets_subtitle ) . '</h5>'; ?>
				<?php if ( $coletivo_widgets_title != '' ) echo '<h2 class="section-title">' . esc_html( $coletivo_widgets_title ) . '</h2>'; ?>
			</div>
			<?php } ?>
			<div class="row">
				<?php foreach ( $coletivo_widgets_areas as $coletivo_widgets_area ) : ?>
				<div class="<?php echo 1 === $coletivo_widgets_columns ? 'col-sm-12' : 'col-sm-6 col-lg-' . ( 12 / $coletivo_widgets_columns ); ?>">
					<?php dynamic_sidebar( $coletivo_widgets_area ); ?>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php do_action( 'coletivo_section_after_inner', 'widgets' ); ?>
	<?php if ( ! coletivo_is_selective_refresh() ) { ?>
	</section>
	<?php } ?>
	<?php
endif;
