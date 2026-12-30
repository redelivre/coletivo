<?php
/**
 * coletivo functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package coletivo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Before anything else, because it tells WordPress the type of the theme.
require get_template_directory() . '/inc/block-theme.php';

/**
 * Use the Spanish translation in all Spanish locales, e.g. es_MX and es_AR.
 *
 * @since 2.0
 *
 * @param string $file   Path of the .mo file.
 * @param string $domain
 * @return string
 */
function coletivo_spanish_translation( $file, $domain ) {
        if ( 'coletivo' === $domain && ! is_readable( $file ) && preg_match( '/^(?:coletivo-)?es_[A-Z]{2}\.mo$/', basename( $file ) ) ) {
                return get_template_directory() . '/languages/es_ES.mo';
        }
        return $file;
}
add_filter( 'load_textdomain_mofile', 'coletivo_spanish_translation', 10, 2 );

if ( ! function_exists( 'coletivo_setup' ) ) :
        /**
         * Sets up theme defaults and registers support for various WordPress features.
         *
         * Note that this function is hooked into the after_setup_theme hook, which
         * runs before the init hook. The init hook is too late for some features, such
         * as indicating support for post thumbnails.
         */
        function coletivo_setup() {
                /*
                 * Make theme available for translation.
                 * Translations can be filed in the /languages/ directory.
                 * If you're building a theme based on coletivo, use a find and replace
                 * to change 'coletivo' to the name of your theme in all the template files.
                 */
                load_theme_textdomain( 'coletivo', get_template_directory() . '/languages' );

                /*
                 * Add default posts and comments RSS feed links to head.
                 */
                add_theme_support( 'automatic-feed-links' );

                /*
                 * Let WordPress manage the document title.
                 * By adding theme support, we declare that this theme does not use a
                 * hard-coded <title> tag in the document head, and expect WordPress to
                 * provide it for us.
                 */
                add_theme_support( 'title-tag' );

                /**
                 * Excerpt for page
                 */
                add_post_type_support( 'page', 'excerpt' );

                /*
                 * Enable support for Post Thumbnails on posts and pages.
                 *
                 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
                 */
                add_theme_support( 'post-thumbnails' );
                add_image_size( 'coletivo-blog-small', 300, 150, true );
                add_image_size( 'coletivo-small', 480, 300, true );
                add_image_size( 'coletivo-medium', 640, 400, true );

                /*
                 * This theme uses wp_nav_menu() in one location.
                 */
                register_nav_menus( array(
                        'primary'      => esc_html__( 'Primary Menu', 'coletivo' ),
                        'secondary'      => esc_html__( 'Page Menu', 'coletivo' ),
                ) );

                /*
                 * Switch default core markup for search form, comment form, and comments
                 * to output valid HTML5.
                 */
                add_theme_support( 'html5', array(
                        'search-form',
                        'comment-form',
                        'comment-list',
                        'gallery',
                        'caption',
                ) );

                /*
                 * This theme styles the visual editor to resemble the theme style.
                 */
                add_editor_style( array_filter( array( 'assets/css/editor-style.css', coletivo_load_default_fonts() ? coletivo_fonts_url() : '' ) ) );

                /*
                 * Block editor.
                 */
                add_theme_support( 'editor-styles' );
                add_theme_support( 'align-wide' );
                add_theme_support( 'responsive-embeds' );
                add_theme_support( 'editor-color-palette', array(
                        array(
                                'name'  => esc_html__( 'Primary Color', 'coletivo' ),
                                'slug'  => 'primary',
                                'color' => maybe_hash_hex_color( get_theme_mod( 'coletivo_primary_color' ) ?: '#03c4eb' ),
                        ),
                        array(
                                'name'  => esc_html__( 'Secondary Color', 'coletivo' ),
                                'slug'  => 'secondary',
                                'color' => coletivo_get_secondary_color(),
                        ),
                        array(
                                'name'  => esc_html__( 'Dark', 'coletivo' ),
                                'slug'  => 'dark',
                                'color' => '#333333',
                        ),
                        array(
                                'name'  => esc_html__( 'Gray', 'coletivo' ),
                                'slug'  => 'gray',
                                'color' => '#777777',
                        ),
                        array(
                                'name'  => esc_html__( 'Light', 'coletivo' ),
                                'slug'  => 'light',
                                'color' => coletivo_get_light_color(),
                        ),
                        array(
                                'name'  => esc_html__( 'White', 'coletivo' ),
                                'slug'  => 'white',
                                'color' => '#ffffff',
                        ),
                ) );

                /*
                 * WooCommerce support.
                 */
                add_theme_support( 'woocommerce' );

        /**
         * Add theme Support custom logo
         * @since WP 4.5
         * @sin 1.2.1
         */
        add_theme_support( 'custom-logo', array(
            'height'      => 36,
            'width'       => 160,
            'flex-height' => true,
            'flex-width'  => true,
            //'header-text' => array( 'site-title',  'site-description' ), //
        ) );

                // Add theme support for selective refresh for widgets.
                add_theme_support( 'customize-selective-refresh-widgets' );

        }
