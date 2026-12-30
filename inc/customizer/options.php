<?php
/**
 * Customizer: Theme Options.
 *
 * Loaded by coletivo_customize_register(), which provides $wp_customize,
 * $option_pages and $option_users.
 *
 * @package coletivo
 * @since 2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

	$wp_customize->add_panel( 'theme_options',
		array(
			'priority'       => 22,
			'capability'     => 'edit_theme_options',
			'theme_supports' => '',
			'title'          => esc_html__( 'Theme Options', 'coletivo' ),
			'description'    => '',
		)
	);
	/* Global Settings
	----------------------------------------------------------------------*/
	$wp_customize->add_section( 'coletivo_global_settings' ,
		array(
			'priority'    => 1,
			'title'       => esc_html__( 'Global', 'coletivo' ),
			'description' => '',
			'panel'       => 'theme_options',
		)
	);

	coletivo_customize_add_field( $wp_customize, 'coletivo_style', 'coletivo_global_settings', array(
		'type'        => 'select',
		'label'       => esc_html__( 'Style', 'coletivo' ),
		'description' => esc_html__( 'The Modern style changes fonts, spacing, buttons and cards. The content is the same.', 'coletivo' ),
		'priority'    => 0,
		'choices'     => array(
			'classic' => esc_html__( 'Classic', 'coletivo' ),
			'modern'  => esc_html__( 'Modern', 'coletivo' ),
		),
	), 'classic', 'coletivo_sanitize_choice' );
	$wp_customize->add_setting( 'coletivo_secondary_color', array(
		'default'              => '#10272e',
		'sanitize_callback'    => 'sanitize_hex_color_no_hash',
		'sanitize_js_callback' => 'maybe_hash_hex_color',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'coletivo_secondary_color', array(
		'label'           => esc_html__( 'Secondary Color', 'coletivo' ),
		'description'     => esc_html__( 'Footer, Counter section and Hero of the Modern style.', 'coletivo' ),
		'section'         => 'coletivo_global_settings',
		'priority'        => 2,
		'active_callback' => 'coletivo_is_modern_style',
	) ) );
	coletivo_customize_add_field( $wp_customize, 'coletivo_modern_fonts', 'coletivo_global_settings', array(
		'type'            => 'select',
		'label'           => esc_html__( 'Fonts', 'coletivo' ),
		'priority'        => 3,
		'active_callback' => 'coletivo_is_modern_style',
		'choices'         => array(
			'theme'  => 'Bricolage Grotesque + Figtree',
			'system' => esc_html__( 'Fonts of the device', 'coletivo' ),
		),
	), 'theme', 'coletivo_sanitize_choice' );

	// Primary Color
	$wp_customize->add_setting( 'coletivo_primary_color', array('sanitize_callback' => 'sanitize_hex_color_no_hash', 'sanitize_js_callback' => 'maybe_hash_hex_color', 'default' => '#03c4eb' ) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'coletivo_primary_color',
		array(
			'label'       => esc_html__( 'Primary Color', 'coletivo' ),
			'section'     => 'coletivo_global_settings',
			'description' => '',
			'priority'    => 1
		)
	));


	// Disable Animation
	$wp_customize->add_setting( 'coletivo_animation_disable',
		array(
			'sanitize_callback' => 'coletivo_sanitize_checkbox',
			'default'           => '',
		)
	);
	$wp_customize->add_control( 'coletivo_animation_disable',
		array(
			'type'        => 'checkbox',
			'label'       => esc_html__('Disable animation effect?', 'coletivo'),
			'section'     => 'coletivo_global_settings',
			'description' => esc_html__('Check this box to disable all element animation when scroll.', 'coletivo')
		)
	);

	// Header Transparent
	$wp_customize->add_setting( 'coletivo_header_transparent',
		array(
			'sanitize_callback' => 'coletivo_sanitize_checkbox',
			'default'           => '',
			'active_callback'   => 'coletivo_showon_frontpage'
		)
	);
	$wp_customize->add_control( 'coletivo_header_transparent',
		array(
			'type'        => 'checkbox',
			'label'       => esc_html__('Header Transparent', 'coletivo'),
			'section'     => 'coletivo_global_settings',
			'description' => esc_html__('Apply for front page template only.', 'coletivo')
		)
	);

	/* Header
	----------------------------------------------------------------------*/
	coletivo_customize_add_field( $wp_customize, 'coletivo_sidebar_layout', 'coletivo_global_settings', array(
		'type'        => 'select',
		'label'       => esc_html__( 'Sidebar', 'coletivo' ),
		'description' => esc_html__( 'For the blog, search and pages with sidebar.', 'coletivo' ),
		'choices'     => array(
			'right' => esc_html__( 'On the right', 'coletivo' ),
			'left'  => esc_html__( 'On the left', 'coletivo' ),
			'no'    => esc_html__( 'Without sidebar', 'coletivo' ),
		),
	), 'right', 'coletivo_sanitize_choice' );
	coletivo_customize_add_field( $wp_customize, 'coletivo_google_fonts_disable', 'coletivo_global_settings', array(
		'type'        => 'checkbox',
		'label'       => esc_html__( 'Disable Google Fonts?', 'coletivo' ),
		'description' => esc_html__( 'The site uses the fonts of the device and does not connect to Google.', 'coletivo' ),
	), '', 'coletivo_sanitize_checkbox' );
	$wp_customize->add_section( 'coletivo_header_settings' ,
		array(
			'priority'    => 5,
			'title'       => esc_html__( 'Header', 'coletivo' ),
			'description' => '',
			'panel'       => 'theme_options',
		)
	);
	// Header BG Color
	$wp_customize->add_setting( 'coletivo_header_bg_color',
		array(
			'sanitize_callback' => 'sanitize_hex_color_no_hash',
			'sanitize_js_callback' => 'maybe_hash_hex_color',
			'default' => ''
		) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'coletivo_header_bg_color',
		array(
			'label'       => esc_html__( 'Background Color', 'coletivo' ),
			'section'     => 'coletivo_header_settings',
			'description' => '',
		)
	));
	// Site Title Color
	$wp_customize->add_setting( 'coletivo_logo_text_color',
		array(
			'sanitize_callback' => 'sanitize_hex_color_no_hash',
			'sanitize_js_callback' => 'maybe_hash_hex_color',
			'default' => ''
		) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'coletivo_logo_text_color',
		array(
			'label'       => esc_html__( 'Site Title Color', 'coletivo' ),
			'section'     => 'coletivo_header_settings',
			'description' => esc_html__( 'Only set if you don\'t use an image logo.', 'coletivo' ),
		)
	));
	// Header Menu Color
	$wp_customize->add_setting( 'coletivo_menu_color',
		array(
			'sanitize_callback' => 'sanitize_hex_color_no_hash',
			'sanitize_js_callback' => 'maybe_hash_hex_color',
			'default' => ''
		) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'coletivo_menu_color',
		array(
			'label'       => esc_html__( 'Menu Link Color', 'coletivo' ),
			'section'     => 'coletivo_header_settings',
			'description' => '',
		)
	));
	// Header Menu Hover Color
	$wp_customize->add_setting( 'coletivo_menu_hover_color',
		array(
			'sanitize_callback' => 'sanitize_hex_color_no_hash',
			'sanitize_js_callback' => 'maybe_hash_hex_color',
			'default' => ''
		) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'coletivo_menu_hover_color',
		array(
			'label'       => esc_html__( 'Menu Link Hover/Active Color', 'coletivo' ),
			'section'     => 'coletivo_header_settings',
			'description' => '',
		)
	));
	// Header Menu Hover BG Color
	$wp_customize->add_setting( 'coletivo_menu_hover_bg_color',
		array(
			'sanitize_callback' => 'sanitize_hex_color_no_hash',
			'sanitize_js_callback' => 'maybe_hash_hex_color',
			'default' => ''
		) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'coletivo_menu_hover_bg_color',
		array(
			'label'       => esc_html__( 'Menu Link Hover/Active BG Color', 'coletivo' ),
			'section'     => 'coletivo_header_settings',
			'description' => '',
		)
	));
	// Reponsive Mobile button color
	$wp_customize->add_setting( 'coletivo_menu_toggle_button_color',
		array(
			'sanitize_callback' => 'sanitize_hex_color_no_hash',
			'sanitize_js_callback' => 'maybe_hash_hex_color',
			'default' => ''
		) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'coletivo_menu_toggle_button_color',
		array(
			'label'       => esc_html__( 'Responsive Menu Button Color', 'coletivo' ),
			'section'     => 'coletivo_header_settings',
			'description' => '',
		)
	));
	// Vertical align menu
	$wp_customize->add_setting( 'coletivo_vertical_align_menu',
		array(
			'sanitize_callback' => 'coletivo_sanitize_checkbox',
			'default'           => '',
		)
	);
	$wp_customize->add_control( 'coletivo_vertical_align_menu',
		array(
			'type'        => 'checkbox',
			'label'       => esc_html__('Center vertical align for menu', 'coletivo'),
			'section'     => 'coletivo_header_settings',
			'description' => esc_html__('If you use logo and your logo is too tall, check this box to auto vertical align menu.', 'coletivo')
		)
	);

	// Disable Sticky Header
	$wp_customize->add_setting( 'coletivo_sticky_header_disable',
		array(
			'sanitize_callback' => 'coletivo_sanitize_checkbox',
			'default'           => '',
		)
	);
	$wp_customize->add_control( 'coletivo_sticky_header_disable',
		array(
			'type'        => 'checkbox',
			'label'       => esc_html__('Disable Sticky Header?', 'coletivo'),
			'section'     => 'coletivo_header_settings',
			'description' => esc_html__('Check this box to disable sticky header when scroll.', 'coletivo')
		)
	);

