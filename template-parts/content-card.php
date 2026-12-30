<?php
/**
 * Template part for displaying posts as cards or as a grid of images.
 *
 * @package coletivo
 * @since 2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<article <?php post_class( 'post-card' ); ?>>
	<a class="post-card-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'coletivo-medium', array( 'alt' => '' ) );
		} else {
			echo '<img alt="" src="' . esc_url( get_template_directory_uri() . '/assets/images/placholder2.png' ) . '">';
		}
		?>
	</a>
	<div class="post-card-content">
		<?php the_title( '<h3 class="post-card-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h3>' ); ?>
		<div class="post-card-excerpt"><?php the_excerpt(); ?></div>
	</div>
</article>
