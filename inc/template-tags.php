<?php
/**
 * Custom template tags for this theme.
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package coletivo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Display header brand
 * @since 1.2.1
 */

if ( ! function_exists( 'coletivo_site_logo' ) ) {
    function coletivo_site_logo(){
        $classes = array();
        $html = '' ;
        $classes['logo'] = 'no-logo-img';

        if ( function_exists( 'has_custom_logo' ) ) {
            if ( has_custom_logo()) {
                $classes['logo'] = 'has-logo-img';
                $html .= '<div class="site-logo-div">';
                $html .= get_custom_logo();
                $html .= '</div>';
            }
        }

        $hide_sitetile = get_theme_mod( 'coletivo_hide_sitetitle',  0 );
        $hide_tagline  = get_theme_mod( 'coletivo_hide_tagline', 0 );

        if ( ! $hide_sitetile ) {
            $classes['title'] = 'has-title';
            if ( is_front_page() && !is_home() ) {
                $html .= '<h1 class="site-title"><a class="site-text-logo" href="' . esc_url(home_url('/')) . '" rel="home">' . esc_html( get_bloginfo( 'name' ) ) . '</a></h1>';
            } else {
                $html .= '<p class="site-title"><a class="site-text-logo" href="' . esc_url(home_url('/')) . '" rel="home">' . esc_html( get_bloginfo( 'name' ) ) . '</a></p>';
            }
        }

        if ( ! $hide_tagline ) {
            $description = get_bloginfo( 'description', 'display' );
            if ( $description || is_customize_preview() ) {
                $classes['desc'] = 'has-desc';
                $html .= '<p class="site-description">' . esc_html( $description ) . '</p>';
            }
        } else {
            $classes['desc'] = 'no-desc';
        }

        echo '<div class="site-brand-inner '.esc_attr( join( ' ', $classes ) ).'">'.$html.'</div>';
    }
}

add_action( 'coletivo_site_start', 'coletivo_site_header' );
if ( ! function_exists( 'coletivo_site_header' ) ) {
    /**
     * Display site header
     */
    function coletivo_site_header(){
        ?>
        <header id="masthead" class="site-header" role="banner">
            <div class="container">
                <div class="site-branding">
                <?php
                coletivo_site_logo();
                ?>
                </div>
                <!-- .site-branding -->

                <div class="header-right-wrapper">
                    <a href="#0" id="nav-toggle" role="button" aria-controls="site-navigation" aria-expanded="false"><?php _e('Menu', 'coletivo'); ?><span></span></a>
                    <nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Main menu', 'coletivo' ); ?>">
                        <ul class="coletivo-menu">
                            <?php wp_nav_menu(array('theme_location' => 'primary', 'container' => '', 'items_wrap' => '%3$s')); ?>
                            <?php coletivo_header_button( true ); ?>
                        </ul>
                    </nav>
                    <!-- #site-navigation -->
                    <?php coletivo_scheme_toggle(); ?>
                    <?php coletivo_header_button(); ?>
                </div>
            </div>
        </header><!-- #masthead -->
        <?php
    }
}

/**
 * Point the section links of the primary menu (e.g. "#contact") to the front
 * page when they are clicked from any other page.
 *
 * @since 1.9
 *
 * @param array    $atts
 * @param WP_Post  $item
 * @param stdClass $args
 * @return array
 */
function coletivo_menu_section_links( $atts, $item, $args ) {
    if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location || is_front_page() ) {
        return $atts;
    }
    if ( ! empty( $atts['href'] ) && preg_match( '/^#./', $atts['href'] ) ) {
        $atts['href'] = home_url( '/' . $atts['href'] );
    }
    return $atts;
}
add_filter( 'nav_menu_link_attributes', 'coletivo_menu_section_links', 10, 3 );


if ( ! function_exists( 'coletivo_posted_on' ) ) {
    /**
     * Prints HTML with meta information for the current post-date/time and author.
     */
    function coletivo_posted_on()
    {
        the_post();

        $time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
        if (get_the_time('U') !== get_the_modified_time('U')) {
            $time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated hide" datetime="%3$s">%4$s</time>';
        }

        $time_string = sprintf($time_string,
            esc_attr(get_the_date('c')),
            esc_html(get_the_date()),
            esc_attr(get_the_modified_date('c')),
            esc_html(get_the_modified_date())
        );

        $posted_on = sprintf(
            esc_html__('Posted on %s', 'coletivo','post date'),
            '<a href="' . esc_url(get_permalink()) . '" rel="bookmark">' . $time_string . '</a>'
        );

        $byline = sprintf(
            esc_html__('by %s', 'coletivo', 'post author'),
            '<span class="author vcard"><a class="url fn n" href="' . esc_url(get_author_posts_url(get_the_author_meta('ID'))) . '">' . esc_html(get_the_author()) . '</a></span>'
        );

        echo '<span class="posted-on">' . $posted_on . '</span><span class="byline"> ' . $byline . '</span>'; // WPCS: XSS OK.

        rewind_posts();
    }
}

if ( ! function_exists( 'coletivo_entry_footer' ) ) {
    /**
     * Prints HTML with meta information for the categories, tags and comments.
     */
    function coletivo_entry_footer()
    {
        // Hide category and tag text for pages.
        if ('post' === get_post_type()) {
            /* translators: used between list items, there is a space after the comma */
            $categories_list = get_the_category_list(esc_html__(', ', 'coletivo'));
            if ($categories_list && coletivo_categorized_blog()) {
                printf('<span class="cat-links">' . esc_html__('Posted in %1$s', 'coletivo') . '</span>', $categories_list); // WPCS: XSS OK.
            }

            /* translators: used between list items, there is a space after the comma */
            $tags_list = get_the_tag_list('', esc_html__(', ', 'coletivo'));
            if ($tags_list) {
                printf('<span class="tags-links">' . esc_html__('Tagged %1$s', 'coletivo') . '</span>', $tags_list); // WPCS: XSS OK.
            }
        }

        if (!is_single() && !post_password_required() && (comments_open() || get_comments_number())) {
            echo '<span class="comments-link">';
            comments_popup_link(esc_html__('Leave a comment', 'coletivo'), esc_html__('1 Comment', 'coletivo'), esc_html__('% Comments', 'coletivo'));
            echo '</span>';
        }

    }
}

/**
 * Returns true if a blog has more than 1 category.
 *
 * @return bool
 */