endif;
add_action( 'after_setup_theme', 'coletivo_setup' );

/**
 * Set the initial configs in theme activation
 */
add_action( 'after_setup_theme', 'coletivo_initial_config' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function coletivo_content_width() {
        $GLOBALS['content_width'] = apply_filters( 'coletivo_content_width', 800 );
}
add_action( 'after_setup_theme', 'coletivo_content_width', 0 );

/**
* Add theme support for Portfolio Custom Post Type.
*/
add_action( 'after_setup_theme', 'slug_jetpack_portfolio_cpt' );
function slug_jetpack_portfolio_cpt() {
        add_theme_support( 'jetpack-portfolio' );
}

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
add_action( 'widgets_init', 'coletivo_widgets_init' );
function coletivo_widgets_init() {
        register_sidebar(

                array(
                'name'          => esc_html__( 'Sidebar', 'coletivo' ),
                'id'            => 'sidebar-1',
                'description'   => esc_html__('Default sidebar for blog template', 'coletivo'),
                'before_widget' => '<aside id="%1$s" class="widget %2$s">',
                'after_widget'  => '</aside>',
                'before_title'  => '<h2 class="widget-title">',
                'after_title'   => '</h2>',
                ) );

        register_sidebar(
                array(
                'name'          => esc_html__( 'Page', 'coletivo' ),
                'id'            => 'sidebar-2',
                'description'   => esc_html__('Sidebar for template With Sidebar', 'coletivo'),
                'before_widget' => '<aside id="%1$s" class="widget %2$s">',
                'after_widget'  => '</aside>',
                'before_title'  => '<h2 class="widget-title">',
                'after_title'   => '</h2>',
                ) );

        for ( $i = 1; $i <= 4; $i++ ) {
                register_sidebar(
                        array(
                        /* translators: %d: column number */
                        'name'          => sprintf( esc_html__( 'Footer: column %d', 'coletivo' ), $i ),
                        'id'            => 'footer-' . $i,
                        'description'   => esc_html__( 'Only the columns with widgets are shown.', 'coletivo' ),
                        'before_widget' => '<div id="%1$s" class="widget %2$s">',
                        'after_widget'  => '</div>',
                        'before_title'  => '<h2 class="widget-title">',
                        'after_title'   => '</h2>',
                        ) );
        }

        // Columns of the Widgets section.
        foreach ( coletivo_get_widgets_suffixes() as $suffix => $name ) {
            for ( $i = 1; $i <= 4; $i++ ) {
                register_sidebar(
                        array(
                        /* translators: %d: column number */
                        'name'          => trim( sprintf( esc_html__( 'Widgets Section: column %d', 'coletivo' ), $i ) . ' ' . $name ),
                        'id'            => 'section-widgets-' . $i . $suffix,
                        'description'   => esc_html__( 'Shown in the Widgets section of the front page.', 'coletivo' ),
                        'before_widget' => '<div id="%1$s" class="widget %2$s">',
                        'after_widget'  => '</div>',
                        'before_title'  => '<h3 class="widget-title">',
                        'after_title'   => '</h3>',
                        ) );
            }
        }

}

/**
 * Enqueue scripts and styles.
 */
function coletivo_scripts() {
        $theme_version = wp_get_theme( get_template() )->get( 'Version' );

        // Check if a child theme or a plugin disable default fonts
        if ( coletivo_load_default_fonts() ) {
                wp_enqueue_style( 'coletivo-fonts', coletivo_fonts_url(), array(), null );
        }
        wp_enqueue_style( 'coletivo-animate', get_template_directory_uri() .'/assets/css/animate.min.css', array(), '1.0.0' );
        wp_enqueue_style( 'coletivo-fa', get_template_directory_uri() .'/assets/css/font-awesome.min.css', array(), '6.7.2' );
        wp_enqueue_style( 'coletivo-bootstrap', get_template_directory_uri() .'/assets/css/bootstrap.min.css', array(), '5.3.9' );
        wp_enqueue_style( 'coletivo-style', get_template_directory_uri().'/style.css', array( 'coletivo-bootstrap' ), $theme_version );
        if ( is_child_theme() ) {
                wp_enqueue_style( 'coletivo-style-child', get_stylesheet_directory_uri() .'/style.css', array( 'coletivo-style' ), wp_get_theme()->get( 'Version' ) );
        }
        wp_enqueue_script( 'jquery' );
        wp_enqueue_script( 'coletivo-js-plugins', get_template_directory_uri() . '/assets/js/plugins.js', array( 'jquery' ), $theme_version, true );
        wp_enqueue_script( 'coletivo-theme', get_template_directory_uri() . '/assets/js/theme.js', array( 'jquery', 'coletivo-js-plugins' ), $theme_version, true );
        if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
                wp_enqueue_script( 'comment-reply' );
        }

        // Animation from settings.
        $coletivo_js_settings = array(
                'coletivo_disable_animation'     => get_theme_mod( 'coletivo_animation_disable' ),
                'coletivo_disable_sticky_header' => get_theme_mod( 'coletivo_sticky_header_disable' ),
                'coletivo_vertical_align_menu'   => get_theme_mod( 'coletivo_vertical_align_menu' ),
                'hero_animation'                                 => get_theme_mod( 'coletivo_hero_option_animation', 'flipInX' ),
                'hero_speed'                                     => intval( get_theme_mod( 'coletivo_hero_option_speed', 5000 ) ),
        );
          // Load gallery scripts
    $sections_page = coletivo_get_sections_page();
    $displays      = array();
    foreach ( coletivo_get_sections_of_type( 'gallery', $sections_page ) as $section ) {
        if ( 1 != coletivo_get_section_mod( 'coletivo_gallery_disable', $section, $sections_page, 1 ) ) {
            $displays[] = coletivo_get_section_mod( 'coletivo_gallery_display', $section, $sections_page, 'grid' );
        }
    }
    if ( $displays || is_customize_preview() ) {
        $coletivo_js_settings['gallery_enable'] = 1;
        if ( ! is_customize_preview() ) {
          foreach ( array_unique( $displays ) as $display ) {
            switch ( $display ) {
                case 'masonry':
                    wp_enqueue_script('coletivo-gallery-masonry', get_template_directory_uri() . '/assets/js/isotope.pkgd.min.js', array( 'jquery' ), $theme_version );
                    break;
                case 'justified':
                    wp_enqueue_script('coletivo-gallery-justified', get_template_directory_uri() . '/assets/js/jquery.justifiedGallery.min.js', array( 'jquery' ), $theme_version );
                    break;
                case 'slider':
                case 'carousel':
                    wp_enqueue_script('coletivo-gallery-carousel', get_template_directory_uri() . '/assets/js/owl.carousel.min.js', array( 'jquery' ), $theme_version );
                    break;
                default:
                    break;
            }
          }
        } else {
            wp_enqueue_script('coletivo-gallery-masonry', get_template_directory_uri() . '/assets/js/isotope.pkgd.min.js', array( 'jquery' ), $theme_version );
            wp_enqueue_script('coletivo-gallery-justified', get_template_directory_uri() . '/assets/js/jquery.justifiedGallery.min.js', array( 'jquery' ), $theme_version );
            wp_enqueue_script('coletivo-gallery-carousel', get_template_directory_uri() . '/assets/js/owl.carousel.min.js', array( 'jquery' ), $theme_version );
        }

    }

    wp_enqueue_style( 'coletivo-gallery-lightgallery', get_template_directory_uri().'/assets/css/lightgallery.css', array(), $theme_version );

    if ( is_front_page() && is_page_template( 'template-frontpage.php' ) ) {
        if ( get_theme_mod( 'coletivo_header_scroll_logo' ) ) {
            $coletivo_js_settings['is_home'] = 1;
        }
    }
        wp_localize_script( 'jquery', 'coletivo_js_settings', apply_filters( 'coletivo_js_settings', $coletivo_js_settings ) );

}
add_action( 'wp_enqueue_scripts', 'coletivo_scripts' );


