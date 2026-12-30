<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$coletivo_hero_id         = get_theme_mod( 'coletivo_hero_id', esc_html__('hero', 'coletivo') );
$coletivo_hero_disable    = get_theme_mod( 'coletivo_hero_disable' ) == 1 ? true : false ;
$coletivo_hero_fullscreen = get_theme_mod( 'coletivo_hero_fullscreen' );
$coletivo_hero_pdtop      = get_theme_mod( 'coletivo_hero_pdtop', '10' );
$coletivo_hero_pdbotom    = get_theme_mod( 'coletivo_hero_pdbotom', '10' );

if ( coletivo_is_selective_refresh() ) {
    $coletivo_hero_disable = false;
}

$hero_content_style = '';
if ( $coletivo_hero_fullscreen != '1' ) {
	$hero_content_style = ' style="padding-top: '. floatval( $coletivo_hero_pdtop ) .'%; padding-bottom: '. floatval( $coletivo_hero_pdbotom ) .'%;"';
}

$_images = get_theme_mod('coletivo_hero_images');
if (is_string($_images)) {
	$_images = json_decode($_images, true);
}

if (empty($_images) || !is_array($_images)) {
    $_images = array(  );
}

$images = array();

foreach ( $_images as $m ) {
	$m = wp_parse_args($m, array('image' => ''));
	$_u = coletivo_get_media_url($m['image']);
	if ( $_u ) {
		$images[] = $_u;
	}
}

if ( empty( $images ) ){
	$images = array( get_template_directory_uri().'/assets/images/coletivo1.jpg' );
}

$variation   = coletivo_get_variation( 'hero' );
// The photo only moves when it is behind the whole section.
$is_parallax = get_theme_mod( 'coletivo_hero_parallax' ) == 1 && ! empty( $images ) && ! in_array( $variation, array( 'split', 'color' ), true );

if ( $is_parallax ) {
    echo '<div id="parallax-hero" class="parallax-hero parallax-window" data-over-scroll-fix="true" data-z-index="1" data-speed="0.3" data-image-src="'.esc_url( $images[0] ).'" data-parallax="scroll" data-position="center" data-bleed="0">';
}

