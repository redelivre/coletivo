<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$coletivo_counter_id       = get_theme_mod( 'coletivo_counter_id', 'counter' );
$coletivo_counter_disable  = get_theme_mod( 'coletivo_counter_disable', 1 ) == 1;
$coletivo_counter_title    = get_theme_mod( 'coletivo_counter_title' );
$coletivo_counter_subtitle = get_theme_mod( 'coletivo_counter_subtitle' );
$coletivo_counter_items    = coletivo_get_repeatable_items( 'coletivo_counter_items' );

if ( coletivo_is_selective_refresh() ) {
	$coletivo_counter_disable = false;
}
if ( ! $coletivo_counter_disable && $coletivo_counter_items ) :
	?>
	<?php if ( ! coletivo_is_selective_refresh() ) { ?>
	<section id="<?php echo esc_attr( $coletivo_counter_id ); ?>" <?php do_action( 'coletivo_section_atts', 'counter' ); ?>
		class="<?php echo esc_attr( apply_filters( 'coletivo_section_class', 'section-counter section-padding onepage-section', 'counter' ) ); ?>">
	<?php } ?>
		<?php do_action( 'coletivo_section_before_inner', 'counter' ); ?>
		<div class="container">
			<?php if ( $coletivo_counter_title || $coletivo_counter_subtitle ) { ?>
			<div class="section-title-area">
				<?php if ( $coletivo_counter_subtitle != '' ) echo '<h5 class="section-subtitle" role="presentation">' . esc_html( $coletivo_counter_subtitle ) . '</h5>'; ?>
				<?php if ( $coletivo_counter_title != '' ) echo '<h2 class="section-title">' . esc_html( $coletivo_counter_title ) . '</h2>'; ?>
			</div>
			<?php } ?>
			<div class="counter-list">
				<?php
				foreach ( $coletivo_counter_items as $coletivo_counter ) :
					$coletivo_counter = wp_parse_args( $coletivo_counter, array( 'title' => '', 'number' => '', 'before' => '', 'after' => '' ) );
					?>
				<div class="counter-item">
					<div class="counter-number">
						<?php echo esc_html( $coletivo_counter['before'] ); ?><span class="counter"><?php echo esc_html( $coletivo_counter['number'] ); ?></span><?php echo esc_html( $coletivo_counter['after'] ); ?>
					</div>
					<div class="counter-title"><?php echo esc_html( $coletivo_counter['title'] ); ?></div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php do_action( 'coletivo_section_after_inner', 'counter' ); ?>
	<?php if ( ! coletivo_is_selective_refresh() ) { ?>
	</section>
	<?php } ?>
	<?php
endif;