function coletivo_categorized_blog() {
	if ( false === ( $all_the_cool_cats = get_transient( 'coletivo_categories' ) ) ) {
		// Create an array of all the categories that are attached to posts.
		$all_the_cool_cats = get_categories( array(
			'fields'     => 'ids',
			'hide_empty' => 1,

			// We only need to know if there is more than one category.
			'number'     => 2,
		) );

		// Count the number of categories that are attached to the posts.
		$all_the_cool_cats = count( $all_the_cool_cats );

		set_transient( 'coletivo_categories', $all_the_cool_cats );
	}

	if ( $all_the_cool_cats > 1 ) {
		// This blog has more than 1 category so coletivo_categorized_blog should return true.
		return true;
	} else {
		// This blog has only 1 category so coletivo_categorized_blog should return false.
		return false;
	}
}

/**
 * Flush out the transients used in coletivo_categorized_blog.
 */
function coletivo_category_transient_flusher() {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	// Like, beat it. Dig?
	delete_transient( 'coletivo_categories' );
}
add_action( 'edit_category', 'coletivo_category_transient_flusher' );
add_action( 'save_post',     'coletivo_category_transient_flusher' );


if ( ! function_exists( 'coletivo_comment' ) ) :
/**
 * Template for comments and pingbacks.
 *
 * To override this walker in a child theme without modifying the comments template
 * simply create your own coletivo_comment(), and that function will be used instead.
 *
 * Used as a callback by wp_list_comments() for displaying the comments.
 *
 * @return void
 */
function coletivo_comment( $comment, $args, $depth ) {
    $GLOBALS['comment'] = $comment;
    switch ( $comment->comment_type ) :
        case 'pingback' :
        case 'trackback' :
        // Display trackbacks differently than normal comments.
    ?>
    <li <?php comment_class(); ?> id="comment-<?php comment_ID(); ?>">
        <p><?php _e( 'Pingback:', 'coletivo' ); ?> <?php comment_author_link(); ?> <?php edit_comment_link( __( '(Edit)', 'coletivo' ), '<span class="edit-link">', '</span>' ); ?></p>
    <?php
            break;
        default :
        // Proceed with normal comments.
        global $post;
    ?>
    <li <?php comment_class(); ?> id="li-comment-<?php comment_ID(); ?>">
        <article id="comment-<?php comment_ID(); ?>" class="comment clearfix">

            <?php echo get_avatar( $comment, 60 ); ?>

            <div class="comment-wrapper">

                <header class="comment-meta comment-author vcard">
                    <?php
                        printf( '<cite><b class="fn">%1$s</b> %2$s</cite>',
                            get_comment_author_link(),
                            // If current post author is also comment author, make it known visually.
                            ( $comment->user_id === $post->post_author ) ? '<span>' . __( 'Post author', 'coletivo' ) . '</span>' : ''
                        );
                        printf( '<a class="comment-time" href="%1$s"><time datetime="%2$s">%3$s</time></a>',
                            esc_url( get_comment_link( $comment->comment_ID ) ),
                            get_comment_time( 'c' ),
                            /* translators: 1: date, 2: time */
                            sprintf( __( '%1$s', 'coletivo' ), get_comment_date() )
                        );
                        comment_reply_link( array_merge( $args, array( 'reply_text' => __( 'Reply', 'coletivo' ), 'after' => '', 'depth' => $depth, 'max_depth' => $args['max_depth'] ) ) );
                        edit_comment_link( __( 'Edit', 'coletivo' ), '<span class="edit-link">', '</span>' );
                    ?>
                </header><!-- .comment-meta -->

                <?php if ( '0' == $comment->comment_approved ) : ?>
                    <p class="comment-awaiting-moderation"><?php _e( 'Your comment is awaiting moderation.', 'coletivo' ); ?></p>
                <?php endif; ?>

                <div class="comment-content entry-content">
                    <?php comment_text(); ?>
                    <?php  ?>
                </div><!-- .comment-content -->

            </div><!--/comment-wrapper-->

        </article><!-- #comment-## -->
    <?php
        break;
    endswitch; // end comment_type check
}
endif;

/**
 * Accept only well formed rgb()/rgba() colors.
 *
 * @param string $color
 * @return string The color, or an empty string when it is not valid.
 */
function coletivo_sanitize_rgb_color( $color ) {
    $color = trim( (string) $color );
    return preg_match( '/^rgba?\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*(,\s*(\d*\.)?\d+\s*)?\)$/i', $color ) ? $color : '';
}

if ( ! function_exists( 'coletivo_hex_to_rgba' ) ) {
    /**
     * Convert hex color to rgba color
     *
     * @since 1.1.5
     *
     * @param $color
     * @param int $alpha
     * @return bool|string
     */
    function coletivo_hex_to_rgba( $color, $alpha = 1)
    {
        $color = str_replace('#', '', $color);
        if ('' === $color) {
            return '';
        }

        if ( strpos( trim( $color ), 'rgb' ) !== false ) {
            return coletivo_sanitize_rgb_color( $color );
        }
        $alpha = floatval( $alpha );

        // 3 or 6 hex digits, or the empty string.
        if (preg_match('|^#([A-Fa-f0-9]{3}){1,2}$|', '#' . $color)) {
            // convert to rgb
            $colour = $color;
            if (strlen($colour) == 6) {
                list($r, $g, $b) = array($colour[0] . $colour[1], $colour[2] . $colour[3], $colour[4] . $colour[5]);
            } elseif (strlen($colour) == 3) {
                list($r, $g, $b) = array($colour[0] . $colour[0], $colour[1] . $colour[1], $colour[2] . $colour[2]);
            } else {
                return false;
            }
            $r = hexdec($r);
            $g = hexdec($g);
            $b = hexdec($b);
            return 'rgba(' . join(',', array('r' => $r, 'g' => $g, 'b' => $b, 'a' => $alpha ) ) . ')';
        }

        return false;

    }
}

