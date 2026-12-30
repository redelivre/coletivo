<?php

/**
 *Template Name: With Sidebar
 *
 * @package coletivo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header(); ?>

	<div id="content" class="site-content">
		<?php coletivo_page_title( 'h1', 'page-title', '<div class="page-header" role="region" aria-labelledby="page-title"><div class="container"><div class="entry-header">', '</div></div></div>' ); ?>
		<?php echo coletivo_breadcrumb(); ?>
		<div id="content-inside" class="container <?php echo esc_attr( coletivo_get_sidebar_class() ); ?>">
			<div id="primary" class="content-area">
				<main id="main" class="site-main" role="main">

					<?php while ( have_posts() ) : the_post(); ?>

						<?php get_template_part( 'template-parts/content', 'page' ); ?>

						<?php
							// If comments are open or we have at least one comment, load up the comment template.
							if ( comments_open() || get_comments_number() ) :
								comments_template();
							endif;
						?>

					<?php endwhile; // End of the loop. ?>

				</main><!-- #main -->
			</div><!-- #primary -->

			<?php get_sidebar('page'); ?>

		</div><!--#content-inside -->
	</div><!-- #content -->

<?php get_footer(); ?>
