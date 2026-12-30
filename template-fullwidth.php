<?php
/**
 * Template Name: Full Width
 *
 * @link https://developer.wordpress.org/themes/template-files-section/page-template-files/
 *
 * @package coletivo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header(); ?>

<?php if ( has_post_thumbnail() && $img = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full', true ) ) : ?>
	<div class="page-fullheader">
		<img src="<?php echo esc_url( $img[0] ); ?>" alt="<?php echo esc_attr( coletivo_get_header_image_alt() ); ?>">
	</div><!-- .page-fullheader -->
<?php endif; ?>

<main id="content" class="container" role="main">
	<?php coletivo_page_title( 'h2', 'fullheader-title' ); ?>
		<div id="fullwidth" class="content-area">
				
			<?php
			while ( have_posts() ) : the_post();
				get_template_part( 'template-parts/content', 'page' );
				// If comments are open or we have at least one comment, load up the comment template.
				if ( comments_open() || get_comments_number() ) :
					comments_template();
				endif;
			endwhile; // End of the loop.
			?>

		</div><!-- #fullwidth -->
</main><!-- #content -->

<?php get_footer();