add_action( 'wp_enqueue_scripts', 'coletivo_custom_inline_style', 100 );
if ( ! function_exists( 'coletivo_custom_inline_style' ) ) {
    /**
     * Add custom css to header
     *
     * @change 1.1.5
     */
	function coletivo_custom_inline_style( ) {

            /**
             *  Custom hero section css
             */
            $hero_bg_color = get_theme_mod( 'coletivo_hero_overlay_color', '#000000' );

            // Deprecate form v 1.1.5
            $hero_bg_color = coletivo_hex_to_rgba( $hero_bg_color, get_theme_mod( 'coletivo_hero_overlay_opacity' , .3 ) );

            /**
             *  Custom featuredpage section css
             */
            $featuredpage_bg_color = get_theme_mod( 'coletivo_featuredpage_overlay_color', '#000000' );

            // Deprecate form v 1.1.5
            $featuredpage_bg_color = coletivo_hex_to_rgba( $featuredpage_bg_color, get_theme_mod( 'coletivo_featuredpage_overlay_opacity' , .3 ) );

            ob_start();
            ?>
            #main .video-section section.hero-slideshow-wrapper {
                background: transparent;
            }
            .hero-slideshow-wrapper:after {
                position: absolute;
                top: 0px;
                left: 0px;
                width: 100%;
                height: 100%;
                background-color: var(--section-overlay, <?php echo $hero_bg_color; ?>);
                display: block;
                content: "";
            }
            .body-desktop .parallax-hero .hero-slideshow-wrapper:after {
                display: none !important;
            }
            .parallax-hero .parallax-mirror:after {
                position: absolute;
                top: 0px;
                left: 0px;
                width: 100%;
                height: 100%;
                background-color: <?php echo $hero_bg_color; ?>;
                display: block;
                content: "";
            }
            .parallax-hero .hero-slideshow-wrapper:after {
                display: none !important;
            }
            .parallax-hero .parallax-mirror:after {
                position: absolute;
                top: 0px;
                left: 0px;
                width: 100%;
                height: 100%;
                background-color: <?php echo $hero_bg_color; ?>;
                display: block;
                content: "";
            }

            .section-featuredpage:before {
                background-color: var(--section-overlay, <?php echo $featuredpage_bg_color; ?>);
                display: block;
            }
                    <?php
            /**
             * Theme Color
             */
            $primary   = get_theme_mod( 'coletivo_primary_color' );
            if ( $primary != '' ) { ?>
                a, .screen-reader-text:hover, .screen-reader-text:active, .screen-reader-text:focus, .header-social a, .coletivo-menu a:hover,
                .coletivo-menu ul li a:hover, .coletivo-menu li.coletivo-current-item > a, .coletivo-menu ul li.current-menu-item > a, .coletivo-menu > li a.menu-actived,
                .coletivo-menu.coletivo-menu-mobile li.coletivo-current-item > a, .site-footer a, .section-social a, .section-social .footer-social a:hover, .site-footer .btt a:hover,
                .highlight, #comments .comment .comment-wrapper .comment-meta .comment-time:hover, #comments .comment .comment-wrapper .comment-meta .comment-reply-link:hover, #comments .comment .comment-wrapper .comment-meta .comment-edit-link:hover,
                .btn-theme-primary-outline, .sidebar .widget a:hover, .section-services .service-item .service-image i, .counter_item .counter__number,
                .team-member .member-thumb .member-profile a:hover, .icon-background-default
                {
                    color: #<?php echo sanitize_hex_color_no_hash( ltrim( $primary, '#' ) ); ?>;
                }
                .section-content-home .wp-block-button:not(.is-style-outline) > .wp-block-button__link:not(.has-background),
                .blocks-page .wp-block-button:not(.is-style-outline) .wp-block-button__link:not(.has-background),
                input[type="reset"], input[type="submit"], input[type="submit"], .nav-links a:hover, .btn-theme-primary, .btn-theme-primary:hover, .btn-theme-primary:focus, .btn-theme-primary:active, .btn-theme-primary-outline:hover, .card-theme-primary,
				.woocommerce #respond input#submit, .woocommerce a.button, .woocommerce button.button, .woocommerce input.button, .woocommerce button.button.alt
                {
                    background: #<?php echo sanitize_hex_color_no_hash( ltrim( $primary, '#' ) ); ?>;
                }
                .btn-theme-primary-outline, .btn-theme-primary-outline:hover, .pricing__item:hover, .card-theme-primary, .entry-content blockquote
                {
                    border-color : #<?php echo sanitize_hex_color_no_hash( ltrim( $primary, '#' ) ); ?>;
                }
            <?php
            } // End $primary

            /**
             * Header background
             */
            $header_bg_color =  get_theme_mod( 'coletivo_header_bg_color' );
            if ( $header_bg_color ) {
                ?>
                .site-header {
                    background: #<?php echo sanitize_hex_color_no_hash( ltrim( $header_bg_color, '#' ) ); ?>;
                    border-bottom: 0px none;
                }
                <?php
            } // END $header_bg_color

            /**
             * Menu color
             */
            $menu_color =  get_theme_mod( 'coletivo_menu_color' );
            if ( $menu_color ) {
                ?>
                .coletivo-menu > li > a {
                    color: #<?php echo sanitize_hex_color_no_hash( ltrim( $menu_color, '#' ) ); ?>;
                }
                <?php
            } // END $menu_color

            /**
             * Menu hover color
             */
            $menu_hover_color =  get_theme_mod( 'coletivo_menu_hover_color' );
            if ( $menu_hover_color ) {
                ?>
                .coletivo-menu > li > a:hover,
                .coletivo-menu > li.coletivo-current-item > a{
                    color: #<?php echo sanitize_hex_color_no_hash( ltrim( $menu_hover_color, '#' ) ); ?>;
					-webkit-transition: all 0.5s ease-in-out;
					-moz-transition: all 0.5s ease-in-out;
					-o-transition: all 0.5s ease-in-out;
					transition: all 0.5s ease-in-out;
                }
            <?php
            } // END $menu_hover_color

            /**
             * Menu hover background color
             */
            $menu_hover_bg =  get_theme_mod( 'coletivo_menu_hover_bg_color' );
            if ( $menu_hover_bg ) {
                ?>
				@media screen and (min-width: 1140px) {
	                .coletivo-menu > li:last-child > a {
	                    padding-right: 17px;
	                }
	                .coletivo-menu > li > a:hover,
	                .coletivo-menu > li.coletivo-current-item > a
	                {
	                    background: #<?php echo sanitize_hex_color_no_hash( ltrim( $menu_hover_bg, '#' ) ); ?>;
						-webkit-transition: all 0.5s ease-in-out;
						-moz-transition: all 0.5s ease-in-out;
						-o-transition: all 0.5s ease-in-out;
						transition: all 0.5s ease-in-out;
	                }
				}
            <?php
            } // END $menu_hover_bg

			/**
             * Reponsive Mobile button color
             */
            $menu_button_color =  get_theme_mod( 'coletivo_menu_toggle_button_color' );
            if ( $menu_button_color ) {
                ?>
				#nav-toggle span, #nav-toggle span::before, #nav-toggle span::after,
				#nav-toggle.nav-is-visible span::before, #nav-toggle.nav-is-visible span::after {
					background: #<?php echo sanitize_hex_color_no_hash( ltrim( $menu_button_color, '#' ) ); ?>;
				}
            <?php
            }

			/**
             * Site Title
             */
            $coletivo_logo_text_color =  get_theme_mod( 'coletivo_logo_text_color' );
            if ( $coletivo_logo_text_color ) {
                ?>
				.site-branding .site-title, .site-branding .site-text-logo {
					color: #<?php echo sanitize_hex_color_no_hash( ltrim( $coletivo_logo_text_color, '#' ) ); ?>;
				}
            <?php
            }

            $coletivo_footer_bg = get_theme_mod( 'coletivo_footer_bg' );
            if ( $coletivo_footer_bg ) {
                ?>
                .section-social {
                    background-color: #<?php echo sanitize_hex_color_no_hash( ltrim( $coletivo_footer_bg, '#' ) ); ?>;
                }
                .section-social .footer-connect .follow-heading {
                    color: rgba(255, 255, 255, 0.9);
                }
                <?php
            }

            $coletivo_footer_info_bg = get_theme_mod( 'coletivo_footer_info_bg' );
            if ( $coletivo_footer_info_bg ) {
                ?>
                .site-footer .site-info, .site-footer .btt a{
                    background-color: #<?php echo sanitize_hex_color_no_hash( ltrim( $coletivo_footer_info_bg, '#' ) ); ?>;
                }
                .site-footer .site-info {
                    color: rgba(255, 255, 255, 0.7);
                }
                .site-footer .btt a, .site-footer .site-info a {
                    color: rgba(255, 255, 255, 0.9);
                }
                <?php
            }

            $gallery_spacing = absint( get_theme_mod( 'coletivo_g_spacing', 20 ) );

            ?>
            .gallery-carousel .g-item{
                padding: 0px <?php echo intval( $gallery_spacing / 2 ); ?>px;
            }
            .gallery-carousel {
                margin-left: -<?php echo intval( $gallery_spacing / 2 ); ?>px;
                margin-right: -<?php echo intval( $gallery_spacing / 2 ); ?>px;
            }
            .gallery-grid .g-item, .gallery-masonry .g-item .inner {
                padding: <?php echo intval( $gallery_spacing / 2 ); ?>px;
            }
            .gallery-grid, .gallery-masonry {
                margin: -<?php echo intval( $gallery_spacing / 2 ); ?>px;
            }
        <?php

        $css = ob_get_clean();

        if ( trim( $css ) == "" ) {
            return ;
        }
        $css = preg_replace(
            array(
                // Remove comment(s)
                '#("(?:[^"\\\]++|\\\.)*+"|\'(?:[^\'\\\\]++|\\\.)*+\')|\/\*(?!\!)(?>.*?\*\/)|^\s*|\s*$#s',
                // Remove unused white-space(s)
                '#("(?:[^"\\\]++|\\\.)*+"|\'(?:[^\'\\\\]++|\\\.)*+\'|\/\*(?>.*?\*\/))|\s*+;\s*+(})\s*+|\s*+([*$~^|]?+=|[{};,>~+]|\s*+-(?![0-9\.])|!important\b)\s*+|([[(:])\s++|\s++([])])|\s++(:)\s*+(?!(?>[^{}"\']++|"(?:[^"\\\]++|\\\.)*+"|\'(?:[^\'\\\\]++|\\\.)*+\')*+{)|^\s++|\s++\z|(\s)\s+#si',
            ),
            array(
                '$1',
                '$1$2$3$4$5$6$7',
            ),
            $css
        );

        $custom = wp_strip_all_tags( (string) get_option( 'coletivo_custom_css' ) );
        if ( $custom ){
            $css.= "\n/* --- Begin custom CSS --- */\n". $custom."\n/* --- End custom CSS --- */\n";
        }

        wp_add_inline_style( 'coletivo-style', $css );
	}

}


