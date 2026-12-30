<?php
/**
 * What search engines and AI agents need to understand the site.
 *
 * Prints structured data (schema.org) and, if the owner of the site wants it,
 * answers /llms.txt with a summary. Both stay quiet when a plugin does it.
 *
 * @package coletivo
 * @since 2.7
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Check if a SEO plugin already prints the structured data.
 *
 * @return bool
 */
function coletivo_has_seo_plugin() {
	foreach ( array( 'WPSEO_VERSION', 'RANK_MATH_VERSION', 'AIOSEO_VERSION', 'SEOPRESS_VERSION', 'THE_SEO_FRAMEWORK_VERSION', 'SLIM_SEO_VER' ) as $constant ) {
		if ( defined( $constant ) ) {
			return true;
		}
	}
	return class_exists( 'WPSEO_Schema' ) || class_exists( 'RankMath' );
}

/**
 * Check if the theme prints the structured data.
 *
 * @return bool
 */
function coletivo_has_structured_data() {
	$enabled = 1 != get_theme_mod( 'coletivo_schema_disable' ) && ! coletivo_has_seo_plugin();

	/**
	 * Filter if the theme prints the structured data.
	 *
	 * @since 2.7
	 * @param bool $enabled
	 */
	return (bool) apply_filters( 'coletivo_structured_data', $enabled );
}

/**
 * Get plain text from an option or a content.
 *
 * @param string $text
 * @return string
 */
function coletivo_get_plain_text( $text ) {
	$text = html_entity_decode( wp_strip_all_tags( strip_shortcodes( (string) $text ), true ), ENT_QUOTES, 'UTF-8' );
	return trim( preg_replace( '/\s+/u', ' ', $text ) );
}

/**
 * Get the contact shown in the Contact section. The e-mail is left out, because
 * the theme hides it from the robots that collect addresses.
 *
 * @return array
 */
function coletivo_get_public_contact() {
	if ( 1 == get_theme_mod( 'coletivo_contact_disable' ) ) {
		return array();
	}
	$phone = preg_split( '/\R/', trim( wp_strip_all_tags( str_ireplace( array( '<br>', '<br/>', '<br />' ), "\n", (string) get_theme_mod( 'coletivo_contact_phone' ) ) ) ) );
	return array_filter( array(
		'telephone' => coletivo_get_plain_text( $phone[0] ),
		'address'   => coletivo_get_plain_text( str_ireplace( '<br', ' <br', (string) get_theme_mod( 'coletivo_contact_address' ) ) ),
	) );
}

/**
 * Get the addresses of the social networks shown in the site.
 *
 * @return array
 */
function coletivo_get_public_profiles() {
	$links = array();
	if ( 1 != get_theme_mod( 'coletivo_social_disable' ) ) {
		$profiles = get_theme_mod( 'coletivo_social_profiles' );
		$profiles = is_string( $profiles ) ? json_decode( $profiles, true ) : $profiles;
		foreach ( (array) $profiles as $profile ) {
			$links[] = isset( $profile['link'] ) ? $profile['link'] : '';
		}
		if ( ! array_filter( $links ) ) {
			foreach ( array( 'twitter', 'facebook', 'instagram' ) as $network ) {
				$links[] = get_theme_mod( 'coletivo_social_' . $network );
			}
		}
	}
	if ( 1 != get_theme_mod( 'coletivo_contact_disable' ) ) {
		foreach ( array(
			'fb'        => 'https://www.facebook.com/',
			'instagram' => 'https://www.instagram.com/',
			'twitter'   => 'https://x.com/',
		) as $name => $url ) {
			$user = coletivo_get_plain_text( get_theme_mod( 'coletivo_contact_' . $name ) );
			if ( '' !== $user ) {
				$links[] = $url . $user;
			}
		}
	}
	// Only complete addresses: "#" and "/contact" are not profiles.
	$links = array_filter( array_map( 'sanitize_url', array_filter( array_map( 'strval', $links ) ) ), 'wp_http_validate_url' );
	return array_values( array_unique( $links ) );
}

/**
 * Get the structured data of the current page.
 *
 * @return array
 */
