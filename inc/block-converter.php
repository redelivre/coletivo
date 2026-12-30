<?php
/**
 * Create a draft made of blocks with the sections filled in the Customizer.
 *
 * Nothing is changed in the original page or in its options: the draft is a
 * copy, that can be edited, published or deleted.
 *
 * @package coletivo
 * @since 3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Blocks
------------------------------*/

/**
 * Get the code of a block.
 *
 * @param string $name  Without "core/".
 * @param array  $attrs
 * @param string $html
 * @return string
 */
function coletivo_block( $name, $attrs = array(), $html = '' ) {
	return get_comment_delimited_block_content( $name, array_filter( $attrs, function( $value ) {
		return null !== $value && '' !== $value && array() !== $value;
	} ), $html );
}

/**
 * Put blocks one after the other, without the empty ones.
 *
 * @param array $blocks
 * @return string
 */
function coletivo_join_blocks( $blocks ) {
	return implode( "\n\n", array_filter( array_map( 'trim', $blocks ), 'strlen' ) );
}

/**
 * Keep only the HTML accepted inside of a line of text.
 *
 * @param string $html
 * @return string
 */
function coletivo_get_inline_html( $html ) {
	$link = array( 'href' => true, 'target' => true, 'rel' => true );
	$html = wp_kses( str_replace( array( '<br/>', '<br />' ), '<br>', (string) $html ), array(
		'a'      => $link,
		'br'     => array(),
		'code'   => array(),
		'em'     => array(),
		'i'      => array(),
		'b'      => array(),
		'mark'   => array(),
		's'      => array(),
		'span'   => array( 'class' => true ),
		'strong' => array(),
		'sub'    => array(),
		'sup'    => array(),
	) );
	// <b> and <i> are other formats for the editor.
	$html = preg_replace( array( '#<(/?)b>#', '#<(/?)i>#' ), array( '<$1strong>', '<$1em>' ), str_replace( '<br />', '<br>', $html ) );
	// The editor removes the formats without text, like the icons.
	do {
		$html = preg_replace( '#<(a|code|em|mark|s|span|strong|sub|sup)(\s[^>]*)?>\s*</\1>#', '', $html, -1, $count );
	} while ( $count );
	return trim( preg_replace( '/\s+/', ' ', $html ) );
}

/**
 * Get a paragraph.
 *
 * @param string $html Text with links and simple formats.
 * @param string $size Slug of a font size.
 * @return string
 */
function coletivo_paragraph_block( $html, $size = '' ) {
	$html = coletivo_get_inline_html( $html );
	if ( '' === $html ) {
		return '';
	}
	return coletivo_block( 'paragraph', array( 'fontSize' => $size ), "\n<p" . ( $size ? ' class="has-' . $size . '-font-size"' : '' ) . '>' . $html . "</p>\n" );
}

/**
 * Get a heading.
 *
 * @param string $html  Text with links and simple formats.
 * @param int    $level
 * @param string $size  Slug of a font size.
 * @return string
 */
function coletivo_heading_block( $html, $level = 2, $size = '' ) {
	$html = coletivo_get_inline_html( $html );
	if ( '' === $html ) {
		return '';
	}
	return coletivo_block( 'heading', array(
		'level'    => 2 === $level ? null : $level,
		'fontSize' => $size,
	), "\n<h" . $level . ' class="wp-block-heading' . ( $size ? ' has-' . $size . '-font-size' : '' ) . '">' . $html . '</h' . $level . ">\n" );
}

/**
 * Get a group.
 *
 * @param string $inner Blocks.
 * @param array  $attrs "className" and "layout", between others without HTML.
 * @return string
 */
function coletivo_group_block( $inner, $attrs = array() ) {
	if ( '' === $inner ) {
		return '';
	}
	$class = 'wp-block-group' . ( empty( $attrs['className'] ) ? '' : ' ' . $attrs['className'] );
	$style = '';
	if ( isset( $attrs['style']['spacing']['margin']['top'] ) ) {
		$style = ' style="margin-top:' . $attrs['style']['spacing']['margin']['top'] . '"';
	}
	return coletivo_block( 'group', $attrs + array( 'layout' => array( 'type' => 'default' ) ), "\n<div class=\"" . esc_attr( $class ) . '"' . $style . '>' . $inner . "</div>\n" );
}

/**
 * Get items side by side, with fewer columns in the small screens.
 *
 * @param array  $items   Blocks of each item.
 * @param int    $columns
 * @param string $class
 * @return string
 */
function coletivo_grid_block( $items, $columns, $class = '' ) {
	return coletivo_group_block( coletivo_join_blocks( $items ), array(
		'className' => $class,
		'style'     => array( 'spacing' => array( 'margin' => array( 'top' => '2.5rem' ) ) ),
		'layout'    => coletivo_get_grid_layout( $columns ),
	) );
}

/**
 * Get the layout of a grid.
 *
 * @param int $columns
 * @return array
 */
function coletivo_get_grid_layout( $columns ) {
	$columns = min( 6, max( 1, (int) $columns ) );
	$widths  = array( 1 => '100%', 2 => '20rem', 3 => '16rem', 4 => '13rem', 5 => '9rem', 6 => '8rem' );
	return array(
		'type'               => 'grid',
		'columnCount'        => $columns,
		'minimumColumnWidth' => $widths[ $columns ],
	);
}

/**
 * Get an image.
 *
 * @param array|int|string $media Image of the Customizer, ID or address.
 * @param array            $args  "alt", "link", "blank", "size", "ratio" and "lightbox".
 * @return string
 */
function coletivo_image_block( $media, $args = array() ) {
	$args = wp_parse_args( $args, array( 'alt' => null, 'link' => '', 'blank' => false, 'size' => 'large', 'ratio' => '', 'lightbox' => false ) );
	if ( ! is_array( $media ) ) {
		$media = is_numeric( $media ) ? array( 'id' => $media ) : array( 'url' => $media );
	}
	$id  = isset( $media['id'] ) ? absint( $media['id'] ) : 0;
	$url = $id ? wp_get_attachment_image_url( $id, $args['size'] ) : '';
	if ( ! $url ) {
		$id  = 0;
		$url = isset( $media['url'] ) ? $media['url'] : '';
	}
	if ( ! $url ) {
		return '';
	}
	$alt   = null === $args['alt'] ? ( $id ? get_post_meta( $id, '_wp_attachment_image_alt', true ) : '' ) : $args['alt'];
	$link  = esc_url( $args['link'] );
	$style = $args['ratio'] ? ' style="aspect-ratio:' . $args['ratio'] . ';object-fit:cover"' : '';
	$html  = '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '"' . ( $id ? ' class="wp-image-' . $id . '"' : '' ) . $style . '/>';
	if ( $link ) {
		$html = '<a href="' . $link . '"' . ( $args['blank'] ? ' target="_blank" rel="noreferrer noopener"' : '' ) . '>' . $html . '</a>';
	}
	return coletivo_block( 'image', array(
		'lightbox'        => $args['lightbox'] ? array( 'enabled' => true ) : null,
		'id'              => $id ? $id : null,
		'aspectRatio'     => $args['ratio'],
		'scale'           => $args['ratio'] ? 'cover' : '',
		'sizeSlug'        => $args['size'],
		'linkDestination' => $link ? 'custom' : 'none',
	), "\n<figure class=\"wp-block-image size-" . $args['size'] . '">' . $html . "</figure>\n" );
}

/**
 * Get buttons.
 *
 * @param array $buttons List of arrays with "text", "link", "outline" and "blank".
 * @param array $layout
 * @return string
 */
function coletivo_buttons_block( $buttons, $layout = array() ) {
	$html = array();
	foreach ( $buttons as $button ) {
		$text = coletivo_get_inline_html( wp_strip_all_tags( $button['text'] ) );
		$link = esc_url( $button['link'] );
		if ( '' === $text || ! $link ) {
			continue;
		}
		$class  = empty( $button['outline'] ) ? '' : 'is-style-outline';
		$html[] = coletivo_block( 'button', array( 'className' => $class ), "\n<div class=\"wp-block-button" . ( $class ? ' ' . $class : '' ) . '"><a class="wp-block-button__link wp-element-button" href="' . $link . '"' . ( empty( $button['blank'] ) ? '' : ' target="_blank" rel="noreferrer noopener"' ) . '>' . $text . "</a></div>\n" );
	}
	return $html ? coletivo_block( 'buttons', array( 'layout' => $layout ), "\n<div class=\"wp-block-buttons\">" . coletivo_join_blocks( $html ) . "</div>\n" ) : '';
}