if ( ! function_exists( 'coletivo_get_section_featuredpage_data' ) ) {
    /**
     * Get Featured Page data
     *
     * @return array
     */
    function coletivo_get_section_featuredpage_data()
    {
        $id = get_theme_mod('coletivo_featuredpage_content');
        if ( ! $id ) {
           return false;
        }
        $page_ids = array( $id );
        return $page_ids;
    }
}


if ( ! function_exists( 'coletivo_get_section_services_data' ) ) {
    /**
     * Get services data
     * @return array
     */
    function coletivo_get_section_services_data()
    {
        $services = get_theme_mod('coletivo_services');
        if (is_string($services)) {
            $services = json_decode($services, true);
        }
        $page_ids = array();
        if (!empty($services) && is_array($services)) {
            foreach ($services as $k => $v) {
                if (isset ($v['content_page'])) {
                    $v['content_page'] = absint($v['content_page']);
                    if ($v['content_page'] > 0) {
                        $page_ids[] = wp_parse_args($v, array(
                            'icon_type' => 'icon',
                            'image' => '',
                            'icon' => 'gg',
                            'enable_link' => 0
                        ));
                    }
                }
            }
        }
        // if still empty data then get some page for demo
        return $page_ids;
    }
}

if ( ! function_exists( 'coletivo_get_section_team_data' ) ) {
    /**
     * Get team members
     *
     * @return array
     */
    function coletivo_get_section_team_data()
    {
        $members = get_theme_mod('coletivo_team_members');
        if (is_string($members)) {
            $members = json_decode($members, true);
        }
        if (!is_array($members)) {
            $members = array();
        }
        return $members;
    }
}

