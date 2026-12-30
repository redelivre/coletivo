<?php
/**
 * Show the widgets of the site as blocks, in the drafts and in the sidebar and
 * footer of the block mode.
 *
 * @package coletivo
 * @since 3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the widgets of an area as blocks.
 *
 * @param string $area  ID of the area.
 * @param int    $level Level of the titles.
 * @return string
 */
function coletivo_get_widgets_blocks( $area, $level = 2 ) {
	global $wp_widget_factory;
	$areas  = wp_get_sidebars_widgets();
	$blocks = array();
	foreach ( empty( $areas[ $area ] ) ? array() : (array) $areas[ $area ] as $widget ) {
		$parsed = wp_parse_widget_id( $widget );
		$object = isset( $parsed['number'] ) ? $wp_widget_factory->get_widget_object( $parsed['id_base'] ) : null;
		if ( ! $object ) {
			// Widgets without options, of old plugins, or of plugins turned off.
			if ( isset( $GLOBALS['wp_registered_widgets'][ $widget ] ) ) {
				$blocks[] = coletivo_block( 'legacy-widget', array( 'id' => $widget ) );
			}
			continue;
		}
		$options = $object->get_settings();
		if ( ! isset( $options[ $parsed['number'] ] ) ) {
			continue;
		}
		$options = $options[ $parsed['number'] ];
		$content = coletivo_convert_widget( $parsed['id_base'], $options );
		if ( null === $content ) {
			$blocks[] = coletivo_get_legacy_widget_block( $object, $options );
			continue;
		}
		$title    = isset( $options['title'] ) && 'block' !== $parsed['id_base'] ? $options['title'] : '';
		$blocks[] = coletivo_heading_block( esc_html( wp_strip_all_tags( $title ) ), $level, 'medium' );
		$blocks[] = $content;
	}
	return coletivo_join_blocks( $blocks );
}

/**
 * Keep a widget that has no block. It is still printed by its plugin.
 *
 * @param WP_Widget $object
 * @param array     $options
 * @return string
 */
function coletivo_get_legacy_widget_block( $object, $options ) {
	/* translators: %s: name of a widget */
	coletivo_converter_notes( sprintf( __( 'The widget "%s" has no block of its own and was kept as a widget.', 'coletivo' ), $object->name ) );
	$data = serialize( $options ); // phpcs:ignore -- Format used by WordPress in this block.
	return coletivo_block( 'legacy-widget', array(
		'idBase'   => $object->id_base,
		'instance' => array(
			'encoded' => base64_encode( $data ), // phpcs:ignore -- Same as above.
			'hash'    => wp_hash( $data ),
		),
	) );
}

/**
 * Convert the content of a widget of WordPress.
 *
 * @param string $type
 * @param array  $options
 * @return string|null Null when there is no equivalent block.
 */