/**
 * Get a shortcode.
 *
 * @param string $shortcode
 * @return string
 */
function coletivo_shortcode_block( $shortcode ) {
	return '' === trim( $shortcode ) ? '' : coletivo_block( 'shortcode', array(), "\n" . trim( $shortcode ) . "\n" );
}

/**
 * Get a video of the media library or of a site, like YouTube.
 *
 * @param string $url
 * @return string
 */
function coletivo_video_block( $url ) {
	$url = esc_url_raw( trim( $url ) );
	if ( ! $url ) {
		return '';
	}
	if ( preg_match( '/\.(mp4|m4v|webm|ogv)$/i', (string) wp_parse_url( $url, PHP_URL_PATH ) ) ) {
		return coletivo_block( 'video', array(), "\n<figure class=\"wp-block-video\"><video controls src=\"" . esc_url( $url ) . "\"></video></figure>\n" );
	}
	$host = (string) wp_parse_url( $url, PHP_URL_HOST );
	$name = preg_match( '/(^|\.)(youtube\.com|youtu\.be)$/', $host ) ? 'youtube' : ( preg_match( '/(^|\.)vimeo\.com$/', $host ) ? 'vimeo' : '' );
	if ( ! $name ) {
		return coletivo_block( 'embed', array( 'url' => $url ), "\n<figure class=\"wp-block-embed\"><div class=\"wp-block-embed__wrapper\">\n" . esc_html( $url ) . "\n</div></figure>\n" );
	}
	return coletivo_block( 'embed', array(
		'url'              => $url,
		'type'             => 'video',
		'providerNameSlug' => $name,
		'responsive'       => true,
		'className'        => 'wp-embed-aspect-16-9 wp-has-aspect-ratio',
	), "\n<figure class=\"wp-block-embed is-type-video is-provider-$name wp-block-embed-$name wp-embed-aspect-16-9 wp-has-aspect-ratio\"><div class=\"wp-block-embed__wrapper\">\n" . esc_html( $url ) . "\n</div></figure>\n" );
}

/* Texts with HTML
------------------------------*/

/**
 * Convert the HTML of a text field into blocks.
 *
 * What has no block is kept in a block of HTML.
 *
 * @param string $html
 * @param string $size Font size of the paragraphs.
 * @return string
 */
function coletivo_html_to_blocks( $html, $size = '' ) {
	$html = trim( (string) $html );
	if ( '' === $html || has_blocks( $html ) ) {
		return $html;
	}
	$html = shortcode_unautop( wpautop( $html ) );
	if ( ! class_exists( 'DOMDocument' ) ) {
		return coletivo_html_block( $html );
	}
	$document = new DOMDocument();
	$errors   = libxml_use_internal_errors( true );
	$document->loadHTML( '<?xml encoding="utf-8"?><html><body>' . $html . '</body></html>' );
	libxml_clear_errors();
	libxml_use_internal_errors( $errors );
	$body   = $document->getElementsByTagName( 'body' )->item( 0 );
	$blocks = array();
	foreach ( $body ? $body->childNodes : array() as $node ) {
		$blocks[] = coletivo_node_to_block( $node, $size );
	}
	return coletivo_join_blocks( $blocks );
}

/**
 * Get a block of HTML.
 *
 * @param string $html
 * @return string
 */
function coletivo_html_block( $html ) {
	return '' === trim( $html ) ? '' : coletivo_block( 'html', array(), "\n" . trim( $html ) . "\n" );
}

/**
 * Get the HTML inside of an element.
 *
 * @param DOMNode $node
 * @return string
 */
function coletivo_get_inner_html( $node ) {
	$html = '';
	foreach ( $node->childNodes as $child ) {
		$html .= $node->ownerDocument->saveHTML( $child );
	}
	return trim( $html );
}

/**
 * Check if an element only has text and simple formats.
 *
 * @param DOMNode $node
 * @return bool
 */
function coletivo_is_inline_node( $node ) {
	$inline = array( 'a', 'abbr', 'b', 'br', 'code', 'del', 'em', 'i', 'ins', 'mark', 's', 'small', 'span', 'strong', 'sub', 'sup', 'u' );
	foreach ( $node->childNodes as $child ) {
		if ( XML_ELEMENT_NODE === $child->nodeType && ( ! in_array( $child->nodeName, $inline, true ) || ! coletivo_is_inline_node( $child ) ) ) {
			return false;
		}
	}
	return true;
}

/**
 * Convert an element into a block.
 *
 * @param DOMNode $node
 * @param string  $size Font size of the paragraphs.
 * @return string
 */
function coletivo_node_to_block( $node, $size = '' ) {
	$text = trim( $node->textContent );
	if ( XML_TEXT_NODE === $node->nodeType ) {
		return preg_match( '/^\[.+\]$/s', $text ) ? coletivo_shortcode_block( $text ) : coletivo_paragraph_block( esc_html( $text ), $size );
	}
	if ( XML_ELEMENT_NODE !== $node->nodeType ) {
		return '';
	}
	$name  = $node->nodeName;
	$inner = coletivo_get_inner_html( $node );
	if ( 'p' === $name ) {
		if ( preg_match( '/^\[.+\]$/s', $text ) ) {
			return coletivo_shortcode_block( $text );
		}
		$elements = array_filter( iterator_to_array( $node->childNodes ), function( $child ) {
			return XML_ELEMENT_NODE === $child->nodeType ? 'br' !== $child->nodeName : '' !== trim( $child->textContent );
		} );
		$buttons  = array();
		$images   = array();
		foreach ( $elements as $child ) {
			if ( 'a' === $child->nodeName && preg_match( '/(^|\s)btn(\s|$)/', $child->getAttribute( 'class' ) ) ) {
				$buttons[] = array(
					'text'    => $child->textContent,
					'link'    => $child->getAttribute( 'href' ),
					'outline' => false !== strpos( $child->getAttribute( 'class' ), 'outline' ),
					'blank'   => '_blank' === $child->getAttribute( 'target' ),
				);
			} elseif ( 'img' === $child->nodeName || ( 'a' === $child->nodeName && 1 === $child->childNodes->length && 'img' === $child->firstChild->nodeName ) ) {
				$image    = 'img' === $child->nodeName ? $child : $child->firstChild;
				$images[] = coletivo_image_block( array( 'url' => $image->getAttribute( 'src' ) ), array(
					'alt'   => $image->getAttribute( 'alt' ),
					'link'  => 'a' === $child->nodeName ? $child->getAttribute( 'href' ) : '',
					'blank' => 'a' === $child->nodeName && '_blank' === $child->getAttribute( 'target' ),
				) );
			}
		}
		if ( $elements && count( $elements ) === count( $buttons ) ) {
			return coletivo_buttons_block( $buttons );
		}
		if ( $elements && count( $elements ) === count( $images ) ) {
			return coletivo_join_blocks( $images );
		}
		if ( coletivo_is_inline_node( $node ) ) {
			return coletivo_paragraph_block( $inner, $size );
		}
	} elseif ( preg_match( '/^h([1-6])$/', $name, $match ) && coletivo_is_inline_node( $node ) ) {
		return coletivo_heading_block( $inner, (int) $match[1] );
	} elseif ( 'ul' === $name || 'ol' === $name ) {
		$list = coletivo_list_block( $node );
		if ( $list ) {
			return $list;
		}
	} elseif ( 'blockquote' === $name ) {
		$blocks = array();
		foreach ( $node->childNodes as $child ) {
			$blocks[] = coletivo_node_to_block( $child );
		}
		return coletivo_block( 'quote', array(), "\n<blockquote class=\"wp-block-quote\">" . coletivo_join_blocks( $blocks ) . "</blockquote>\n" );
	} elseif ( 'hr' === $name ) {
		return coletivo_block( 'separator', array(), "\n<hr class=\"wp-block-separator has-alpha-channel-opacity\"/>\n" );
	}
	return coletivo_html_block( $node->ownerDocument->saveHTML( $node ) );
}