if ( ! function_exists( 'coletivo_get_section_features_data' ) ) {
    /**
     * Get features data
     *
     * @since 1.1.4
     * @return array
     */
    function coletivo_get_section_features_data()
    {
        $array = get_theme_mod('coletivo_features_boxes');
        if (is_string($array)) {
            $array = json_decode($array, true);
        }
        if (!empty($array) && is_array($array)) {
            foreach ($array as $k => $v) {
                $array[$k] = wp_parse_args($v, array(
                    'icon' => 'gg',
                    'title' => '',
                    'desc' => '',
                    'link' => '',
                ));

                //Get/Set social icons
                $array[$k]['icon'] = trim($array[$k]['icon']);
                if ($array[$k]['icon'] != '' && strpos($array[$k]['icon'], 'fa') !== 0) {
                    $array[$k]['icon'] = 'fa-' . $array[$k]['icon'];
                }
            }
        }
        return $array;
    }
}

if ( ! function_exists( 'coletivo_get_social_profiles' ) ) {
    /**
     * Get social profiles
     *
     * @since 1.1.4
     * @return bool|array
     */
    function coletivo_get_social_profiles()
    {
        $array = get_theme_mod('coletivo_social_profiles');
        if (is_string($array)) {
            $array = json_decode($array, true);
        }
        $html = '';
        if (!empty($array) && is_array($array)) {
            foreach ($array as $k => $v) {
                $array[$k] = wp_parse_args($v, array(
                    'network' => '',
                    'icon' => '',
                    'link' => '',
                ));

                $array[$k]['icon'] = coletivo_get_social_icon( $array[$k] );
            }
        }

        foreach ( (array) $array as $s) {
            if ($s['icon'] != '') {
                $html .= '<a target="_blank" rel="noopener noreferrer" href="' . esc_url( $s['link'] ) . '" title="' . esc_attr($s['network']) . '" aria-label="' . esc_attr($s['network']) . '"><i aria-hidden="true" class="' . esc_attr( coletivo_icon_class( $s['icon'] ) ) . '"></i></a>';
            }
        }

        return $html;
    }
}


if ( ! function_exists( 'coletivo_get_social_icon' ) ) {
    /**
     * Get the icon of a social network: the chosen one or the one of its name.
     *
     * @since 3.1
     *
     * @param array $profile With "network" and "icon".
     * @return string Empty when there is no icon and no name.
     */
    function coletivo_get_social_icon( $profile ) {
        $icon = trim( $profile['icon'] );
        if ( '' !== $icon ) {
            return 0 === strpos( $icon, 'fa' ) ? $icon : 'fa-' . $icon;
        }
        $network = sanitize_title( $profile['network'] );
        if ( ! $network ) {
            return '';
        }
        // Networks newer than Font Awesome 4 need the brands style.
        $brands = array( 'x' => 'x-twitter', 'twitter' => 'x-twitter', 'signal' => 'signal-messenger' );
        foreach ( array( 'x-twitter', 'tiktok', 'threads', 'bluesky', 'mastodon', 'discord', 'signal-messenger' ) as $brand ) {
            $brands[ $brand ] = $brand;
        }
        return isset( $brands[ $network ] ) ? 'fa-brands fa-' . $brands[ $network ] : 'fa-' . $network;
    }
}

if ( ! function_exists( 'coletivo_get_contact_profiles' ) ) {
    /**
     * Get the social networks of the Contact section.
     *
     * @since 3.1
     *
     * @return array Items with "network", "icon", "link" and "text".
     */
    function coletivo_get_contact_profiles() {
        $items = get_theme_mod( 'coletivo_contact_profiles', (array) coletivo_get_old_contact_profiles() );
        if ( is_string( $items ) ) {
            $items = json_decode( $items, true );
        }
        $profiles = array();
        foreach ( is_array( $items ) ? array_filter( $items, 'is_array' ) : array() as $item ) {
            $item = array_map( 'trim', array_map( 'strval', wp_parse_args( $item, array( 'network' => '', 'icon' => '', 'link' => '', 'text' => '' ) ) ) );
            if ( '' === $item['text'] ) {
                $item['text'] = '' === $item['network'] ? $item['link'] : $item['network'];
            }
            // Without a valid address there is nothing to open.
            if ( '' !== esc_url( $item['link'] ) ) {
                $item['icon'] = coletivo_get_social_icon( $item ) ?: 'fa-solid fa-link';
                $profiles[]   = $item;
            }
        }
        return $profiles;
    }
}

if ( ! function_exists( 'coletivo_get_old_contact_profiles' ) ) {
    /**
     * Get the social networks filled in the separate fields of the Contact
     * section, used until version 3.0.
     *
     * @since 3.1
     *
     * @param string $suffix Copy or page, see inc/section-copies.php.
     * @return array|null Null when none of the fields was saved.
     */
    function coletivo_get_old_contact_profiles( $suffix = '' ) {
        $networks = array(
            'fb'        => array( 'Facebook', 'fa fa-facebook', 'https://www.facebook.com/' ),
            'instagram' => array( 'Instagram', 'fa fa-instagram', 'https://www.instagram.com/' ),
            'twitter'   => array( 'X', 'fa-brands fa-x-twitter', 'https://x.com/' ),
        );
        $profiles = array();
        $found    = false;
        foreach ( $networks as $name => $network ) {
            $user  = get_theme_mod( 'coletivo_contact_' . $name . $suffix, null );
            $found = $found || null !== $user;
            if ( null === $user ) {
                // The copies follow the original in the fields never changed.
                $user = get_theme_mod( 'coletivo_contact_' . $name );
            }
            $user = trim( wp_strip_all_tags( (string) $user ) );
            if ( '' !== $user ) {
                $profiles[] = array(
                    'network' => $network[0],
                    'icon'    => $network[1],
                    'link'    => $network[2] . $user,
                    'text'    => $user,
                );
            }
        }
        return $found ? $profiles : null;
    }
}

if ( ! function_exists( 'coletivo_icon_class' ) ) {
    /**
     * Get the CSS classes of a Font Awesome icon.
     *
     * Icons saved before Font Awesome 6 (e.g. "fa fa-money" or "money") keep the
     * "fa" prefix and are handled by the v4 compatibility styles.
     *
     * @since 1.9
     *
     * @param string $icon
     * @return string
     */
    function coletivo_icon_class( $icon ) {
        $icon = trim( (string) $icon );
        if ( '' === $icon || preg_match( '/(^|\s)fa-(solid|regular|brands)(\s|$)/', $icon ) ) {
            return $icon;
        }
        $icon = preg_replace( '/^fa\s+/', '', $icon );
        if ( 0 !== strpos( $icon, 'fa-' ) ) {
            $icon = 'fa-' . $icon;
        }
        return 'fa ' . $icon;
    }
}