function coletivo_convert_widget( $type, $options ) {
	$is     = function( $name ) use ( $options ) {
		return ! empty( $options[ $name ] );
	};
	$get    = function( $name, $default = '' ) use ( $options ) {
		return isset( $options[ $name ] ) && '' !== $options[ $name ] ? $options[ $name ] : $default;
	};
	$blocks = null;
	switch ( $type ) {
		case 'block':
			$blocks = $get( 'content' );
			break;
		case 'text':
			$blocks = coletivo_html_to_blocks( $get( 'text' ) );
			break;
		case 'custom_html':
			$blocks = coletivo_html_block( $get( 'content' ) );
			break;
		case 'search':
			$blocks = coletivo_block( 'search', array(
				'label'      => __( 'Search', 'coletivo' ),
				'showLabel'  => $is( 'title' ) ? false : null,
				'buttonText' => __( 'Search', 'coletivo' ),
			) );
			break;
		case 'categories':
			$blocks = coletivo_block( 'categories', array(
				'displayAsDropdown' => $is( 'dropdown' ),
				'showHierarchy'     => $is( 'hierarchical' ),
				'showPostCounts'    => $is( 'count' ),
			) );
			break;
		case 'archives':
			$blocks = coletivo_block( 'archives', array(
				'displayAsDropdown' => $is( 'dropdown' ),
				'showPostCounts'    => $is( 'count' ),
			) );
			break;
		case 'pages':
			$blocks = coletivo_block( 'page-list' );
			break;
		case 'calendar':
			$blocks = coletivo_block( 'calendar' );
			break;
		case 'meta':
			$blocks = coletivo_block( 'loginout' );
			break;
		case 'recent-posts':
			$blocks = coletivo_block( 'latest-posts', array(
				'postsToShow'     => max( 1, (int) $get( 'number', 5 ) ),
				'displayPostDate' => $is( 'show_date' ),
			) );
			break;
		case 'recent-comments':
			$blocks = coletivo_block( 'latest-comments', array(
				'commentsToShow' => max( 1, (int) $get( 'number', 5 ) ),
				'displayAvatar'  => false,
				'displayExcerpt' => false,
			) );
			break;
		case 'tag_cloud':
			$blocks = coletivo_block( 'tag-cloud', array( 'taxonomy' => $get( 'taxonomy', 'post_tag' ) ) );
			break;
		case 'rss':
			$blocks = coletivo_block( 'rss', array(
				'feedURL'        => $get( 'url' ),
				'itemsToShow'    => max( 1, (int) $get( 'items', 5 ) ),
				'displayExcerpt' => $is( 'show_summary' ),
				'displayAuthor'  => $is( 'show_author' ),
				'displayDate'    => $is( 'show_date' ),
			) );
			break;
		case 'nav_menu':
			$menu   = wp_get_nav_menu_object( $get( 'nav_menu', 0 ) );
			$links  = $menu && class_exists( 'WP_Classic_To_Block_Menu_Converter' ) ? WP_Classic_To_Block_Menu_Converter::convert( $menu ) : '';
			$blocks = is_string( $links ) && '' !== $links ? coletivo_block( 'navigation', array(
				'overlayMenu' => 'never',
				'ariaLabel'   => $get( 'title', $menu->name ),
				'layout'      => array( 'type' => 'flex', 'orientation' => 'vertical' ),
			), $links ) : '';
			break;
		case 'media_image':
			$link   = $get( 'link_type', 'custom' );
			$blocks = coletivo_image_block( array( 'id' => $get( 'attachment_id', 0 ), 'url' => $get( 'url' ) ), array(
				'alt'   => $get( 'alt', null ),
				'size'  => 'custom' === $get( 'size', 'large' ) ? 'full' : $get( 'size', 'large' ),
				'link'  => 'none' === $link ? '' : $get( 'link_url' ),
				'blank' => $is( 'link_target_blank' ),
			) );
			break;
		case 'media_gallery':
			$images = array();
			foreach ( wp_parse_id_list( $get( 'ids', array() ) ) as $id ) {
				$images[] = coletivo_image_block( $id );
			}
			$images  = array_filter( $images );
			$columns = min( 8, max( 1, (int) $get( 'columns', 3 ) ) );
			$blocks  = $images ? coletivo_block( 'gallery', array( 'columns' => $columns, 'linkTo' => 'none' ), "\n<figure class=\"wp-block-gallery has-nested-images columns-" . $columns . ' is-cropped">' . coletivo_join_blocks( $images ) . "</figure>\n" ) : '';
			break;
		case 'media_video':
			$url    = $is( 'attachment_id' ) ? wp_get_attachment_url( $options['attachment_id'] ) : '';
			$blocks = coletivo_video_block( $url ? $url : $get( 'url' ) );
			break;
		case 'media_audio':
			$url    = $is( 'attachment_id' ) ? wp_get_attachment_url( $options['attachment_id'] ) : '';
			$url    = esc_url( $url ? $url : $get( 'url' ) );
			$blocks = $url ? coletivo_block( 'audio', array(), "\n<figure class=\"wp-block-audio\"><audio controls src=\"" . $url . "\"></audio></figure>\n" ) : '';
			break;
	}
	/**
	 * Filter the blocks of a widget, to convert the ones of a plugin.
	 *
	 * @param string|null $blocks  Null when there is no equivalent block.
	 * @param string      $type    Base of the ID of the widget.
	 * @param array       $options
	 */
	return apply_filters( 'coletivo_widget_blocks', $blocks, $type, $options );
}

/**
 * Get the widgets of the footer as blocks.
 *
 * @return string
 */
function coletivo_get_footer_widgets_blocks() {
	$items = array();
	foreach ( array( 'footer-1', 'footer-2', 'footer-3', 'footer-4' ) as $area ) {
		$items[] = coletivo_group_block( coletivo_get_widgets_blocks( $area ) );
	}
	$items = array_filter( $items );
	return $items ? coletivo_group_block( coletivo_join_blocks( $items ), array(
		'align'     => 'wide',
		'className' => 'alignwide footer-widgets',
		'layout'    => coletivo_get_grid_layout( count( $items ) ),
	) ) : '';
}
