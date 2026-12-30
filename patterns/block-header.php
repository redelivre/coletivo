<?php
/**
 * Title: Header (block mode)
 * Slug: coletivo/block-header
 * Categories: coletivo
 * Inserter: no
 *
 * @package coletivo
 * @since 3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// It starts with what was chosen in the Customizer. After that, it is changed in the Site Editor.
$button     = coletivo_get_header_button();
$logo       = wp_get_attachment_image_src( (int) get_theme_mod( 'custom_logo' ), 'full' );
$width      = $logo && $logo[2] ? min( 220, max( 40, round( $logo[1] * min( 1, 48 / $logo[2] ) ) ) ) : 160;
$background = coletivo_get_color_mod( 'coletivo_header_bg_color', '' );
$color      = coletivo_get_color_mod( 'coletivo_menu_color', '' );
$name       = get_theme_mod( 'coletivo_sticky_header_disable' ) ? 'header-bar' : 'header-bar is-sticky-header';
$group      = array(
	'align'     => 'full',
	'className' => $name,
	'style'     => array( 'spacing' => array( 'padding' => array( 'top' => '1rem', 'bottom' => '1rem' ) ) ),
	'layout'    => array( 'type' => 'constrained' ),
);
$class      = 'wp-block-group alignfull ' . $name;
$style      = '';
if ( $color ) {
	$group['style']['color']['text'] = $color;
	$class                          .= ' has-text-color';
	$style                          .= 'color:' . $color . ';';
}
if ( $background ) {
	$group['style']['color']['background'] = $background;
	$class                                .= ' has-background';
	$style                                .= 'background-color:' . $background . ';';
}
$style .= 'padding-top:1rem;padding-bottom:1rem';

$variation = coletivo_get_variation( 'header' );
$row       = array(
	'align'  => 'wide',
	'style'  => array( 'spacing' => array( 'blockGap' => '1.5rem' ) ),
	'layout' => array(
		'type'           => 'flex',
		'flexWrap'       => 'nowrap',
		'justifyContent' => 'left' === $variation ? 'left' : 'space-between',
	),
);
if ( 'center' === $variation ) {
	$row['style']['spacing']['blockGap'] = '0.75rem';
	$row['layout']                       = array(
		'type'           => 'flex',
		'orientation'    => 'vertical',
		'justifyContent' => 'center',
	);
}
?>
<!-- wp:group <?php echo serialize_block_attributes( $group ); // phpcs:ignore ?> -->
<div class="<?php echo esc_attr( $class ); ?>" style="<?php echo esc_attr( $style ); ?>"><!-- wp:group <?php echo serialize_block_attributes( $row ); // phpcs:ignore ?> -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":<?php echo (int) $width; ?>} /-->
<?php if ( ! get_theme_mod( 'coletivo_hide_sitetitle', 0 ) ) : ?>

<!-- wp:site-title {"level":0} /-->
<?php endif; ?>
<?php if ( ! get_theme_mod( 'coletivo_hide_tagline', 0 ) ) : ?>

<!-- wp:site-tagline {"fontSize":"small"} /-->
<?php endif; ?>
</div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"1.25rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:navigation {"layout":{"type":"flex","justifyContent":"right"}} /-->
<?php if ( $button ) : ?>

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $button['link'] ); ?>"><?php echo esc_html( $button['text'] ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php endif; ?>

<!-- wp:coletivo/scheme-toggle /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
