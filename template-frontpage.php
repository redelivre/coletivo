<?php
/**
 * Template Name: Frontpage
 *
 * @link https://developer.wordpress.org/themes/template-files-section/page-template-files/
 *
 * @package coletivo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header(); ?>

<div id="content" class="site-content">
	<main id="main" class="site-main" role="main">

        <?php
        do_action( 'coletivo_frontpage_before_section_parts' );

		if ( ! has_action( 'coletivo_frontpage_section_parts' ) ) {
			coletivo_render_sections();
		} else {
			do_action( 'coletivo_frontpage_section_parts' );
		}

        do_action( 'coletivo_frontpage_after_section_parts' );
		?>
	</main><!-- #main -->
</div><!-- #content -->

<?php get_footer();