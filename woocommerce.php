<?php
/**
 * The template for displaying all pages WooCommerce page.
 *
 * @package coletivo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header(); ?>

	<main id="content" class="site-content" role="main">

		<div class="page-header">
			<div class="container">
				<h1 class="entry-title"><?php woocommerce_page_title(); ?></h1>
			</div>
		</div>

		<?php echo coletivo_breadcrumb(); ?>

		<div id="content-inside" class="container no-sidebar">
			<div id="primary" class="content-area">
				<div id="main" class="site-main">

					<?php woocommerce_content(); ?>

				</div><!-- #main -->
			</div><!-- #primary -->
		</div><!--#content-inside -->
	</main><!-- #content -->

<?php get_footer(); ?>