/**
 * Convert a list.
 *
 * @param DOMNode $node
 * @return string Empty when some item can not be in the block.
 */
function coletivo_list_block( $node ) {
	$items = array();
	foreach ( $node->childNodes as $item ) {
		if ( XML_ELEMENT_NODE !== $item->nodeType ) {
			continue;
		}
		$html  = '';
		$lists = array();
		foreach ( 'li' === $item->nodeName ? iterator_to_array( $item->childNodes ) : array() as $child ) {
			if ( in_array( $child->nodeName, array( 'ul', 'ol' ), true ) ) {
				$lists[] = coletivo_list_block( $child );
				continue;
			}
			$html .= $node->ownerDocument->saveHTML( $child );
			if ( $child->hasChildNodes() && ! coletivo_is_inline_node( $child ) || in_array( $child->nodeName, array( 'p', 'div', 'img', 'iframe' ), true ) ) {
				return '';
			}
		}
		if ( 'li' !== $item->nodeName || in_array( '', $lists, true ) ) {
			return '';
		}
		$items[] = coletivo_block( 'list-item', array(), "\n<li>" . coletivo_get_inline_html( $html ) . implode( '', $lists ) . "</li>\n" );
	}
	$tag = $node->nodeName;
	return coletivo_block( 'list', array( 'ordered' => 'ol' === $tag ? true : null ), "\n<$tag class=\"wp-block-list\">" . coletivo_join_blocks( $items ) . "</$tag>\n" );
}

/* Parts of the sections
------------------------------*/

/**
 * Keep what could not be converted, to tell the user.
 *
 * @param string|null $note Text to add, or null to get the list and clean it.
 * @return array
 */
function coletivo_converter_notes( $note = null ) {
	static $notes = array();
	if ( null !== $note ) {
		$notes[] = $note;
		return $notes;
	}
	$all   = array_values( array_unique( $notes ) );
	$notes = array();
	return $all;
}

/**
 * Get the title area of a section.
 *
 * @param string $type
 * @param string $title    Title used when it was never changed.
 * @param string $subtitle Subtitle used when it was never changed.
 * @return string
 */
function coletivo_section_title_blocks( $type, $title = '', $subtitle = '' ) {
	return coletivo_group_block( coletivo_join_blocks( array(
		coletivo_paragraph_block( esc_html( get_theme_mod( 'coletivo_' . $type . '_subtitle', $subtitle ) ), 'small' ),
		coletivo_heading_block( esc_html( get_theme_mod( 'coletivo_' . $type . '_title', $title ) ), 2, 'x-large' ),
		coletivo_html_to_blocks( wp_kses_post( get_theme_mod( 'coletivo_' . $type . '_desc', '' ) ), 'medium' ),
	) ), array( 'layout' => array( 'type' => 'constrained', 'contentSize' => '640px', 'justifyContent' => 'left' ) ) );
}

/**
 * Get the anchor of a section, used by the menu.
 *
 * @param string $type
 * @return string
 */
function coletivo_get_section_anchor( $type ) {
	// The default names are translated in the templates of the sections.
	$default = in_array( $type, array( 'content', 'counter', 'partners', 'store', 'videolightbox', 'widgets' ), true ) ? $type : translate( $type, 'coletivo' );
	return preg_replace( '/\s+/', '-', trim( get_theme_mod( 'coletivo_' . $type . '_id', $default ) ) );
}

/**
 * Check if the section has colors chosen in the Customizer.
 *
 * @param string $type
 * @return bool
 */
function coletivo_has_own_section_colors( $type ) {
	return (bool) coletivo_get_section_style( $type );
}

/**
 * Put the blocks of a section inside of its group.
 *
 * @param string $type
 * @param string $inner
 * @param string $background Color of the palette used without the Customizer.
 * @return string
 */
function coletivo_section_block( $type, $inner, $background = '' ) {
	if ( '' === $inner ) {
		return '';
	}
	$own    = coletivo_get_section_style( $type );
	$anchor = coletivo_get_section_anchor( $type );
	$space  = 'clamp(3.5rem, 8vw, 7rem)';
	$attrs  = array(
		'align'  => 'full',
		'style'  => array( 'spacing' => array( 'padding' => array( 'top' => $space, 'right' => '1rem', 'bottom' => $space, 'left' => '1rem' ) ) ),
		'anchor' => $anchor,
		'layout' => array( 'type' => 'constrained', 'contentSize' => '1110px' ),
	);
	$class  = 'wp-block-group alignfull';
	$css    = 'padding-top:' . $space . ';padding-right:1rem;padding-bottom:' . $space . ';padding-left:1rem';
	if ( isset( $own['bg_color'] ) && ! isset( $own['text_color'] ) ) {
		// It is also read in the dark mode, that changes the color of the texts.
		$own['text_color'] = coletivo_get_luminance( $own['bg_color'] ) > 0.3 ? '#10181b' : '#ffffff';
	}
	if ( isset( $own['bg_image'] ) ) {
		$attrs['style']['background'] = array(
			'backgroundImage' => array( 'url' => $own['bg_image'], 'source' => 'file' ),
			'backgroundSize'  => 'cover',
		);
	}
	if ( isset( $own['text_color'] ) ) {
		$attrs['style']['color']['text'] = $own['text_color'];

		$class .= ' has-text-color';
		$css    = 'color:' . $own['text_color'] . ';' . $css;
	} elseif ( 'secondary' === $background && ! isset( $own['bg_image'] ) ) {
		$attrs['textColor'] = coletivo_get_secondary_text_slug();

		$class .= ' has-' . $attrs['textColor'] . '-color has-text-color';
	}
	if ( isset( $own['bg_color'] ) ) {
		$attrs['style']['color']['background'] = $own['bg_color'];

		$class .= ' has-background';
		$css    = 'background-color:' . $own['bg_color'] . ';' . $css;
	} elseif ( $background && ! isset( $own['bg_image'] ) ) {
		$attrs['backgroundColor'] = $background;

		$class .= ' has-' . $background . '-background-color has-background';
	}
	return coletivo_block( 'group', $attrs, "\n<div" . ( $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '' ) . ' class="' . esc_attr( $class ) . '" style="' . esc_attr( $css ) . '">' . $inner . "</div>\n" );
}

/**
 * Get a card, or only its blocks together over the own colors of a section.
 *
 * @param string $type
 * @param array  $blocks
 * @return string
 */
function coletivo_card_block( $type, $blocks ) {
	$style = coletivo_get_variation( 'cards' );
	$class = 'is-style-coletivo-card' . ( in_array( $style, array( 'shadow', 'filled' ), true ) ? ' card-' . $style : '' );
	return coletivo_group_block( coletivo_join_blocks( $blocks ), array(
		'className' => 'plain' === $style || coletivo_has_own_section_colors( $type ) ? '' : $class,
	) );
}

/**
 * Get the icon or the image of an item.
 *
 * @param array $item
 * @return string
 */
function coletivo_item_media_block( $item ) {
	if ( isset( $item['icon_type'] ) && 'image' === $item['icon_type'] && ! empty( $item['image'] ) ) {
		return coletivo_image_block( $item['image'], array( 'alt' => '', 'size' => 'medium' ) );
	}
	$icon = empty( $item['icon'] ) ? '' : coletivo_icon_class( $item['icon'] );
	return $icon ? coletivo_block( 'coletivo/icon', array( 'icon' => $icon ) ) : '';
}

/**
 * Get a title with an optional link.
 *
 * @param string $text
 * @param string $link
 * @param string $size Slug of a font size.
 * @return string
 */
function coletivo_item_title_block( $text, $link = '', $size = '' ) {
	$link = esc_url( $link );
	$text = esc_html( $text );
	return coletivo_heading_block( $link && '' !== $text ? '<a href="' . $link . '">' . $text . '</a>' : $text, 3, $size );
}