?>
<?php if ( ! $coletivo_hero_disable && ! empty ( $images ) ) : ?>
	<section id="<?php if ($coletivo_hero_id != '') echo esc_attr( $coletivo_hero_id ); ?>" <?php do_action( 'coletivo_section_atts', 'hero' ); ?> class="hero-slideshow-wrapper <?php if ($coletivo_hero_fullscreen == 1) {
		echo 'hero-slideshow-fullscreen';
	} else {
		echo 'hero-slideshow-normal';
	}
	if ( 'default' !== $variation ) {
		echo ' hero-variation-' . esc_attr( $variation );
	} ?>">
		<?php
		$layout = get_theme_mod( 'coletivo_hero_layout', 1 );

		switch( $layout ) {
			case 2:
				$hcl2_content =  get_theme_mod( 'coletivo_hcl2_content', wp_kses_post( '<h1>Business Website'."\n".'Made Simple.</h1>'."\n".'We provide creative solutions to clients around the world,'."\n".'creating things that get attention and meaningful.'."\n\n".'<a class="btn btn-secondary-outline btn-lg" href="#">Get Started</a>' ) );
				$hcl2_image   =  get_theme_mod( 'coletivo_hcl2_image', get_template_directory_uri().'/assets/images/onepress_responsive.png' );
				?>
				<div class="container"<?php echo $hero_content_style; ?>>
					<div class="hero__content hero-content-style<?php echo esc_attr( $layout ); ?> row">
						<div class="col-md-12 col-lg-6">
							<?php if ( $hcl2_content ) { echo '<div class="hcl2-content">'.apply_filters( 'the_content', wp_kses_post( $hcl2_content ) ).'</div>' ; }; ?>
						</div>
						<div class="col-md-12 col-lg-6">
							<?php if ( $hcl2_image ) { echo '<img class="hcl2-image" src="'.esc_url( $hcl2_image ).'" alt="">' ; }; ?>
						</div>
					</div>
				</div>
				<?php
			break;
			default:
				$hcl1_largetext  = get_theme_mod( 'coletivo_hcl1_largetext', wp_kses_post('We are WordPress <span class="js-rotating">Free | Responsive | Perfect</span>', 'coletivo' ));
				$hcl1_smalltext  = get_theme_mod( 'coletivo_hcl1_smalltext', wp_kses_post('Morbi tempus porta nunc <strong>pharetra quisque</strong> ligula imperdiet posuere<br> vitae felis proin sagittis leo ac tellus blandit sollicitudin quisque vitae placerat.', 'coletivo') );
				$hcl1_btn1_text  = get_theme_mod( 'coletivo_hcl1_btn1_text', esc_html__('Our Services', 'coletivo') );
				$hcl1_btn1_link  = get_theme_mod( 'coletivo_hcl1_btn1_link', esc_url( home_url( '/' )).esc_html__('#services', 'coletivo') );
				$hcl1_btn2_text  = get_theme_mod( 'coletivo_hcl1_btn2_text', esc_html__('Get Started', 'coletivo') );
				$hcl1_btn2_link  = get_theme_mod( 'coletivo_hcl1_btn2_link', esc_url( home_url( '/' )).esc_html__('#contact', 'coletivo') );

                $btn_1_style = get_theme_mod( 'coletivo_hcl1_btn1_style', 'btn-theme-primary' );
                $btn_2_style = get_theme_mod( 'coletivo_hcl1_btn2_style', 'btn-secondary-outline' );
				?>
				<div class="container"<?php echo $hero_content_style; ?>>
					<div class="hero__content hero-content-style<?php echo esc_attr( $layout ); ?>">
						<?php if ($hcl1_largetext != '') echo '<h2 class="hero-large-text"' . coletivo_main_heading_level() . '>' . wp_kses_post($hcl1_largetext) . '</h2>'; ?>
						<?php if ($hcl1_smalltext != '') echo '<p class="hero-small-text"> ' . wp_kses_post( $hcl1_smalltext ) . '</p>' ?>
						<?php if ($hcl1_btn1_text != '' && $hcl1_btn1_link != '') echo '<a href="' . esc_url($hcl1_btn1_link) . '" class="btn '.esc_attr( $btn_1_style ).' btn-lg"' . ( get_theme_mod( 'coletivo_hcl1_btn1_blank' ) == 1 ? ' target="_blank" rel="noopener noreferrer"' : '' ) . '>' . wp_kses_post($hcl1_btn1_text) . '</a>'; ?>
						<?php if ($hcl1_btn2_text != '' && $hcl1_btn2_link != '') echo '<a href="' . esc_url($hcl1_btn2_link) . '" class="btn '.esc_attr( $btn_2_style ).' btn-lg"' . ( get_theme_mod( 'coletivo_hcl1_btn2_blank' ) == 1 ? ' target="_blank" rel="noopener noreferrer"' : '' ) . '>' . wp_kses_post($hcl1_btn2_text) . '</a>'; ?>
					</div>
				</div>
				<?php
		}

		if ( ! empty ( $images) && ! $is_parallax && 'color' !== $variation ) {
			?>
			<script>
				jQuery(document).ready(function () {
					jQuery(document.getElementById(<?php echo wp_json_encode( $coletivo_hero_id ); ?>) || '.hero-slideshow-wrapper').backstretch(<?php echo wp_json_encode( array_map( 'esc_url_raw', $images ) ) ?>, {
						fade: 750,
						duration: 5000
					});
				});
			</script>
			<?php
		}
	?>
	</section>
<?php endif;

if ( $is_parallax ) {
    echo '</div>'; // end parallax
}