function coletivo_get_structured_data() {
	$home      = home_url( '/' );
	$publisher = array_merge( array(
		'@type' => 'person' === get_theme_mod( 'coletivo_schema_type', 'organization' ) ? 'Person' : 'Organization',
		'@id'   => $home . '#publisher',
		'name'  => coletivo_get_plain_text( get_bloginfo( 'name' ) ),
		'url'   => $home,
	), coletivo_get_public_contact() );

	$logo = wp_get_attachment_image_url( (int) get_theme_mod( 'custom_logo' ), 'full' );
	if ( $logo ) {
		$publisher[ 'Person' === $publisher['@type'] ? 'image' : 'logo' ] = $logo;
	}
	$profiles = coletivo_get_public_profiles();
	if ( $profiles ) {
		$publisher['sameAs'] = $profiles;
	}

	$graph = array(
		$publisher,
		array_filter( array(
			'@type'           => 'WebSite',
			'@id'             => $home . '#website',
			'url'             => $home,
			'name'            => coletivo_get_plain_text( get_bloginfo( 'name' ) ),
			'description'     => coletivo_get_plain_text( get_bloginfo( 'description' ) ),
			'inLanguage'      => get_bloginfo( 'language' ),
			'publisher'       => array( '@id' => $home . '#publisher' ),
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => array(
					'@type'       => 'EntryPoint',
					'urlTemplate' => $home . '?s={search_term_string}',
				),
				'query-input' => 'required name=search_term_string',
			),
		) ),
	);

	// WooCommerce describes the products by itself.
	if ( is_singular( array( 'post', 'page', 'jetpack-portfolio' ) ) ) {
		$post    = get_queried_object();
		$url     = get_permalink( $post );
		$is_post = 'post' === $post->post_type;
		$page    = array(
			'@type'         => $is_post ? 'BlogPosting' : 'WebPage',
			'@id'           => $url . ( $is_post ? '#article' : '#webpage' ),
			'url'           => $url,
			$is_post ? 'headline' : 'name' => coletivo_get_plain_text( get_the_title( $post ) ),
			'inLanguage'    => get_bloginfo( 'language' ),
			'datePublished' => get_the_date( 'c', $post ),
			'dateModified'  => get_the_modified_date( 'c', $post ),
			'isPartOf'      => array( '@id' => $home . '#website' ),
		);
		if ( ! post_password_required( $post ) ) {
			$page['description'] = coletivo_get_summary( $post );
		}
		$image = get_the_post_thumbnail_url( $post, 'full' );
		if ( $image ) {
			$page['image'] = $image;
		}
		if ( $is_post ) {
			$page['mainEntityOfPage'] = $url;
			$page['publisher']        = array( '@id' => $home . '#publisher' );
			$author                   = coletivo_get_plain_text( get_the_author_meta( 'display_name', $post->post_author ) );
			if ( '' !== $author ) {
				$page['author'] = array(
					'@type' => 'Person',
					'name'  => $author,
					'url'   => get_author_posts_url( $post->post_author ),
				);
			}
		}
		$graph[] = array_filter( $page );
	}

	/**
	 * Filter the structured data printed by the theme.
	 *
	 * @since 2.7
	 * @param array $graph
	 */
	return (array) apply_filters( 'coletivo_structured_data_graph', $graph );
}

/**
 * Get a short summary of a post, without running its blocks and shortcodes.
 *
 * @param WP_Post $post
 * @return string
 */
function coletivo_get_summary( $post ) {
	// The text over the first photo is the best summary of a page of blocks.
	$covers = function ( $blocks ) {
		$blocks[] = 'core/cover';
		return $blocks;
	};
	add_filter( 'excerpt_allowed_wrapper_blocks', $covers );
	$text = '' !== trim( $post->post_excerpt ) ? $post->post_excerpt : excerpt_remove_blocks( $post->post_content );
	remove_filter( 'excerpt_allowed_wrapper_blocks', $covers );
	return wp_trim_words( coletivo_get_plain_text( str_replace( '<', ' <', $text ) ), 30, '…' );
}

/**
 * Print the structured data.
 */
