<?php
/**
 * Template Name: Blocks
 *
 * Page made only of blocks: without title and sidebar, with the full width of
 * the window available.
 *
 * @package coletivo
 * @since 2.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header(); ?>

<div id="content" class="site-content">
	<main id="main" class="site-main blocks-page" role="main">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<div class="entry-content">
					<?php
					ob_start();
					the_content();
					$content = ob_get_clean();
					// The page needs a main heading, even if it is not in the blocks.
					if ( '' !== coletivo_main_heading_level( $content ) ) {
						the_title( '<h1 class="screen-reader-text">', '</h1>' );
					}
					echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Printed by the_content().
					?>
				</div><!-- .entry-content -->
			</article><!-- #post-## -->
			<?php
		endwhile;
		?>
	</main><!-- #main -->
</div><!-- #content -->

<?php
get_footer();