if ( ! function_exists( 'coletivo_get_sidebar_class' ) ) {
    /**
     * Get the class that places the sidebar.
     *
     * @since 2.0
     *
     * @return string
     */
    function coletivo_get_sidebar_class() {
        $layout = get_theme_mod( 'coletivo_sidebar_layout', 'right' );
        return ( in_array( $layout, array( 'left', 'no' ), true ) ? $layout : 'right' ) . '-sidebar';
    }
}

if ( ! function_exists( 'coletivo_footer_widgets' ) ) {
    /**
     * Print the widget areas of the footer that have widgets.
     *
     * @since 2.0
     */
    function coletivo_footer_widgets() {
        $areas = array_filter( array( 'footer-1', 'footer-2', 'footer-3', 'footer-4' ), 'is_active_sidebar' );
        if ( ! $areas ) {
            return;
        }
        echo '<div class="footer-widgets"><div class="container"><div class="row">';
        foreach ( $areas as $area ) {
            echo '<div class="' . ( 1 === count( $areas ) ? 'col-sm-12' : 'col-sm-6 col-lg-' . ( 12 / count( $areas ) ) ) . '">';
            dynamic_sidebar( $area );
            echo '</div>';
        }
        echo '</div></div></div>';
    }
}

if ( ! function_exists( 'coletivo_get_repeatable_items' ) ) {
    /**
     * Get the items of a repeatable field of the Customizer.
     *
     * @since 2.0
     *
     * @param string $name
     * @return array
     */
    function coletivo_get_repeatable_items( $name ) {
        $items = get_theme_mod( $name );
        if ( is_string( $items ) ) {
            $items = json_decode( $items, true );
        }
        return is_array( $items ) ? array_filter( $items, 'is_array' ) : array();
    }
}

if ( ! function_exists( 'coletivo_the_section_posts' ) ) {
    /**
     * Print the posts of the News and Portfolio sections.
     *
     * @since 2.0
     *
     * @param WP_Query $query
     * @param string   $layout  "list", "cards" or "grid".
     * @param int      $columns Items per row of cards and grid.
     */
    function coletivo_the_section_posts( $query, $layout, $columns ) {
        $is_list = ! in_array( $layout, array( 'cards', 'grid' ), true );
        if ( ! $is_list ) {
            echo '<div class="posts-columns posts-' . esc_attr( $layout ) . '" style="--columns:' . absint( min( 6, max( 1, absint( $columns ) ) ) ) . '">';
        }
        while ( $query->have_posts() ) {
            $query->the_post();
            get_template_part( 'template-parts/content', $is_list ? 'list' : 'card' );
        }
        if ( ! $is_list ) {
            echo '</div>';
        }
        wp_reset_postdata();
    }
}

if ( ! function_exists( 'coletivo_get_section_store_items' ) ) {
    /**
     * Get the products or the product categories of the Store section.
     *
     * @since 1.9.8
     *
     * @return string HTML created by the WooCommerce shortcodes. Empty without items.
     */
    function coletivo_get_section_store_items() {
        if ( ! class_exists( 'WooCommerce' ) ) {
            return '';
        }
        $orderby = sanitize_key( get_theme_mod( 'coletivo_store_orderby', 'date' ) );
        $atts    = array(
            'limit'   => min( 48, max( 1, absint( get_theme_mod( 'coletivo_store_number', 4 ) ) ) ),
            'columns' => min( 6, max( 1, absint( get_theme_mod( 'coletivo_store_columns', 4 ) ) ) ),
            'orderby' => $orderby,
            'order'   => 'ASC' === get_theme_mod( 'coletivo_store_order', 'DESC' ) ? 'ASC' : 'DESC',
        );
        if ( 'categories' === get_theme_mod( 'coletivo_store_source', 'products' ) ) {
            $atts['orderby'] = 'menu_order' === $orderby ? 'menu_order' : 'name';
            $html = WC_Shortcodes::product_categories( $atts );
            return false === strpos( $html, '<li' ) ? '' : $html;
        }
        $atts['on_sale'] = get_theme_mod( 'coletivo_store_on_sale' ) == 1 ? 'true' : 'false';
        $html = WC_Shortcodes::products( $atts );
        return false === strpos( $html, '<li' ) ? '' : $html;
    }
}

if ( ! function_exists( 'coletivo_get_content_section_page' ) ) {
    /**
     * Get the page printed by the Content section.
     *
     * @since 1.9.4
     *
     * @return WP_Post|null Nothing when there is no content that the visitor can read.
     */
    function coletivo_get_content_section_page() {
        $page_id = absint( get_theme_mod( 'coletivo_content_page', 0 ) );
        $page_id = $page_id ? apply_filters( 'wpml_object_id', $page_id, 'page', true ) : get_queried_object_id();
        $page    = $page_id ? get_post( $page_id ) : null;
        if ( ! $page || 'page' !== $page->post_type || '' === trim( $page->post_content ) ) {
            return null;
        }
        // Another page must be public, the displayed one was checked by WordPress.
        if ( get_queried_object_id() !== $page->ID && 'publish' !== $page->post_status ) {
            return null;
        }
        return $page;
    }
}