/**
 * Get a list of posts.
 *
 * @param array  $query   Changes in the query of the block.
 * @param string $layout  "list", "cards" or "grid".
 * @param int    $columns
 * @return string
 */
function coletivo_query_block( $query, $layout, $columns ) {
	$text = coletivo_join_blocks( array(
		coletivo_block( 'post-title', array( 'level' => 3, 'isLink' => true ) ),
		'grid' === $layout ? '' : coletivo_block( 'post-excerpt', array( 'excerptLength' => 20 ) ),
	) );
	if ( in_array( $layout, array( 'cards', 'grid' ), true ) ) {
		$post  = coletivo_block( 'post-featured-image', array( 'isLink' => true, 'aspectRatio' => '4/3' ) ) . "\n\n" . $text;
		$attrs = array( 'layout' => coletivo_get_grid_layout( $columns ) );
	} else {
		$post  = coletivo_block( 'columns', array(), "\n<div class=\"wp-block-columns\">"
			. coletivo_block( 'column', array( 'width' => '33%' ), "\n<div class=\"wp-block-column\" style=\"flex-basis:33%\">" . coletivo_block( 'post-featured-image', array( 'isLink' => true, 'aspectRatio' => '4/3' ) ) . "</div>\n" )
			. "\n\n" . coletivo_block( 'column', array(), "\n<div class=\"wp-block-column\">" . $text . "</div>\n" )
			. "</div>\n" );
		$attrs = array();
	}
	return coletivo_block( 'query', array(
		'query' => $query + array(
			'perPage'  => 3,
			'pages'    => 0,
			'offset'   => 0,
			'postType' => 'post',
			'order'    => 'desc',
			'orderBy'  => 'date',
			'author'   => '',
			'search'   => '',
			'exclude'  => array(),
			'sticky'   => '',
			'inherit'  => false,
		),
	), "\n<div class=\"wp-block-query\">" . coletivo_block( 'post-template', $attrs, "\n" . $post . "\n" ) . "</div>\n" );
}

/* Sections
------------------------------*/

/**
 * Convert the Hero.
 *
 * @return string
 */
function coletivo_convert_hero() {
	$variation = coletivo_get_variation( 'hero' );
	$images    = array();
	foreach ( coletivo_get_repeatable_items( 'coletivo_hero_images' ) as $item ) {
		if ( ! empty( $item['image'] ) && coletivo_get_media_url( $item['image'] ) ) {
			$images[] = $item['image'];
		}
	}
	if ( ! $images ) {
		$images = array( array( 'url' => get_theme_file_uri( 'assets/images/coletivo1.jpg' ) ) );
	}
	$justify = 'center' === $variation ? 'center' : 'left';
	if ( 2 === (int) get_theme_mod( 'coletivo_hero_layout', 1 ) ) {
		$inner = coletivo_html_to_blocks( wp_kses_post( get_theme_mod( 'coletivo_hcl2_content', '<h1>' . esc_html__( 'Say what you do in one sentence', 'coletivo' ) . '</h1>' ) ), 'medium' );
		$side  = get_theme_mod( 'coletivo_hcl2_image', get_theme_file_uri( 'assets/images/onepress_responsive.png' ) );
	} else {
		$inner = coletivo_join_blocks( array(
			coletivo_heading_block( get_theme_mod( 'coletivo_hcl1_largetext', esc_html__( 'Say what you do in one sentence', 'coletivo' ) ), 1, 'xx-large' ),
			coletivo_paragraph_block( get_theme_mod( 'coletivo_hcl1_smalltext', esc_html__( 'Tell who it is for and what changes in the life of who arrives here.', 'coletivo' ) ), 'medium' ),
			coletivo_buttons_block( array(
				array(
					'text'    => get_theme_mod( 'coletivo_hcl1_btn1_text', esc_html__( 'Our Services', 'coletivo' ) ),
					'link'    => get_theme_mod( 'coletivo_hcl1_btn1_link', '#' . esc_html__( 'services', 'coletivo' ) ),
					'outline' => false !== strpos( get_theme_mod( 'coletivo_hcl1_btn1_style', 'btn-theme-primary' ), 'outline' ),
					'blank'   => 1 == get_theme_mod( 'coletivo_hcl1_btn1_blank' ),
				),
				array(
					'text'    => get_theme_mod( 'coletivo_hcl1_btn2_text', esc_html__( 'Get Started', 'coletivo' ) ),
					'link'    => get_theme_mod( 'coletivo_hcl1_btn2_link', '#' . esc_html__( 'contact', 'coletivo' ) ),
					'outline' => false !== strpos( get_theme_mod( 'coletivo_hcl1_btn2_style', 'btn-secondary-outline' ), 'outline' ),
					'blank'   => 1 == get_theme_mod( 'coletivo_hcl1_btn2_blank' ),
				),
			), 'center' === $justify ? array( 'type' => 'flex', 'justifyContent' => 'center' ) : array() ),
		) );
		$side  = 'split' === $variation ? $images[0] : '';
	}
	if ( 'split' === $variation || $side ) {
		$inner = coletivo_block( 'columns', array( 'verticalAlignment' => 'center' ), "\n<div class=\"wp-block-columns are-vertically-aligned-center\">"
			. coletivo_block( 'column', array( 'verticalAlignment' => 'center' ), "\n<div class=\"wp-block-column is-vertically-aligned-center\">" . $inner . "</div>\n" )
			. "\n\n" . coletivo_block( 'column', array( 'verticalAlignment' => 'center' ), "\n<div class=\"wp-block-column is-vertically-aligned-center\">" . coletivo_image_block( $side, array( 'alt' => '' ) ) . "</div>\n" )
			. "</div>\n" );
	} else {
		$inner = coletivo_group_block( $inner, array( 'layout' => array( 'type' => 'constrained', 'contentSize' => '640px', 'justifyContent' => $justify ), 'className' => 'center' === $justify ? 'hero-centered' : '' ) );
	}
	if ( 'color' === $variation ) {
		return coletivo_section_block( 'hero', $inner, 'secondary' );
	}
	if ( 'split' === $variation ) {
		return coletivo_section_block( 'hero', $inner, 'light' );
	}
	$height = 1 == get_theme_mod( 'coletivo_hero_fullscreen' ) ? '100vh' : '620px';
	$anchor = coletivo_get_section_anchor( 'hero' );
	if ( count( $images ) > 1 ) {
		$photos  = array_map( function( $image ) {
			return coletivo_image_block( $image, array( 'alt' => '', 'size' => 'full' ) );
		}, $images );
		$gallery = coletivo_block( 'gallery', array( 'columns' => 3, 'linkTo' => 'none', 'className' => 'is-style-coletivo-slides' ), "\n<figure class=\"wp-block-gallery has-nested-images columns-3 is-cropped is-style-coletivo-slides\">" . coletivo_join_blocks( $photos ) . "</figure>\n" );
		$color   = coletivo_get_secondary_text_slug();
		return coletivo_block( 'group', array(
			'align'           => 'full',
			'className'       => 'hero-slides',
			'anchor'          => $anchor,
			'style'           => array(
				'dimensions' => array( 'minHeight' => $height ),
				'spacing'    => array(
					'padding' => array( 'top' => '3.5rem', 'right' => '1rem', 'bottom' => '3.5rem', 'left' => '1rem' ),
					'margin'  => array( 'top' => '0', 'bottom' => '0' ),
				),
			),
			'backgroundColor' => 'secondary',
			'textColor'       => $color,
			'layout'          => array( 'type' => 'constrained', 'contentSize' => '1110px' ),
		), "\n<div" . ( $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '' ) . ' class="wp-block-group alignfull hero-slides has-' . $color . '-color has-secondary-background-color has-text-color has-background" style="min-height:' . $height . ';margin-top:0;margin-bottom:0;padding-top:3.5rem;padding-right:1rem;padding-bottom:3.5rem;padding-left:1rem">' . $gallery . "\n\n" . $inner . "</div>\n" );
	}
	return coletivo_cover_block( $images[0], $inner, $anchor, $height );
}

