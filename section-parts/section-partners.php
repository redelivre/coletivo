<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$coletivo_partners_id       = get_theme_mod( 'coletivo_partners_id', 'partners' );
$coletivo_partners_disable  = get_theme_mod( 'coletivo_partners_disable', 1 ) == 1;
$coletivo_partners_title    = get_theme_mod( 'coletivo_partners_title' );
$coletivo_partners_subtitle = get_theme_mod( 'coletivo_partners_subtitle' );
$coletivo_partners_items    = coletivo_get_repeatable_items( 'coletivo_partners_items' );
$coletivo_partners_columns  = min( 6, max( 2, absint( get_theme_mod( 'coletivo_partners_columns', 4 ) ) ) );
$coletivo_partners_gray     = get_theme_mod( 'coletivo_partners_gray' ) == 1;

if ( coletivo_is_selective_refresh() ) {
	$coletivo_partners_disable = false;
}
if ( ! $coletivo_partners_disable && $coletivo_partners_items ) :
	?>
	<?php if ( ! coletivo_is_selective_refresh() ) { ?>
	<section id="<?php echo esc_attr( $coletivo_partners_id ); ?>" <?php do_action( 'coletivo_section_atts', 'partners' ); ?>
		class="<?php echo esc_attr( apply_filters( 'coletivo_section_class', 'section-partners section-padding onepage-section', 'partners' ) ); ?>">
	<?php } ?>
		<?php do_action( 'coletivo_section_before_inner', 'partners' ); ?>
		<div class="container">
			<?php if ( $coletivo_partners_title || $coletivo_partners_subtitle ) { ?>
			<div class="section-title-area">
				<?php if ( $coletivo_partners_subtitle != '' ) echo '<h5 class="section-subtitle" role="presentation">' . esc_html( $coletivo_partners_subtitle ) . '</h5>'; ?>
				<?php if ( $coletivo_partners_title != '' ) echo '<h2 class="section-title">' . esc_html( $coletivo_partners_title ) . '</h2>'; ?>
			</div>
			<?php } ?>
			<ul class="partners-list<?php echo $coletivo_partners_gray ? ' partners-gray' : ''; ?>" style="--columns:<?php echo absint( $coletivo_partners_columns ); ?>">
				<?php
				foreach ( $coletivo_partners_items as $coletivo_partner ) :
					$coletivo_partner = wp_parse_args( $coletivo_partner, array( 'name' => '', 'logo' => array(), 'link' => '' ) );
					$coletivo_partner_logo = coletivo_get_media_url( $coletivo_partner['logo'] );
					if ( ! $coletivo_partner_logo && ! $coletivo_partner['name'] ) {
						continue;
					}
					$coletivo_partner_link = esc_url( $coletivo_partner['link'] );
					$coletivo_partner_html = $coletivo_partner_logo
						? '<img src="' . esc_url( $coletivo_partner_logo ) . '" alt="' . esc_attr( $coletivo_partner['name'] ) . '" loading="lazy">'
						: '<span>' . esc_html( $coletivo_partner['name'] ) . '</span>';
					?>
				<li class="partner">
					<?php if ( $coletivo_partner_link ) { ?>
					<a href="<?php echo $coletivo_partner_link; // Escaped above. ?>" target="_blank" rel="noopener noreferrer"><?php echo $coletivo_partner_html; // Escaped above. ?></a>
					<?php } else { echo $coletivo_partner_html; } ?>
				</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php do_action( 'coletivo_section_after_inner', 'partners' ); ?>
	<?php if ( ! coletivo_is_selective_refresh() ) { ?>
	</section>
	<?php } ?>
	<?php
endif;