function coletivo_print_structured_data() {
	if ( is_404() || is_search() || ! coletivo_has_structured_data() ) {
		return;
	}
	$graph = coletivo_get_structured_data();
	if ( $graph ) {
		// JSON_HEX_TAG does not let a title close the script.
		echo '<script type="application/ld+json">' . wp_json_encode( array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		), JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'coletivo_print_structured_data', 20 );

/**
 * Check if a post can be listed in /llms.txt.
 *
 * @param WP_Post $post
 * @return bool
 */
function coletivo_is_listed_for_agents( $post ) {
	if ( '' !== $post->post_password ) {
		return false;
	}
	// Pages hidden from the search engines in the SEO plugins.
	$rank_math = get_post_meta( $post->ID, 'rank_math_robots', true );
	if ( '1' === (string) get_post_meta( $post->ID, '_yoast_wpseo_meta-robots-noindex', true ) || in_array( 'noindex', (array) $rank_math, true ) || get_post_meta( $post->ID, '_seopress_robots_index', true ) ) {
		return false;
	}
	if ( function_exists( 'wc_get_page_id' ) && in_array( $post->ID, array_map( 'wc_get_page_id', array( 'cart', 'checkout', 'myaccount' ) ), true ) ) {
		return false;
	}
	return true;
}

/**
 * Get the sections of /llms.txt, in the format of https://llmstxt.org.
 *
 * @return string
 */
function coletivo_get_llms_sections() {
	$escape = function ( $text ) {
		return str_replace( array( '[', ']' ), array( '(', ')' ), coletivo_get_plain_text( $text ) );
	};
	$lines  = array();
	$text   = trim( wp_strip_all_tags( (string) get_theme_mod( 'coletivo_llms_text' ) ) );
	if ( '' !== $text ) {
		array_push( $lines, '', $text );
	}

	$types = array(
		'page'              => array( __( 'Pages', 'coletivo' ), 50, 'menu_order title' ),
		'jetpack-portfolio' => array( __( 'Portfolio', 'coletivo' ), 20, 'date' ),
		'product'           => array( __( 'Products', 'coletivo' ), 50, 'title' ),
		'post'              => array( __( 'Posts', 'coletivo' ), 30, 'date' ),
	);
	foreach ( $types as $type => $list ) {
		if ( ! post_type_exists( $type ) ) {
			continue;
		}
		$items = array();
		foreach ( get_posts( array(
			'post_type'   => $type,
			'numberposts' => $list[1],
			'orderby'     => $list[2],
			'order'       => 'date' === $list[2] ? 'DESC' : 'ASC',
		) ) as $post ) {
			if ( coletivo_is_listed_for_agents( $post ) && '' !== $escape( $post->post_title ) ) {
				$summary = $escape( coletivo_get_summary( $post ) );
				$items[] = '- [' . $escape( $post->post_title ) . '](' . get_permalink( $post ) . ')' . ( '' !== $summary ? ': ' . $summary : '' );
			}
		}
		if ( $items ) {
			array_push( $lines, '', '## ' . $list[0], '' );
			$lines = array_merge( $lines, $items );
		}
	}

	$contact = array_merge( array_values( coletivo_get_public_contact() ), coletivo_get_public_profiles() );
	if ( $contact ) {
		array_push( $lines, '', '## ' . __( 'Contact', 'coletivo' ), '' );
		foreach ( $contact as $item ) {
			$lines[] = '- ' . $escape( $item );
		}
	}

	/**
	 * Filter the sections that the theme adds to /llms.txt.
	 *
	 * @since 2.7
	 * @param string $text
	 */
	return trim( (string) apply_filters( 'coletivo_llms_txt', implode( "\n", $lines ) ) ) . "\n";
}

/**
 * Check if the theme writes in /llms.txt.
 *
 * @return bool
 */
function coletivo_has_llms_txt() {
	return 1 == get_theme_mod( 'coletivo_llms_txt' ) && get_option( 'blog_public' );
}

/**
 * Check if the address of the request is /llms.txt and nothing was found in it.
 *
 * @return bool
 */
function coletivo_is_llms_request() {
	if ( ! is_404() || empty( $_SERVER['REQUEST_URI'] ) || ! coletivo_has_llms_txt() ) {
		return false;
	}
	$path = wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH );
	return wp_parse_url( home_url( '/llms.txt' ), PHP_URL_PATH ) === $path;
}

/**
 * Do not look for a post with an address similar to /llms.txt.
 *
 * @param string $url
 * @return string|false
 */