/**
 * Get a section over a photo.
 *
 * @param array|int $media  Photo, or 0 to have only the color.
 * @param string    $inner
 * @param string    $anchor
 * @param string    $height "620px" or "100vh".
 * @return string
 */
function coletivo_cover_block( $media, $inner, $anchor, $height ) {
	$media = is_array( $media ) ? $media : array_filter( array( 'id' => $media ) );
	$url   = $media ? coletivo_get_media_url( $media ) : '';
	$id    = ! empty( $media['id'] ) && wp_get_attachment_url( $media['id'] ) ? absint( $media['id'] ) : 0;
	$unit  = 'vh' === substr( $height, -2 ) ? 'vh' : 'px';
	$dim   = $url ? 70 : 100;
	return coletivo_block( 'cover', array(
		'url'                => $url,
		'id'                 => $id ? $id : null,
		'dimRatio'           => 100 === $dim ? null : $dim,
		'overlayColor'       => 'secondary',
		'isUserOverlayColor' => true,
		'minHeight'          => (int) $height,
		'minHeightUnit'      => 'px' === $unit ? null : $unit,
		'align'              => 'full',
		'anchor'             => $anchor,
		'style'              => array( 'spacing' => array(
			'margin'  => array( 'top' => '0', 'bottom' => '0' ),
			'padding' => array( 'right' => '1rem', 'left' => '1rem' ),
		) ),
		'layout'             => array( 'type' => 'constrained', 'contentSize' => '1110px' ),
	), "\n<div" . ( $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '' ) . ' class="wp-block-cover alignfull" style="margin-top:0;margin-bottom:0;padding-right:1rem;padding-left:1rem;min-height:' . $height . '">'
		. ( $url ? '<img class="wp-block-cover__image-background' . ( $id ? ' wp-image-' . $id : '' ) . '" alt="" src="' . esc_url( $url ) . '" data-object-fit="cover"/>' : '' )
		. '<span aria-hidden="true" class="wp-block-cover__background has-secondary-background-color has-background-dim' . ( 100 === $dim ? '-100' : '-' . $dim ) . ' has-background-dim"></span><div class="wp-block-cover__inner-container">' . $inner . "</div></div>\n" );
}

/**
 * Convert the Features.
 *
 * @return string
 */
function coletivo_convert_features() {
	$items   = array();
	$columns = 12 / max( 1, (int) get_theme_mod( 'coletivo_features_layout', 3 ) );
	foreach ( array_filter( (array) coletivo_get_section_features_data(), 'is_array' ) as $item ) {
		$items[] = coletivo_card_block( 'features', array(
			coletivo_item_media_block( $item ),
			coletivo_item_title_block( $item['title'], $item['link'], $columns > 3 ? 'medium' : '' ),
			coletivo_html_to_blocks( wp_kses_post( $item['desc'] ) ),
		) );
	}
	if ( ! $items ) {
		return '';
	}
	return coletivo_section_block( 'features', coletivo_join_blocks( array(
		coletivo_section_title_blocks( 'features', esc_html__( 'Features', 'coletivo' ), esc_html__( 'Why choose Us', 'coletivo' ) ),
		coletivo_grid_block( $items, $columns ),
	) ), 'light' );
}

/**
 * Convert the slider, that is a shortcode of a plugin.
 *
 * @return string
 */
function coletivo_convert_yourslider() {
	$shortcode = get_theme_mod( 'coletivo_yourslider_shortcode' );
	return $shortcode ? coletivo_section_block( 'yourslider', coletivo_join_blocks( array(
		coletivo_section_title_blocks( 'yourslider', esc_html__( 'Your Slider', 'coletivo' ), esc_html__( 'See all we Do', 'coletivo' ) ),
		coletivo_html_to_blocks( wp_kses_post( $shortcode ) ),
	) ), 'light' ) : '';
}

/**
 * Get the content of a page as blocks.
 *
 * @param WP_Post $page
 * @return string
 */
function coletivo_get_page_blocks( $page ) {
	if ( get_post_meta( $page->ID, '_elementor_edit_mode', true ) || get_post_meta( $page->ID, '_fl_builder_enabled', true ) || get_post_meta( $page->ID, 'panels_data', true ) ) {
		/* translators: %s: title of a page */
		coletivo_converter_notes( sprintf( __( 'The page "%s" was made with a page builder: only its text was copied.', 'coletivo' ), get_the_title( $page ) ) );
	}
	return coletivo_html_to_blocks( $page->post_content );
}

/**
 * Convert the Featured Page.
 *
 * @return string
 */
function coletivo_convert_featuredpage() {
	$page = absint( get_theme_mod( 'coletivo_featuredpage_content' ) );
	$page = $page ? get_post( apply_filters( 'wpml_object_id', $page, 'page', true ) ) : null;
	if ( ! $page ) {
		return '';
	}
	$text = 'excerpt' === get_theme_mod( 'coletivo_featuredpage_content_source' ) ? coletivo_paragraph_block( get_the_excerpt( $page ), 'medium' ) : coletivo_get_page_blocks( $page );
	return coletivo_cover_block( (int) get_post_thumbnail_id( $page ), coletivo_group_block( coletivo_join_blocks( array(
		coletivo_heading_block( esc_html( get_the_title( $page ) ), 2, 'x-large' ),
		$text,
		coletivo_buttons_block( array( array(
			'text' => get_theme_mod( 'coletivo_featuredpage_more_text', esc_html__( 'Discover', 'coletivo' ) ),
			'link' => get_permalink( $page ),
		) ) ),
	) ), array( 'layout' => array( 'type' => 'constrained', 'contentSize' => '640px', 'justifyContent' => 'left' ) ) ), coletivo_get_section_anchor( 'featuredpage' ), '480px' );
}

/**
 * Convert the section with the content of a page.
 *
 * @param int $source Page with the sections.
 * @return string
 */
function coletivo_convert_content( $source ) {
	$page = absint( get_theme_mod( 'coletivo_content_page', 0 ) );
	$page = get_post( $page ? apply_filters( 'wpml_object_id', $page, 'page', true ) : $source );
	if ( ! $page || 'page' !== $page->post_type || '' === trim( $page->post_content ) || ( $source !== $page->ID && 'publish' !== $page->post_status ) ) {
		return '';
	}
	return coletivo_section_block( 'content', coletivo_join_blocks( array(
		coletivo_section_title_blocks( 'content' ),
		coletivo_get_page_blocks( $page ),
	) ) );
}

/**
 * Convert the Services.
 *
 * @return string
 */
function coletivo_convert_services() {
	$items   = array();
	$columns = 12 / max( 1, (int) get_theme_mod( 'coletivo_service_layout', 6 ) );
	foreach ( coletivo_get_section_services_data() as $item ) {
		$page = get_post( apply_filters( 'wpml_object_id', $item['content_page'], 'page', true ) );
		if ( ! $page ) {
			continue;
		}
		$thumbnail = (int) get_post_thumbnail_id( $page );
		$items[]   = coletivo_card_block( 'services', array(
			$thumbnail ? coletivo_image_block( $thumbnail, array( 'alt' => '', 'ratio' => '3/2' ) ) : '',
			coletivo_item_media_block( $item ),
			coletivo_item_title_block( get_the_title( $page ), empty( $item['enable_link'] ) ? '' : get_permalink( $page ), $columns > 3 ? 'medium' : '' ),
			coletivo_paragraph_block( get_the_excerpt( $page ) ),
		) );
	}
	if ( ! $items ) {
		return '';
	}
	return coletivo_section_block( 'services', coletivo_join_blocks( array(
		coletivo_section_title_blocks( 'services', esc_html__( 'Our Services', 'coletivo' ) ),
		coletivo_grid_block( $items, $columns ),
	) ), 'light' );
}

/**
 * Convert the Counter.
 *
 * @return string
 */