if ( ! function_exists( 'coletivo_get_page_gallery_images' ) ) {
    /**
     * Get the images of all galleries of a page, from the block editor or from
     * the classic [gallery] shortcode.
     *
     * @since 1.9.1
     *
     * @param int $page_id
     * @return array List of arrays with id, url and alt.
     */
    function coletivo_get_page_gallery_images( $page_id ) {
        $page = $page_id ? get_post( $page_id ) : null;
        if ( ! $page ) {
            return array();
        }
        return coletivo_get_block_gallery_images( parse_blocks( $page->post_content ), $page->ID );
    }

    /**
     * Find gallery images in a list of blocks.
     *
     * @since 1.9.1
     *
     * @param array $blocks  Parsed blocks.
     * @param int   $page_id Page of the blocks, used by [gallery] without ids.
     * @param array $refs    Synced patterns already open, to avoid endless loops.
     * @return array
     */
    function coletivo_get_block_gallery_images( $blocks, $page_id, $refs = array() ) {
        $images = array();
        foreach ( $blocks as $block ) {
            $attrs = $block['attrs'];
            if ( 'core/gallery' === $block['blockName'] ) {
                $found = array();
                foreach ( $block['innerBlocks'] as $inner ) {
                    if ( 'core/image' === $inner['blockName'] ) {
                        $found[] = coletivo_get_html_image( $inner['innerHTML'], isset( $inner['attrs']['id'] ) ? $inner['attrs']['id'] : 0 );
                    }
                }
                // Galleries saved before WordPress 5.9 only keep a list of ids.
                if ( ! $found && ! empty( $attrs['ids'] ) ) {
                    foreach ( (array) $attrs['ids'] as $id ) {
                        $found[] = array( 'id' => absint( $id ), 'url' => '', 'alt' => '' );
                    }
                }
                $images = array_merge( $images, $found );
            } elseif ( 'core/block' === $block['blockName'] && ! empty( $attrs['ref'] ) ) {
                $ref     = absint( $attrs['ref'] );
                $pattern = in_array( $ref, $refs, true ) ? null : get_post( $ref );
                if ( $pattern && 'wp_block' === $pattern->post_type && 'publish' === $pattern->post_status ) {
                    $images = array_merge( $images, coletivo_get_block_gallery_images( parse_blocks( $pattern->post_content ), $page_id, array_merge( $refs, array( $ref ) ) ) );
                }
            } elseif ( ! empty( $block['innerBlocks'] ) ) {
                $images = array_merge( $images, coletivo_get_block_gallery_images( $block['innerBlocks'], $page_id, $refs ) );
            } elseif ( has_shortcode( $block['innerHTML'], 'gallery' ) ) {
                preg_match_all( '/' . get_shortcode_regex( array( 'gallery' ) ) . '/', $block['innerHTML'], $matches );
                foreach ( $matches[3] as $match ) {
                    $atts = shortcode_parse_atts( $match );
                    if ( ! empty( $atts['ids'] ) ) {
                        $ids = wp_parse_id_list( $atts['ids'] );
                    } else {
                        $ids = array_keys( get_attached_media( 'image', empty( $atts['id'] ) ? $page_id : absint( $atts['id'] ) ) );
                    }
                    foreach ( $ids as $id ) {
                        $images[] = array( 'id' => $id, 'url' => '', 'alt' => '' );
                    }
                }
            }
        }
        return $images;
    }

    /**
     * Get the address and the alternative text of the first image of some HTML.
     *
     * @since 1.9.1
     *
     * @param string $html
     * @param int    $id Attachment id.
     * @return array
     */
    function coletivo_get_html_image( $html, $id ) {
        $image = array( 'id' => absint( $id ), 'url' => '', 'alt' => '' );
        $tags  = new WP_HTML_Tag_Processor( $html );
        if ( $tags->next_tag( 'img' ) ) {
            $image['url'] = (string) $tags->get_attribute( 'src' );
            $image['alt'] = (string) $tags->get_attribute( 'alt' );
        }
        return $image;
    }
}

if ( ! function_exists( 'coletivo_get_section_gallery_data' ) ) {
    /**
     * Get Gallery data
     *
     * @since 1.2.6
     *
     * @return array
     */
    function coletivo_get_section_gallery_data()
    {

        $source = 'page'; // get_theme_mod( 'coletivo_gallery_source' );
        if( has_filter( 'coletivo_get_section_gallery_data' ) ) {
            $data =  apply_filters( 'coletivo_get_section_gallery_data', false );
            return $data;
        }

        $data = array();

        switch ( $source ) {
            default:
                $page_id = absint( get_theme_mod( 'coletivo_gallery_source_page' ) );
                $size    = apply_filters( 'coletivo_gallery_page_img_size', 'coletivo-medium' );

                foreach ( coletivo_get_page_gallery_images( $page_id ) as $image ) {
                    $post = $image['id'] ? get_post( $image['id'] ) : null;
                    if ( $post ) {
                        $thumb = wp_get_attachment_image_src( $post->ID, $size );
                        $full  = wp_get_attachment_image_src( $post->ID, 'full' );
                        if ( $thumb && $full ) {
                            $data[ $post->ID ] = array(
                                'id'        => $post->ID,
                                'thumbnail' => $thumb[0],
                                'full'      => $full[0],
                                'title'     => $post->post_title,
                                'content'   => $post->post_content,
                            );
                            continue;
                        }
                    }
                    // Images inserted by URL are not in the media library.
                    if ( $image['url'] ) {
                        $data[ $image['url'] ] = array(
                            'id'        => 0,
                            'thumbnail' => $image['url'],
                            'full'      => $image['url'],
                            'title'     => $image['alt'],
                            'content'   => '',
                        );
                    }
                }
            break;
        }

        return $data;

    }
}

/**
 * Generate HTML content for gallery items.
 *
 * @since 1.2.6
 *
 * @param $data
 * @param bool|true $inner
 * @return string
 */
function coletivo_gallery_html( $data, $inner = true, $size = 'thumbnail' ) {
    $max_item = get_theme_mod( 'coletivo_g_number', 10 );
    $html = '';
    if ( ! is_array( $data ) ) {
        return $html;
    }
    $n = count( $data );
    if ( $max_item > $n ) {
        $max_item =  $n;
    }
    $i = 0;
    while( $i < $max_item ){
        $photo = current( $data );
        $i ++ ;
        if ( $size == 'full' ) {
            $thumb = $photo['full'];
        } else {
            $thumb = $photo['thumbnail'];
        }

        // The lightbox prints data-sub-html as HTML after the browser decodes the
        // attribute, so the title is escaped once as text and again (double
        // encoding) as attribute. See CVE-2025-5092.
        $title   = html_entity_decode( wp_strip_all_tags( $photo['title'] ), ENT_QUOTES, 'UTF-8' );
        $caption = '<span>' . htmlspecialchars( $title, ENT_QUOTES, 'UTF-8' ) . '</span>';

        $name  = '' !== trim( $title ) ? $title : sprintf( /* translators: %d: number of the photo. */ __( 'Photo %d', 'coletivo' ), $i );
        $html .= '<a href="' . esc_url( $photo['full'] ) . '" class="g-item" aria-label="' . esc_attr( $name ) . '" title="' . htmlspecialchars( $title, ENT_QUOTES, 'UTF-8' ) . '" data-sub-html="' . htmlspecialchars( $caption, ENT_QUOTES, 'UTF-8' ) . '">';
        if ( $inner ) {
            $html .= '<span class="inner">';
                $html .= '<span class="inner-content">';
                $html .= '<img src="'.esc_url( $thumb ).'" alt="">';
                $html .= '</span>';
            $html .= '</span>';
        } else {
            $html .= '<img src="'.esc_url( $thumb ).'" alt="">';
        }

        $html .= '</a>';
        next( $data );
    }
    reset( $data );

    return $html;
}