/* Footer
	----------------------------------------------------------------------*/
	$wp_customize->add_section( 'coletivo_footer_settings' ,
		array(
			'priority'    => 10,
			'title'       => esc_html__( 'Footer', 'coletivo' ),
			'description' => '',
			'panel'       => 'theme_options',
		)
	);

	// Footer custom Text
	$wp_customize->add_setting( 'coletivo_footer_text',
		array(
			'sanitize_callback' => 'sanitize_text_field',
			'default'           => esc_html__( 'Few Rights Reserved', 'coletivo' ),
			'transport'			=> 'refresh',
		)
	);
	$wp_customize->add_control( 'coletivo_footer_text',
		array(
			'type'        => 'text',
			'label'       => esc_html__('Footer Text', 'coletivo'),
			'section'     => 'coletivo_footer_settings',
			'description' => ''
		)
	);
	// Footer custom Link
	$wp_customize->add_setting( 'coletivo_footer_text_link',
		array(
			'sanitize_callback' => 'esc_url',
			'default'           => esc_url( home_url( '/' )),
			'transport'			=> 'refresh',
		)
	);
	$wp_customize->add_control( 'coletivo_footer_text_link',
		array(
			'type'  =>'text',
			'label'       => esc_html__('Footer Link', 'coletivo'),
			'section'     => 'coletivo_footer_settings',
			'description' => ''
		)
	);

	// Developer logo
	$wp_customize->add_setting( 'coletivo_footer_dev_show',
		array(
			'sanitize_callback' => 'coletivo_sanitize_checkbox',
			'default'           => '',
		)
	);
	$wp_customize->add_control( 'coletivo_footer_dev_show',
		array(
			'type'    => 'checkbox',
			'label'   => esc_html__( 'Show who developed the site?', 'coletivo' ),
			'section' => 'coletivo_footer_settings',
		)
	);
	$wp_customize->add_setting( 'coletivo_footer_dev_logo',
		array(
			'sanitize_callback' => 'esc_url_raw',
			'default'           => '',
		)
	);
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'coletivo_footer_dev_logo',
		array(
			'label'           => esc_html__( 'Developer Logo', 'coletivo' ),
			'section'         => 'coletivo_footer_settings',
			'active_callback' => 'coletivo_is_footer_dev_enabled',
		)
	) );
	$wp_customize->add_setting( 'coletivo_footer_dev_name',
		array(
			'sanitize_callback' => 'sanitize_text_field',
			'default'           => '',
		)
	);
	$wp_customize->add_control( 'coletivo_footer_dev_name',
		array(
			'label'           => esc_html__( 'Developer Name', 'coletivo' ),
			'description'     => esc_html__( 'Shown when there is no logo and read by screen readers.', 'coletivo' ),
			'section'         => 'coletivo_footer_settings',
			'active_callback' => 'coletivo_is_footer_dev_enabled',
		)
	);
	$wp_customize->add_setting( 'coletivo_footer_dev_link',
		array(
			'sanitize_callback' => 'esc_url_raw',
			'default'           => '',
		)
	);
	$wp_customize->add_control( 'coletivo_footer_dev_link',
		array(
			'type'            => 'url',
			'label'           => esc_html__( 'Developer Link', 'coletivo' ),
			'section'         => 'coletivo_footer_settings',
			'active_callback' => 'coletivo_is_footer_dev_enabled',
		)
	);

	// Footer Info BG Color
	$wp_customize->add_setting( 'coletivo_footer_info_bg', array(
		'sanitize_callback' => 'sanitize_hex_color_no_hash',
		'sanitize_js_callback' => 'maybe_hash_hex_color',
		'default' => '',
		'transport' => 'postMessage'
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'coletivo_footer_info_bg',
		array(
			'label'       => esc_html__( 'Footer Info Background', 'coletivo' ),
			'section'     => 'coletivo_footer_settings',
			'description' => '',
		)
	));

	// Disable Back to top
	$wp_customize->add_setting( 'coletivo_btt_disable',
		array(
			'sanitize_callback' => 'coletivo_sanitize_checkbox',
			'default'           => '',
			'transport'			=> 'postMessage'
		)
	);
	$wp_customize->add_control( 'coletivo_btt_disable',
		array(
			'type'        => 'checkbox',
			'label'       => esc_html__('Hide footer back to top?', 'coletivo'),
			'section'     => 'coletivo_footer_settings',
			'description' => esc_html__('Check this box to hide footer back to top button.', 'coletivo')
		)
	);

	/* Blog page Settings
	----------------------------------------------------------------------*/
	$wp_customize->add_section( 'coletivo_blog_page' ,
		array(
			'priority'		=> 15,
			'title'			=> esc_html__( 'Blog Settings', 'coletivo' ),
			'description'	=> '',
			'panel'			=> 'theme_options'
		)
	);
	$wp_customize->add_setting( 'coletivo_blog_page_style',
		array(
			'sanitize_callback' => 'coletivo_sanitize_text',
			'default'           => '',
		)
	);
	$wp_customize->add_control( 'coletivo_blog_page_style',
		array(
			'label'     	=> esc_html__( 'Blog style', 'coletivo' ),
			'section' 		=> 'coletivo_blog_page',
			'description'   => '',
			'type' => 'radio',
			'default' => 'grid',
			'choices' => array(
				'grid' => __( 'Grid', 'coletivo'),
				'list'  => __( 'List', 'coletivo' ),
			),
		)
	);

	/* Hero options
	----------------------------------------------------------------------*/
	$wp_customize->add_section(
		'coletivo_hero_options',
		array(
			'title'       => __( 'Hero Options', 'coletivo' ),
			'panel'       => 'theme_options',
			'priority'		=> 20,
		)
	);
	$wp_customize->add_setting(
		'coletivo_hero_option_animation',
		array(
			'default'              => 'flipInX',
			'sanitize_callback'    => 'sanitize_text_field',
		)
	);
	/**
	 * @see https://github.com/daneden/animate.css
	 */
	$animations_css = 'bounce flash pulse rubberBand shake headShake swing tada wobble jello bounceIn bounceInDown bounceInLeft bounceInRight bounceInUp bounceOut bounceOutDown bounceOutLeft bounceOutRight bounceOutUp fadeIn fadeInDown fadeInDownBig fadeInLeft fadeInLeftBig fadeInRight fadeInRightBig fadeInUp fadeInUpBig fadeOut fadeOutDown fadeOutDownBig fadeOutLeft fadeOutLeftBig fadeOutRight fadeOutRightBig fadeOutUp fadeOutUpBig flipInX flipInY flipOutX flipOutY lightSpeedIn lightSpeedOut rotateIn rotateInDownLeft rotateInDownRight rotateInUpLeft rotateInUpRight rotateOut rotateOutDownLeft rotateOutDownRight rotateOutUpLeft rotateOutUpRight hinge rollIn rollOut zoomIn zoomInDown zoomInLeft zoomInRight zoomInUp zoomOut zoomOutDown zoomOutLeft zoomOutRight zoomOutUp slideInDown slideInLeft slideInRight slideInUp slideOutDown slideOutLeft slideOutRight slideOutUp';
	$animations_css = explode( ' ', $animations_css );
	$animations = array();
	foreach ( $animations_css as $v ) {
		$v =  trim( $v );
		if ( $v ){
			$animations[ $v ]= $v;
		}
	}
	$wp_customize->add_control(
		'coletivo_hero_option_animation',
		array(
			'label'    => __( 'Text animation', 'coletivo' ),
			'section'  => 'coletivo_hero_options',
			'type'     => 'select',
			'choices' => $animations,
		)
	);
	$wp_customize->add_setting(
		'coletivo_hero_option_speed',
		array(
			'default'              => '5000',
			'sanitize_callback'    => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'coletivo_hero_option_speed',
		array(
			'label'    => __( 'Speed', 'coletivo' ),
			'description' => esc_html__( 'The delay between the changing of each phrase in milliseconds.', 'coletivo' ),
			'section'  => 'coletivo_hero_options',
		)
	);