function coletivo_convert_counter() {
	$items = array();
	foreach ( coletivo_get_repeatable_items( 'coletivo_counter_items' ) as $item ) {
		$item    = wp_parse_args( $item, array( 'title' => '', 'number' => '', 'before' => '', 'after' => '' ) );
		$items[] = coletivo_group_block( coletivo_join_blocks( array(
			coletivo_paragraph_block( esc_html( $item['before'] . $item['number'] . $item['after'] ), 'xx-large' ),
			coletivo_paragraph_block( esc_html( $item['title'] ) ),
		) ) );
	}
	$items = array_filter( $items );
	return $items ? coletivo_section_block( 'counter', coletivo_join_blocks( array(
		coletivo_section_title_blocks( 'counter' ),
		coletivo_grid_block( $items, count( $items ) > 4 ? 3 : count( $items ) ),
	) ), 'secondary' ) : '';
}

/**
 * Convert the Portfolio.
 *
 * @return string
 */
function coletivo_convert_portfolio() {
	$type = get_theme_mod( 'coletivo_portfolio_post_type', 'jetpack-portfolio' );
	if ( ! is_post_type_viewable( $type ) ) {
		return '';
	}
	return coletivo_section_block( 'portfolio', coletivo_join_blocks( array(
		coletivo_section_title_blocks( 'portfolio', esc_html__( 'Our Work', 'coletivo' ) ),
		coletivo_query_block( array(
			'postType' => $type,
			'perPage'  => max( 1, (int) get_theme_mod( 'coletivo_portfolio_number', 3 ) ),
		), get_theme_mod( 'coletivo_portfolio_layout', 'list' ), get_theme_mod( 'coletivo_portfolio_columns', 3 ) ),
		coletivo_more_button_block( 'portfolio', esc_html__( 'See our portfolio', 'coletivo' ) ),
	) ) );
}

/**
 * Get the button after a list of posts.
 *
 * @param string $type
 * @param string $text
 * @return string
 */
function coletivo_more_button_block( $type, $text ) {
	$link = trim( get_theme_mod( 'coletivo_' . $type . '_more_link', '' ) );
	// The default link of the Customizer goes nowhere.
	return '' === $link || '#' === $link ? '' : coletivo_buttons_block( array( array( 'text' => get_theme_mod( 'coletivo_' . $type . '_more_text', $text ), 'link' => $link ) ) );
}

/**
 * Convert the News.
 *
 * @return string
 */
function coletivo_convert_news() {
	$category = absint( get_theme_mod( 'coletivo_news_category', 0 ) );
	$orderby  = get_theme_mod( 'coletivo_news_orderby', 'date' );
	$query    = array(
		'perPage' => max( 1, (int) get_theme_mod( 'coletivo_news_number', 3 ) ),
		'order'   => 'ASC' === get_theme_mod( 'coletivo_news_order', 'DESC' ) ? 'asc' : 'desc',
		'orderBy' => in_array( $orderby, array( 'date', 'title', 'modified' ), true ) ? $orderby : 'date',
	);
	if ( $orderby !== $query['orderBy'] ) {
		coletivo_converter_notes( __( 'The posts are now in order of date: the list in blocks does not have the order chosen in the Customizer.', 'coletivo' ) );
	}
	if ( $category ) {
		$query['taxQuery'] = array( 'category' => array( $category ) );
	}
	return coletivo_section_block( 'news', coletivo_join_blocks( array(
		coletivo_section_title_blocks( 'news', esc_html__( 'Latest News', 'coletivo' ) ),
		coletivo_query_block( $query, get_theme_mod( 'coletivo_news_layout', 'list' ), get_theme_mod( 'coletivo_news_columns', 3 ) ),
		coletivo_more_button_block( 'news', esc_html__( 'Read Our Blog', 'coletivo' ) ),
	) ) );
}

/**
 * Convert the Store.
 *
 * @return string
 */
function coletivo_convert_store() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return '';
	}
	$number  = min( 48, max( 1, absint( get_theme_mod( 'coletivo_store_number', 4 ) ) ) );
	$columns = min( 6, max( 1, absint( get_theme_mod( 'coletivo_store_columns', 4 ) ) ) );
	$orderby = sanitize_key( get_theme_mod( 'coletivo_store_orderby', 'date' ) );
	$order   = 'ASC' === get_theme_mod( 'coletivo_store_order', 'DESC' ) ? 'asc' : 'desc';
	if ( 'categories' === get_theme_mod( 'coletivo_store_source', 'products' ) ) {
		$products = coletivo_shortcode_block( sprintf( '[product_categories limit="%d" columns="%d" orderby="%s" order="%s"]', $number, $columns, 'menu_order' === $orderby ? 'menu_order' : 'name', $order ) );
	} else {
		$known    = in_array( $orderby, array( 'date', 'title', 'price', 'popularity', 'rating', 'menu_order' ), true );
		$products = coletivo_block( 'woocommerce/product-collection', array(
			'queryId'              => 0,
			'query'                => array(
				'perPage'                      => $number,
				'pages'                        => 1,
				'offset'                       => 0,
				'postType'                     => 'product',
				'order'                        => $order,
				'orderBy'                      => $known ? $orderby : 'date',
				'search'                       => '',
				'exclude'                      => array(),
				'inherit'                      => false,
				'taxQuery'                     => array(),
				'isProductCollectionBlock'     => true,
				'featured'                     => false,
				'woocommerceOnSale'            => 1 == get_theme_mod( 'coletivo_store_on_sale' ),
				'woocommerceStockStatus'       => array( 'instock', 'onbackorder' ),
				'woocommerceAttributes'        => array(),
				'woocommerceHandPickedProducts' => array(),
			),
			'tagName'              => 'div',
			'displayLayout'        => array( 'type' => 'flex', 'columns' => $columns, 'shrinkColumns' => true ),
			'queryContextIncludes' => array( 'collection' ),
		), "\n<div class=\"wp-block-woocommerce-product-collection\">" . coletivo_block( 'woocommerce/product-template', array(), "\n" . coletivo_join_blocks( array(
			coletivo_block( 'woocommerce/product-image', array( 'imageSizing' => 'thumbnail' ) ),
			coletivo_block( 'post-title', array( 'level' => 3, 'isLink' => true, 'fontSize' => 'medium', '__woocommerceNamespace' => 'woocommerce/product-title' ) ),
			coletivo_block( 'woocommerce/product-price' ),
			coletivo_block( 'woocommerce/product-button', array( 'textAlign' => 'left', 'fontSize' => 'small' ) ),
		) ) . "\n" ) . "</div>\n" );
	}
	return coletivo_section_block( 'store', coletivo_join_blocks( array(
		coletivo_section_title_blocks( 'store' ),
		$products,
		coletivo_buttons_block( array( array(
			'text'    => get_theme_mod( 'coletivo_store_more_text', esc_html__( 'Browse our store', 'coletivo' ) ),
			'link'    => wc_get_page_permalink( 'shop' ),
			'outline' => true,
		) ) ),
	) ) );
}

/**
 * Convert the Video.
 *
 * @return string
 */
function coletivo_convert_videolightbox() {
	$title = get_theme_mod( 'coletivo_videolightbox_title' );
	$video = coletivo_video_block( (string) get_theme_mod( 'coletivo_videolightbox_url' ) );
	return coletivo_section_block( 'videolightbox', coletivo_join_blocks( array(
		coletivo_heading_block( do_shortcode( (string) $title ), 2, 'x-large' ),
		$video,
	) ), 'secondary' );
}

/**
 * Convert the Gallery. The photos are copied from the page chosen.
 *
 * @return string
 */