function coletivo_llms_canonical( $url ) {
	return coletivo_is_llms_request() ? false : $url;
}
add_filter( 'redirect_canonical', 'coletivo_llms_canonical' );

/**
 * Answer /llms.txt if no plugin has done it.
 *
 * @param string $template
 * @return string
 */
function coletivo_serve_llms_txt( $template ) {
	if ( ! coletivo_is_llms_request() ) {
		return $template;
	}
	$description = coletivo_get_plain_text( get_bloginfo( 'description' ) );
	status_header( 200 );
	header_remove( 'Expires' );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'Cache-Control: public, max-age=3600' );
	header( 'X-Content-Type-Options: nosniff' );
	echo '# ' . coletivo_get_plain_text( get_bloginfo( 'name' ) ) . "\n\n" . ( '' !== $description ? '> ' . $description . "\n\n" : '' ) . coletivo_get_llms_sections(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Plain text.
	exit;
}

/**
 * Leave the theme as the last one to answer, after WooCommerce.
 */
function coletivo_hook_llms_txt() {
	add_filter( 'template_include', 'coletivo_serve_llms_txt', PHP_INT_MAX );
}
add_action( 'template_redirect', 'coletivo_hook_llms_txt' );

/**
 * Add the sections to the file of WooCommerce, that describes the store.
 *
 * @param string $section
 * @return string
 */
function coletivo_add_to_woocommerce_llms_txt( $section ) {
	return coletivo_has_llms_txt() ? coletivo_get_llms_sections() . "\n" . $section : $section;
}
add_filter( 'woocommerce_llms_txt_agentic_section', 'coletivo_add_to_woocommerce_llms_txt' );

/**
 * Add the options to the Customizer.
 *
 * @param WP_Customize_Manager $wp_customize
 */
function coletivo_customize_register_ai_agents( $wp_customize ) {
	$section = 'coletivo_ai_agents';
	$wp_customize->add_section( $section, array(
		'priority'    => 30,
		'title'       => esc_html__( 'Search and AI agents', 'coletivo' ),
		'description' => esc_html__( 'Helps search engines and AI assistants to understand the site.', 'coletivo' ),
		'panel'       => 'theme_options',
	) );
	coletivo_customize_add_field( $wp_customize, 'coletivo_schema_type', $section, array(
		'type'        => 'select',
		'label'       => esc_html__( 'The site belongs to', 'coletivo' ),
		'description' => esc_html__( 'Used in the structured data (schema.org), with the logo, the social networks and the contact shown in the site.', 'coletivo' ),
		'choices'     => array(
			'organization' => esc_html__( 'An organization, company or collective', 'coletivo' ),
			'person'       => esc_html__( 'A person', 'coletivo' ),
		),
	), 'organization', 'coletivo_sanitize_choice' );
	coletivo_customize_add_field( $wp_customize, 'coletivo_schema_disable', $section, array(
		'type'        => 'checkbox',
		'label'       => esc_html__( 'Disable the structured data', 'coletivo' ),
		'description' => coletivo_has_seo_plugin()
			? esc_html__( 'Your SEO plugin already creates it, so the theme does not.', 'coletivo' )
			: esc_html__( 'It is turned off by itself when a SEO plugin is active.', 'coletivo' ),
	), '', 'coletivo_sanitize_checkbox' );
	coletivo_customize_add_field( $wp_customize, 'coletivo_llms_txt', $section, array(
		'type'        => 'checkbox',
		'label'       => esc_html__( 'Create the llms.txt file', 'coletivo' ),
		'description' => esc_html__( 'A summary of the public pages, posts and products for AI assistants, in the address /llms.txt. It needs friendly permalinks.', 'coletivo' ),
	), '', 'coletivo_sanitize_checkbox' );
	coletivo_customize_add_field( $wp_customize, 'coletivo_llms_text', $section, array(
		'type'        => 'textarea',
		'label'       => esc_html__( 'Introduction of the llms.txt file', 'coletivo' ),
		'description' => esc_html__( 'What the site is, who it is for and what is important to know.', 'coletivo' ),
	), '', 'sanitize_textarea_field' );
}
add_action( 'customize_register', 'coletivo_customize_register_ai_agents', 20 );