/**
 * Check if the Google fonts of the theme are used.
 *
 * @since 2.0
 *
 * @return bool
 */
function coletivo_load_default_fonts() {
        return true === apply_filters( 'coletivo_load_default_fonts', 1 != get_theme_mod( 'coletivo_google_fonts_disable' ) );
}

if ( ! function_exists( 'coletivo_fonts_url' ) ) :
        /**
         * Register default Google fonts
         */
        function coletivo_fonts_url() {
            $fonts_url = '';

                /* Translators: If there are characters in your language that are not
            * supported by Open Sans, translate this to 'off'. Do not translate
            * into your own language.
            */
            $open_sans = _x( 'on', 'Open Sans font: on or off', 'coletivo' );

            /* Translators: If there are characters in your language that are not
            * supported by Raleway, translate this to 'off'. Do not translate
            * into your own language.
            */
            $raleway = _x( 'on', 'Raleway font: on or off', 'coletivo' );

            if ( 'off' !== $raleway || 'off' !== $open_sans ) {
                $font_families = array();

                if ( 'off' !== $raleway ) {
                    $font_families[] = 'Raleway:400,500,600,700,300,100,800,900';
                }

                if ( 'off' !== $open_sans ) {
                    $font_families[] = 'Open Sans:400,300,300italic,400italic,600,600italic,700,700italic';
                }

                $query_args = array(
                    'family' => urlencode( implode( '|', $font_families ) ),
                    'subset' => urlencode( 'latin,latin-ext' ),
                    'display' => 'swap',
                );

                $fonts_url = add_query_arg( $query_args, 'https://fonts.googleapis.com/css' );
            }

            return esc_url_raw( $fonts_url );
        }