function coletivo_convert_gallery() {
	$photos   = array();
	$lightbox = 1 == get_theme_mod( 'coletivo_g_lightbox', 1 );
	$data     = coletivo_get_section_gallery_data();
	foreach ( array_slice( is_array( $data ) ? $data : array(), 0, max( 1, (int) get_theme_mod( 'coletivo_g_number', 10 ) ) ) as $photo ) {
		$photo    = wp_parse_args( $photo, array( 'id' => 0, 'full' => '', 'title' => '' ) );
		$alt      = $photo['id'] ? get_post_meta( $photo['id'], '_wp_attachment_image_alt', true ) : '';
		$photos[] = coletivo_image_block( array( 'id' => $photo['id'], 'url' => $photo['full'] ), array(
			'alt'      => $alt ? $alt : $photo['title'],
			'lightbox' => $lightbox,
		) );
	}
	$photos = array_filter( $photos );
	if ( ! $photos ) {
		return '';
	}
	$columns = min( 8, count( $photos ), max( 1, absint( get_theme_mod( 'coletivo_g_col', 4 ) ) ) );
	return coletivo_section_block( 'gallery', coletivo_join_blocks( array(
		coletivo_section_title_blocks( 'gallery', esc_html__( 'Gallery', 'coletivo' ) ),
		coletivo_block( 'gallery', array( 'columns' => $columns, 'linkTo' => 'none' ), "\n<figure class=\"wp-block-gallery has-nested-images columns-" . $columns . ' is-cropped">' . coletivo_join_blocks( $photos ) . "</figure>\n" ),
		coletivo_buttons_block( array( array(
			'text' => get_theme_mod( 'coletivo_g_readmore_text', esc_html__( 'View More', 'coletivo' ) ),
			'link' => get_theme_mod( 'coletivo_g_readmore_link', '' ),
		) ) ),
	) ), 'light' );
}

/**
 * Convert the Team.
 *
 * @return string
 */
function coletivo_convert_team() {
	$items = array();
	foreach ( array_filter( coletivo_get_section_team_data(), 'is_array' ) as $member ) {
		$media = isset( $member['user_id'] ) ? wp_parse_args( $member['user_id'], array( 'id' => 0, 'url' => '' ) ) : array();
		$photo = $media ? get_post( absint( $media['id'] ) ) : null;
		$photo = $photo && absint( $media['id'] ) && 'attachment' === $photo->post_type ? $photo : null;
		// The name and the position are in the media library.
		$items[] = $media ? coletivo_group_block( coletivo_join_blocks( array(
			coletivo_image_block( $media, array( 'alt' => '' ) ),
			$photo ? coletivo_item_title_block( $photo->post_title, isset( $member['link'] ) ? $member['link'] : '' ) : '',
			$photo ? coletivo_paragraph_block( esc_html( $photo->post_content ) ) : '',
		) ) ) : '';
	}
	$items = array_filter( $items );
	if ( ! $items ) {
		return '';
	}
	$layout = (int) get_theme_mod( 'coletivo_team_layout', 3 );
	return coletivo_section_block( 'team', coletivo_join_blocks( array(
		coletivo_section_title_blocks( 'team', esc_html__( 'Our Team', 'coletivo' ) ),
		coletivo_grid_block( $items, 12 / ( $layout > 0 ? $layout : 3 ) ),
	) ), 'light' );
}

/**
 * Convert the Partners.
 *
 * @return string
 */
function coletivo_convert_partners() {
	$items = array();
	foreach ( coletivo_get_repeatable_items( 'coletivo_partners_items' ) as $partner ) {
		$partner = wp_parse_args( $partner, array( 'name' => '', 'logo' => array(), 'link' => '' ) );
		$logo    = coletivo_image_block( $partner['logo'], array( 'alt' => $partner['name'], 'link' => $partner['link'], 'blank' => true, 'size' => 'medium' ) );
		$name    = esc_html( $partner['name'] );
		$items[] = $logo ? $logo : coletivo_paragraph_block( $partner['link'] && '' !== $name ? '<a href="' . esc_url( $partner['link'] ) . '">' . $name . '</a>' : $name );
	}
	$items = array_filter( $items );
	return $items ? coletivo_section_block( 'partners', coletivo_join_blocks( array(
		coletivo_section_title_blocks( 'partners' ),
		coletivo_grid_block( $items, get_theme_mod( 'coletivo_partners_columns', 4 ), 1 == get_theme_mod( 'coletivo_partners_gray' ) ? 'logos-grid logos-gray' : 'logos-grid' ),
	) ) ) : '';
}

/**
 * Convert the section with widgets.
 *
 * @return string
 */
function coletivo_convert_widgets() {
	$columns = min( 4, max( 1, absint( get_theme_mod( 'coletivo_widgets_columns', 3 ) ) ) );
	$items   = array();
	for ( $i = 1; $i <= $columns; $i++ ) {
		$items[] = coletivo_group_block( coletivo_get_widgets_blocks( 'section-widgets-' . $i . coletivo_get_current_section_suffix(), 3 ) );
	}
	$items = array_filter( $items );
	return $items ? coletivo_section_block( 'widgets', coletivo_join_blocks( array(
		coletivo_section_title_blocks( 'widgets' ),
		coletivo_grid_block( $items, count( $items ) ),
	) ) ) : '';
}

/**
 * Convert the Contact.
 *
 * @return string
 */
function coletivo_convert_contact() {
	$get   = function( $name ) {
		return trim( (string) get_theme_mod( 'coletivo_contact_' . $name ) );
	};
	$line  = function( $label, $html ) {
		return '' === $html ? '' : coletivo_paragraph_block( '<strong>' . esc_html( $label ) . '</strong><br>' . $html );
	};
	$link  = function( $url, $text ) {
		return '' === $text ? '' : '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>';
	};
	$mails = array();
	foreach ( array_filter( array_map( 'sanitize_email', preg_split( '/\s+/', $get( 'email' ) ) ) ) as $mail ) {
		$mails[] = $link( 'mailto:' . $mail, $mail );
	}
	$networks = array();
	foreach ( coletivo_get_contact_profiles() as $profile ) {
		$networks[] = $line( '' === $profile['network'] ? __( 'Social network', 'coletivo' ) : $profile['network'], $link( $profile['link'], $profile['text'] ) );
	}
	$details = coletivo_join_blocks( array(
		coletivo_heading_block( $get( 'address_title' ), 3 ),
		coletivo_html_to_blocks( wp_kses_post( $get( 'text' ) ) ),
		$line( __( 'Address', 'coletivo' ), nl2br( $get( 'address' ), false ) ),
		$line( __( 'Phone', 'coletivo' ), nl2br( $get( 'phone' ), false ) ),
		$line( 'WhatsApp', $link( 'https://api.whatsapp.com/send?phone=' . preg_replace( '/[^0-9]/', '', $get( 'whats' ) ), $get( 'whats' ) ) ),
		$line( __( 'E-mail', 'coletivo' ), implode( '<br>', $mails ) ),
		coletivo_join_blocks( $networks ),
	) );
	$form    = '1' === $get( 'cf7_disable' ) ? '' : coletivo_html_to_blocks( wp_kses_post( $get( 'cf7' ) ) );
	$items   = array_filter( array( coletivo_group_block( $form ), coletivo_group_block( $details ) ) );
	return $items ? coletivo_section_block( 'contact', coletivo_join_blocks( array(
		coletivo_section_title_blocks( 'contact', esc_html__( 'Get in touch', 'coletivo' ) ),
		coletivo_grid_block( $items, count( $items ) ),
	) ), 'light' ) : '';
}

/**
 * Convert the Social section.
 *
 * @return string
 */
function coletivo_convert_social() {
	$profiles = coletivo_get_repeatable_items( 'coletivo_social_profiles' );
	if ( ! $profiles ) {
		// Options of the first versions of the theme.
		foreach ( array( 'twitter', 'facebook', 'instagram', 'rss' ) as $network ) {
			$profiles[] = array( 'network' => $network, 'link' => get_theme_mod( 'coletivo_social_' . $network ) );
		}
	}
	$links = array();
	foreach ( $profiles as $profile ) {
		$profile = wp_parse_args( $profile, array( 'network' => '', 'icon' => '', 'link' => '' ) );
		$url     = esc_url_raw( $profile['link'] );
		if ( ! $url || '#' === $url ) {
			continue;
		}
		$service = coletivo_get_social_service( $profile );
		$links[] = coletivo_block( 'social-link', array(
			'url'     => $url,
			'service' => $service,
			'label'   => 'chain' === $service ? $profile['network'] : '',
		) );
	}
	return $links ? coletivo_section_block( 'social', coletivo_join_blocks( array(
		coletivo_block( 'heading', array( 'textAlign' => 'center', 'fontSize' => 'large' ), "\n<h2 class=\"wp-block-heading has-text-align-center has-large-font-size\">" . coletivo_get_inline_html( get_theme_mod( 'coletivo_social_footer_title', esc_html__( 'Keep Updated', 'coletivo' ) ) ) . "</h2>\n" ),
		coletivo_block( 'social-links', array(
			'openInNewTab' => true,
			'size'         => 'has-large-icon-size',
			'className'    => 'is-style-logos-only',
			'layout'       => array( 'type' => 'flex', 'justifyContent' => 'center' ),
		), "\n<ul class=\"wp-block-social-links has-large-icon-size is-style-logos-only\">" . coletivo_join_blocks( $links ) . "</ul>\n" ),
	) ), 'light' ) : '';
}