/**
 * Generate Gallery HTML
 *
 * @since 1.2.6
 * @param bool|true $echo
 * @return string
 */
function coletivo_gallery_generate( $echo = true ){

    $div = '';

    $data = coletivo_get_section_gallery_data();
    $display_type = get_theme_mod( 'coletivo_gallery_display', 'grid' );
    $lightbox = get_theme_mod( 'coletivo_g_lightbox', 1 );
    $class = '';
    if ( $lightbox ) {
        $class = ' enable-lightbox ';
    }
    $col = absint( get_theme_mod( 'coletivo_g_col', 4 ) );
    if ( $col <= 0 ) {
        $col = 4;
    }
    switch( $display_type ) {
        case 'masonry':
            $html = coletivo_gallery_html( $data );
            if ( $html ) {
                $div .= '<div data-col="'.$col.'" class="g-zoom-in gallery-masonry '.$class.' gallery-grid g-col-'.$col.'">';
                $div .= $html;
                $div .= '</div>';
            }
            break;
        case 'carousel':
            $html = coletivo_gallery_html( $data );
            if ( $html ) {
                $div .= '<div data-col="'.$col.'" class="g-zoom-in gallery-carousel'.$class.'">';
                $div .= $html;
                $div .= '</div>';
            }
            break;
        case 'slider':
            $html = coletivo_gallery_html( $data , true , 'full' );
            if ( $html ) {
                $div .= '<div class="gallery-slider'.$class.'">';
                $div .= $html;
                $div .= '</div>';
            }
            break;
        case 'justified':
            $html = coletivo_gallery_html( $data, false );
            if ( $html ) {
                $gallery_spacing = absint( get_theme_mod( 'coletivo_g_spacing', 20 ) );
                $row_height = absint( get_theme_mod( 'coletivo_g_row_height', 120 ) );
                $div .= '<div data-row-height="'.$row_height.'" data-spacing="'.$gallery_spacing.'" class="g-zoom-in gallery-justified'.$class.'">';
                $div .= $html;
                $div .= '</div>';
            }
            break;
        default: // grid
            $html = coletivo_gallery_html( $data );
            if ( $html ) {
                $div .= '<div class="gallery-grid g-zoom-in '.$class.' g-col-'.$col .'">';
                $div .= $html;
                $div .= '</div>';
            }
            break;
    }

    if ( $echo ) {
        echo $div;
    } else {
        return $div;
    }

}


if ( ! function_exists( 'coletivo_footer_developer' ) ) {
    /**
     * Print the logo or the name of who developed the site.
     *
     * @since 1.9.3
     */
    function coletivo_footer_developer() {
        $logo = get_theme_mod( 'coletivo_footer_dev_logo' );
        $name = get_theme_mod( 'coletivo_footer_dev_name' );
        $link = get_theme_mod( 'coletivo_footer_dev_link' );
        if ( ! get_theme_mod( 'coletivo_footer_dev_show' ) || ( ! $logo && ! $name ) ) {
            return;
        }
        $html = $logo ? '<img src="' . esc_url( $logo ) . '" alt="' . esc_attr( $name ) . '">' : esc_html( $name );
        if ( $link ) {
            $html = '<a href="' . esc_url( $link ) . '" target="_blank" rel="noopener noreferrer">' . $html . '</a>';
        }
        /* translators: %s: logo or name of the developer */
        echo ' <span class="sep"> &ndash; </span> <span class="site-developer">' . sprintf( esc_html__( 'Developed by %s', 'coletivo' ), $html ) . '</span>';
    }
}

if ( ! function_exists( 'coletivo_footer_site_info' ) ) {
    /**
     * Add Copyright and Credit text to footer
     * @since 1.1.3
     */
    function coletivo_footer_site_info()
    {
        ?>
        <?php $coletivo_footer_text = get_theme_mod( 'coletivo_footer_text', esc_html__('Few Rights Reserved', 'coletivo') );?>
        <?php $coletivo_footer_text_link = get_theme_mod( 'coletivo_footer_text_link' );?>
        <?php if ( $coletivo_footer_text_link != '' ) echo '<a href="' . esc_url( $coletivo_footer_text_link ) . '" target="_blank" rel="noopener noreferrer">'; ?>
        <?php if ( $coletivo_footer_text != '' ) echo '<div class="container">' . esc_html( $coletivo_footer_text) . '</div>'; ?>
        <?php if ( $coletivo_footer_text_link != '' ) echo '</a>'; ?>

        <?php printf(esc_html__('%2$s %1$s', 'coletivo'), esc_attr(date('Y')), esc_attr(get_bloginfo())); ?>
        <span class="sep"> &ndash; </span>
        <?php printf(esc_html__('Proudly Powered by %1$s', 'coletivo'), '<a href="' . esc_url('https://br.wordpress.org', 'coletivo') . '">WordPress</a>'); ?>
        <?php coletivo_footer_developer(); ?>
        <?php
    }
}
add_action( 'coletivo_footer_site_info', 'coletivo_footer_site_info' );


/**
 * Breadcrumb NavXT Compatibility.
 */
function coletivo_breadcrumb() {
	if ( function_exists('bcn_display') ) {
        ?>
        <nav class="breadcrumbs" typeof="BreadcrumbList" vocab="http://schema.org/" aria-label="<?php esc_attr_e( 'Breadcrumbs', 'coletivo' ); ?>">
            <div class="container">
                <?php bcn_display(); ?>
            </div>
        </nav>
        <?php
	}
}

if ( ! function_exists( 'coletivo_is_selective_refresh' ) ) {
    function coletivo_is_selective_refresh()
    {
        return isset($GLOBALS['coletivo_is_selective_refresh']) && $GLOBALS['coletivo_is_selective_refresh'] ? true : false;
    }
}

/**
 * Get blog posts class
 * @return array
 */
function coletivo_get_blog_post_class() {
    $style = get_theme_mod( 'coletivo_blog_page_style', 'grid' );
    $classes = '';
    if ( 'list' === $style ) {
        $classes = array( 'list-style' );
    } else {
        $classes = array('list-article', 'clearfix');
    }
    return $classes;
}