endif;

if ( ! function_exists( 'coletivo_admin_scripts' ) ) :
        /**
         * Enqueue scripts for admin page only: Theme info page
         */
        function coletivo_admin_scripts( $hook ) {
                if ( $hook === 'widgets.php' || $hook === 'appearance_page_ft_coletivo'  ) {
                        wp_enqueue_style( 'coletivo-admin-css', get_template_directory_uri() . '/assets/css/admin.css' );
                }
        }
endif;
add_action( 'admin_enqueue_scripts', 'coletivo_admin_scripts' );

// ******************** Coletivo Tips - Clean up WordPress Header START ********************** //
//Remove WordPress version number
function coletivo_remove_version() {
        return '';
}
add_filter('the_generator', 'coletivo_remove_version');
remove_action('wp_head', 'wp_generator');

//Remove Pingbacks
function coletivo_ping( &$links ) {
    $home = get_option( 'home' );
    foreach ( $links as $l => $link )
        if ( 0 === strpos( $link, $home ) )
            unset($links[$l]);
}

add_action( 'pre_ping', 'coletivo_ping' );
remove_action('wp_head','pre_ping');

//Remove api.w.org relation link
remove_action('wp_head', 'rest_output_link_wp_head', 10);
remove_action('wp_head', 'wp_oembed_add_discovery_links', 10);
remove_action('template_redirect', 'rest_output_link_header', 11, 0);