/**
 * Find the network of a profile between the ones of the block.
 *
 * @param array $profile
 * @return string "chain" when it is not known.
 */
function coletivo_get_social_service( $profile ) {
	$services = function_exists( 'block_core_social_link_services' ) ? array_keys( block_core_social_link_services() ) : array( 'facebook', 'instagram', 'youtube' );
	$names    = array( sanitize_title( $profile['network'] ) );
	if ( preg_match_all( '/fa-([a-z0-9-]+)/', $profile['icon'], $match ) ) {
		$names = array_merge( $names, $match[1] );
	}
	$names[] = preg_replace( '/^www\.|\.[a-z.]+$/', '', (string) wp_parse_url( $profile['link'], PHP_URL_HOST ) );
	$other   = array( 'twitter' => 'x', 'x-twitter' => 'x', 'rss' => 'feed', 'envelope' => 'mail', 'email' => 'mail', 'e-mail' => 'mail' );
	foreach ( $names as $name ) {
		$name = preg_replace( '/-(square|f|play|in|p|o)$/', '', $name );
		$name = isset( $other[ $name ] ) ? $other[ $name ] : $name;
		if ( in_array( $name, $services, true ) ) {
			return $name;
		}
	}
	return 'chain';
}

/* Page
------------------------------*/

/**
 * Convert all the sections of a page that are shown.
 *
 * @param int $source Page with the Frontpage template.
 * @return string
 */
function coletivo_convert_sections( $source ) {
	$page   = in_array( $source, coletivo_get_pages_with_sections(), true ) ? $source : 0;
	$hidden = array( 'content', 'gallery', 'partners', 'counter', 'widgets', 'portfolio', 'store', 'social' );
	$blocks = array();
	foreach ( apply_filters( 'coletivo_frontpage_sections_order', coletivo_get_sections_order( $page ) ) as $section ) {
		$blocks[] = coletivo_with_section( $section, $page, function( $type ) use ( $source, $hidden ) {
			if ( 1 == get_theme_mod( 'coletivo_' . $type . '_disable', in_array( $type, $hidden, true ) ? 1 : 0 ) ) {
				return '';
			}
			$convert = 'coletivo_convert_' . $type;
			$content = in_array( $type, coletivo_get_default_sections_order(), true ) && function_exists( $convert ) ? $convert( $source ) : null;
			/**
			 * Filter the blocks of a section, to convert the ones of a child theme.
			 *
			 * @param string|null $content Null when the section is not known.
			 * @param string      $type
			 */
			$content = apply_filters( 'coletivo_section_blocks', $content, $type );
			if ( null === $content ) {
				/* translators: %s: name of a section */
				coletivo_converter_notes( sprintf( __( 'The section "%s" is not from the theme and was not copied.', 'coletivo' ), $type ) );
			}
			return (string) $content;
		} );
	}
	return coletivo_join_blocks( $blocks );
}

/**
 * Get the pages whose sections can be converted.
 *
 * The pages that share the sections would be equal, so only one is listed.
 *
 * @return int[]
 */
function coletivo_get_convertible_pages() {
	$pages = array_map( 'intval', get_posts( array(
		'post_type'      => 'page',
		'post_status'    => array( 'publish', 'private', 'draft' ),
		'posts_per_page' => 50,
		'fields'         => 'ids',
		'orderby'        => 'ID',
		'order'          => 'ASC',
		'meta_key'       => '_wp_page_template',
		'meta_value'     => 'template-frontpage.php',
	) ) );
	$own    = array_intersect( $pages, coletivo_get_pages_with_sections() );
	$shared = array_diff( $pages, $own );
	$front  = (int) get_option( 'page_on_front' );
	$shared = in_array( $front, $shared, true ) ? array( $front ) : array_slice( $shared, 0, 1 );
	return array_values( array_merge( $shared, $own ) );
}

/**
 * Create the draft of a page.
 *
 * @param int $source
 * @return int ID of the draft, or 0.
 */
function coletivo_convert_page( $source ) {
	coletivo_converter_notes();
	$content = coletivo_convert_sections( $source );
	$notes   = coletivo_converter_notes();
	if ( '' === $content ) {
		return 0;
	}
	$id = wp_insert_post( array(
		'post_type'     => 'page',
		'post_status'   => 'draft',
		/* translators: %s: title of a page */
		'post_title'    => sprintf( __( '%s (blocks)', 'coletivo' ), get_post( $source )->post_title ),
		'post_content'  => wp_slash( $content ),
		'page_template' => coletivo_is_block_mode() ? 'template-blocks' : 'template-blocks.php',
	) );
	if ( $id ) {
		set_transient( 'coletivo_converted_' . $id, $notes, DAY_IN_SECONDS );
	}
	return $id;
}

/**
 * Create the draft asked in the dashboard of the theme and open the editor.
 */
function coletivo_handle_convert_page() {
	check_admin_referer( 'coletivo_convert_page' );
	if ( ! current_user_can( 'edit_theme_options' ) || ! current_user_can( 'edit_pages' ) ) {
		wp_die( esc_html__( 'You are not allowed to create pages.', 'coletivo' ), 403 );
	}
	$source = isset( $_POST['coletivo_page'] ) ? absint( $_POST['coletivo_page'] ) : 0;
	$id     = in_array( $source, coletivo_get_convertible_pages(), true ) ? coletivo_convert_page( $source ) : 0;
	wp_safe_redirect( $id ? get_edit_post_link( $id, 'raw' ) : admin_url( 'themes.php?page=ft_coletivo' ) );
	exit;
}
add_action( 'admin_post_coletivo_convert_page', 'coletivo_handle_convert_page' );

/**
 * Print the buttons in the dashboard of the theme.
 */
function coletivo_converter_box() {
	$pages = coletivo_get_convertible_pages();
	if ( ! $pages ) {
		return;
	}
	?>
	<div class="theme_link">
		<h3><?php esc_html_e( 'Convert the sections to blocks', 'coletivo' ); ?></h3>
		<p class="about"><?php esc_html_e( 'Create a draft with everything you filled in the sections of the Customizer, now in blocks. The current page is not changed: compare the two and publish the new one when you like it.', 'coletivo' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="coletivo_convert_page">
			<?php wp_nonce_field( 'coletivo_convert_page' ); ?>
			<p>
				<?php foreach ( $pages as $page ) : ?>
					<?php /* translators: %s: title of a page */ ?>
					<button type="submit" class="button button-secondary" name="coletivo_page" value="<?php echo absint( $page ); ?>"><?php echo esc_html( sprintf( __( 'Convert "%s"', 'coletivo' ), get_the_title( $page ) ) ); ?></button>
				<?php endforeach; ?>
			</p>
		</form>
	</div>
	<?php
}

/**
 * Explain the draft the first time it is opened.
 *
 * @return string[]
 */
function coletivo_get_converted_notices() {
	$post  = get_post();
	$notes = $post ? get_transient( 'coletivo_converted_' . $post->ID ) : false;
	if ( ! is_array( $notes ) ) {
		return array();
	}
	delete_transient( 'coletivo_converted_' . $post->ID );
	return array_merge( array( __( 'This draft was made with the sections of the Customizer. Your current page was not changed. To use the new one, publish it and choose it as the homepage in Settings > Reading.', 'coletivo' ) ), $notes );
}