remove_action('wp_head', 'rsd_link'); //Disable XML-RPC RSD link from WordPress Header
remove_action('wp_head', 'wlwmanifest_link'); //Remove wlwmanifest link
remove_action('wp_head', 'wp_shortlink_wp_head', 10, 0); //Remove shortlink
remove_action('wp_head', 'feed_links', 2); // remove rss feed links (make sure you add them in yourself if youre using feedblitz or an rss service)
remove_action('wp_head', 'feed_links_extra', 3); // removes all extra rss feed links
remove_action('wp_head', 'index_rel_link'); // remove link to index page
remove_action('wp_head', 'start_post_rel_link', 10, 0); // remove random post link
remove_action('wp_head', 'parent_post_rel_link', 10, 0); // remove parent post link
remove_action('wp_head', 'adjacent_posts_rel_link', 10, 0); // remove the next and previous post links
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

/**
 * Hide the WordPress version from static resources.
 *
 * Only the version is replaced, by a hash: the other query arguments are
 * needed (e.g. the font families of Google Fonts) and the hash still changes on
 * every update, so browsers do not keep outdated files.
 */
function coletivo_hide_wp_version( $src ) {
        $version = get_bloginfo( 'version' );
        if ( ! is_string( $src ) || false === strpos( $src, 'ver=' . $version ) ) {
                return $src;
        }
        return str_replace( 'ver=' . $version, 'ver=' . substr( wp_hash( $version ), 0, 8 ), $src );
}
add_filter( 'script_loader_src', 'coletivo_hide_wp_version', 15, 1 );
add_filter( 'style_loader_src', 'coletivo_hide_wp_version', 15, 1 );

// Remove the REST API lines from the HTML Header
remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links', 10 );
// Remove the REST API endpoint.
remove_action( 'rest_api_init', 'wp_oembed_register_route' );
// Turn off oEmbed auto discovery.
add_filter( 'embed_oembed_discover', '__return_false' );
// Don't filter oEmbed results.
remove_filter( 'oembed_dataparse', 'wp_filter_oembed_result', 10 );
// Remove oEmbed discovery links.
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
// Remove oEmbed-specific JavaScript from the front-end and back-end.
remove_action( 'wp_head', 'wp_oembed_add_host_js' );
// Remove all embeds rewrite rules.
//add_filter( 'rewrite_rules_array', 'disable_embeds_rewrites' );
// ******************** Clean up WordPress Header END ********************** //

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Custom functions that act independently of the theme templates.
 */
require get_template_directory() . '/inc/extras.php';

/**
 * Sections of the front page.
 */
require get_template_directory() . '/inc/sections.php';
require get_template_directory() . '/inc/section-copies.php';
require get_template_directory() . '/inc/theme-style.php';
require get_template_directory() . '/inc/block-patterns.php';
require get_template_directory() . '/inc/block-icon.php';
require get_template_directory() . '/inc/block-converter.php';
require get_template_directory() . '/inc/block-widgets.php';
require get_template_directory() . '/inc/page-builders.php';
require get_template_directory() . '/inc/variations.php';
require get_template_directory() . '/inc/animations.php';
require get_template_directory() . '/inc/dark-mode.php';
require get_template_directory() . '/inc/accessibility.php';
require get_template_directory() . '/inc/ai-agents.php';
require get_template_directory() . '/inc/external-posts.php';
require get_template_directory() . '/inc/protect-email.php';
require get_template_directory() . '/inc/recommended-plugins.php';
require get_template_directory() . '/inc/section-styles.php';

/**
 * Options of each page.
 */
require get_template_directory() . '/inc/page-options.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Update customizer fields from version < 1.5.1.
 */
require get_template_directory() . '/inc/customizer-update-fields.php';

/**
 * Add theme info page
 */
require get_template_directory() . '/inc/dashboard.php';
