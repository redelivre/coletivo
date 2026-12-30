function preload_images( images, complete_callback ) {
    var id = '_img_loading_'+( new Date().getTime() );
    jQuery( 'body').append( '<div id="'+id+'"></div>' );
    jQuery.each( images, function( index, src ){
        var img = jQuery( '<img>' );
        img.attr( 'alt', ''  );
        img.attr( 'class', 'image__preload'  );
        img.css( 'display', 'none' );
        img.attr( 'src', src );
        jQuery( '#'+id ).append( img );
    } );

    jQuery( '#'+id ).imagesLoaded( function() {
        if ( complete_callback ) {
            complete_callback();
        }
        setTimeout( function(){
            jQuery( '#'+id ).remove();
        }, 5000 );
    });

}

function _to_number( string ) {
    if ( typeof string === 'number' ) {
        return string;
    }
    var n  = string.match(/\d+$/);
    if ( n ) {
        return parseFloat( n[0] );
    } else {
        return 0;
    }
}

function _to_bool( v ) {
    if (  typeof v === 'boolean' ){
        return v;
    }

    if (  typeof v === 'number' ){
        return v === 0  ? false : true;
    }

    if ( typeof v === 'string' ) {
        if ( v === 'true' || v === '1' ) {
            return true;
        } else {
            return false;
        }
    }

    return false;
}

var isMobile = {
    Android: function() {
        return navigator.userAgent.match(/Android/i);
    },
    BlackBerry: function() {
        return navigator.userAgent.match(/BlackBerry/i);
    },
    iOS: function() {
        return navigator.userAgent.match(/iPhone|iPad|iPod/i);
    },
    Opera: function() {
        return navigator.userAgent.match(/Opera Mini/i);
    },
    Windows: function() {
        return navigator.userAgent.match(/IEMobile/i);
    },
    any: function() {
        return (isMobile.Android() || isMobile.BlackBerry() || isMobile.iOS() || isMobile.Opera() || isMobile.Windows());
    }
};

/**
 * skip-link-focus-fix.js
 *
 * Helps with accessibility for keyboard only users.
 *
 * Learn more: https://github.com/Automattic/coletivo/pull/136
 */
( function() {
    var is_webkit = navigator.userAgent.toLowerCase().indexOf( 'webkit' ) > -1,
        is_opera  = navigator.userAgent.toLowerCase().indexOf( 'opera' )  > -1,
        is_ie     = navigator.userAgent.toLowerCase().indexOf( 'msie' )   > -1;

    if ( ( is_webkit || is_opera || is_ie ) && document.getElementById && window.addEventListener ) {
        window.addEventListener( 'hashchange', function() {
            var id = location.hash.substring( 1 ),
                element;

            if ( ! ( /^[A-z0-9_-]+$/.test( id ) ) ) {
                return;
            }

            element = document.getElementById( id );

            if ( element ) {
                if ( ! ( /^(?:a|select|input|button|textarea)$/i.test( element.tagName ) ) ) {
                    element.tabIndex = -1;
                }

                element.focus();
            }
        }, false );
    }
})();


/**
 * Sticky header when scroll.
 */
jQuery( document ).ready( function( $ ) {

    if ( coletivo_js_settings.coletivo_disable_sticky_header != '1' ) {
        var is_top_header = $( '#page > .site-header').length ?  true : false;
        $('.site-header').eq(0).wrap( '<div class="site-header-wrapper">' );
        var is_transparent = $( 'body').hasClass( 'header-transparent' );
        $wrap =  $( '.site-header-wrapper');
        $wrap.addClass( 'no-scroll' );

        if (! is_top_header ) {
            $( 'body').removeClass( 'header-transparent' );
        }
        var header_fixed = $('.site-header').eq(0);

        var header_h = header_fixed.height() || 0;

        var topbar = $( '#wpadminbar' ).height() || 0;
        if (  topbar > 0 ) {
            var  topbar_pos = $( '#wpadminbar').css( 'position' );
            if ( 'fixed' !== topbar_pos ) {
                topbar = 0;
            }
        }

        if ( ! is_transparent){
            $wrap.height( header_h );
        }

        $( window).resize( function(){
            topbar = $( '#wpadminbar' ).height() || 0;
            if (  topbar > 0 ) {
                var  topbar_pos = $( '#wpadminbar').css( 'position' );
                if ( 'fixed' !== topbar_pos ) {
                    topbar = 0;
                }
            }
            header_h = header_fixed.height() || 0;
            if ( ! is_transparent){
                $wrap.height( header_h );
            }
        } );

        $( document ).scroll( function(){
            var header_parent = header_fixed.parent();
            var p_to_top = header_parent.offset().top;
            var st = $( document ).scrollTop();
            if( st > p_to_top && st > 0 ) {
                $wrap.addClass( 'is-fixed').removeClass( 'no-scroll' );
                header_fixed.addClass('header-fixed');
                header_fixed.css( 'top', topbar+'px' );
            } else {
                header_fixed.removeClass('header-fixed');
                header_fixed.css( 'top', 'auto' );
                $wrap.removeClass( 'is-fixed' ).addClass( 'no-scroll' );
            }
        });

    }

});


/*
* Nav Menu & element actions
*
* Smooth scroll for navigation and other elements
*/
( function( $ ) {
    var reducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
    var mobile_max_width =  1140; // Media max width for mobile
    var main_navigation = jQuery('.main-navigation .coletivo-menu');
    var stite_header =  $( '.site-header' );

    // Initialise Menu Toggle
    jQuery('#nav-toggle').on('click', function(event){
        event.preventDefault();
        jQuery('#nav-toggle').toggleClass('nav-is-visible');
        main_navigation.toggleClass("coletivo-menu-mobile");
        jQuery( this ).attr( 'aria-expanded', main_navigation.hasClass( 'coletivo-menu-mobile' ) ? 'true' : 'false' );
        jQuery('.header-widget').toggleClass("header-widget-mobile");
        if ( main_navigation.hasClass( 'coletivo-menu-mobile' ) && $( window).width() <= mobile_max_width ) {
            var h = $( window).height( ) - stite_header.height();
            main_navigation.css( {
                height: h,
                overflow: 'auto',
            });
        } else {
            main_navigation.removeAttr( 'style' );
        }
    });

    $( window).resize( function(){
        if ( main_navigation.hasClass( 'coletivo-menu-mobile' ) && $( window).width() <= mobile_max_width ) {
            var h = $( window).height( ) - stite_header.height();
            main_navigation.css( {
                height: h,
                overflow: 'auto',
            });
        } else {
            main_navigation.removeAttr( 'style' );
        }
    } );

    jQuery('.coletivo-menu li.menu-item-has-children, .coletivo-menu li.page_item_has_children').each( function() {
        var arrow = jQuery( '<div class="nav-toggle-subarrow" role="button" tabindex="0" aria-expanded="false"><i class="fa fa-angle-down" aria-hidden="true"></i></div>' );
        arrow.attr( 'aria-label', jQuery( this ).children( 'a' ).text() );
        jQuery( this ).prepend( arrow );
    });

    jQuery( '.nav-toggle-subarrow' ).on( 'click', function () {
        var item = jQuery( this ).parent().toggleClass( 'nav-toggle-dropdown' );
        jQuery( this ).attr( 'aria-expanded', item.hasClass( 'nav-toggle-dropdown' ) ? 'true' : 'false' );
    } );

    // Let the keyboard use the menu toggles as buttons.
    jQuery( '#nav-toggle, .nav-toggle-subarrow' ).on( 'keydown', function ( event ) {
        if ( ' ' === event.key || ( 'Enter' === event.key && ! this.href ) ) {
            event.preventDefault();
            jQuery( this ).trigger( 'click' );
        }
    } );

    // Open the submenu to the left when it does not fit in the window.
    jQuery( '.coletivo-menu li' ).on( 'mouseenter focusin', function () {
        var submenu = jQuery( this ).children( 'ul' ).removeClass( 'submenu-left' );
        if ( submenu.length && ! main_navigation.hasClass( 'coletivo-menu-mobile' ) &&
            submenu[0].getBoundingClientRect().right > document.documentElement.clientWidth ) {
            submenu.addClass( 'submenu-left' );
        }
    } );

    // Height covered by the admin bar and the sticky header, when present.
    // jQuery 3 returns undefined for missing elements, so always fall back to 0.
    function headerOffset() {
        var offset = $( '#wpadminbar' ).height() || 0;
        if ( coletivo_js_settings.coletivo_disable_sticky_header != '1' ) {
            offset += $( '.site-header' ).height() || 0;
        }
        return offset;
    }

    var h = headerOffset();
    window.current_nav_item = false;

    // Get the element a link points to, only when it lives in the current page.
    function samePageTarget( link ) {
        var id, element;
        if ( ! link.hash || link.hash.length < 2 || link.host !== window.location.host ) {
            return null;
        }
        if ( link.pathname.replace( /\/+$/, '' ) !== window.location.pathname.replace( /\/+$/, '' ) ) {
            return null;
        }
        try {
            id = decodeURIComponent( link.hash.substring( 1 ) );
        } catch ( e ) {
            return null;
        }
        element = document.getElementById( id );
        if ( ! element && 'home' === id ) {
            element = document.getElementById( 'page' );
        }
        return element ? $( element ) : null;
    }

    // Navigation click to section.
    jQuery('#site-navigation li a[href*="#"]').on('click', function(event){
        var target = samePageTarget( this );
        if ( ! target ) {
            return;
        }
        event.preventDefault();
        // if in mobile mod
        if (  jQuery( '.coletivo-menu' ).hasClass( 'coletivo-menu-mobile' ) ) {
            jQuery( '#nav-toggle' ).trigger( 'click' );
        }
        smoothScroll( target );
    });

    function setNavActive( currentNode ){
        if ( currentNode ) {
            currentNode = currentNode.replace('#', '');
            if (currentNode)
                jQuery('#site-navigation li').removeClass('coletivo-current-item');
            if (currentNode) {
                jQuery('#site-navigation li').find('a[href$="#' + currentNode + '"]').parent().addClass('coletivo-current-item');
            }
        }
    }

    function inViewPort( $element, offset_top ){
        if ( ! offset_top ) {
            offset_top = 0
        }
        var view_port_top = jQuery( window ).scrollTop();
        if ( $('#wpadminbar' ).length > 0 ) {
            view_port_top -= $('#wpadminbar' ).outerHeight() - 1;
            offset_top += $('#wpadminbar' ).outerHeight() - 1;
        }
        var view_port_h = $( 'body' ).outerHeight();

        var el_top = $element.offset().top;
        var eh_h = $element.height();
        var el_bot = el_top + eh_h;
        var view_port_bot = view_port_top + view_port_h;

        var all_height = $( 'body' )[0].scrollHeight;
        var max_top = all_height - view_port_h;


        var in_view_port = false;
        // If scroll maximum
        if ( view_port_top >= max_top ) {

            if ( ( el_top < view_port_top &&  el_top > view_port_bot ) || ( el_top > view_port_top && el_bot < view_port_top  ) ) {
                in_view_port = true;
            }

        } else {
            if ( el_top <= view_port_top + offset_top ) {
                //if ( eh_bot > view_port_top &&  eh_bot < view_port_bot ) {
                if ( el_bot > view_port_top  ) {
                    in_view_port = true;
                }
            }
        }
        return in_view_port;
    }

    // Add active class to menu when scroll to active section.
    var _scroll_top = jQuery(window).scrollTop();
    jQuery( window ).scroll(function() {
        var currentNode = null;

        if ( ! window.current_nav_item ) {
            var current_top = jQuery( window ).scrollTop();

            h = headerOffset();

            if( _scroll_top < current_top )
            {
                jQuery('section').each( function ( index ) {
                    var section = jQuery( this );
                    var currentId = section.attr('id') || '';

                    var in_vp = inViewPort( section , h + 10) ;
                    if ( in_vp ) {
                        currentNode = currentId;
                    }
                });

            } else {
                var ns = jQuery('section').length;
                for ( var i = ns - 1; i >= 0; i-- ) {
                    var section = jQuery('section').eq( i );
                    var currentId = section.attr('id') || '';
                    var in_vp = inViewPort( section , h + 10) ;
                    if ( in_vp ) {
                        currentNode = currentId;
                    }

                }
            }
            _scroll_top = current_top;

        } else {
            currentNode = window.current_nav_item.replace('#', '');
        }

        setNavActive( currentNode );
    });

    // Move to the right section on page load.
    jQuery( window ).on( 'load', function(){
        var target = samePageTarget( window.location );
        if ( target ) {
            smoothScroll( target );
        }
    });

    // Other scroll to elements
    jQuery('.hero-slideshow-wrapper a[href*="#"]:not([href="#"]), .parallax-content a[href*="#"]:not([href="#"]), .back-top-top').on('click', function(event){
        var target = samePageTarget( this );
        if ( ! target ) {
            return;
        }
        event.preventDefault();
        smoothScroll( target );
    });

    // Smooth scroll animation
    function smoothScroll( element ) {
        if ( element.length <= 0 ) {
            return false;
        }
        h = headerOffset();
        // The keyboard and the screen readers continue from the section.
        if ( ! element.is( 'a[href], button, input, select, textarea, [tabindex]' ) ) {
            element.attr( 'tabindex', '-1' );
        }
        element[0].focus( { preventScroll: true } );
        jQuery("html, body").animate({
            scrollTop: ( jQuery( element ).offset().top - h) + "px"
        }, {
            duration: reducedMotion ? 0 : 800,
            easing: "swing",
            complete: function(){
                window.current_nav_item = false;
            }
        });
    }

    if ( coletivo_js_settings.is_home ) {
        // custom-logo-link
        jQuery( '.site-branding .site-brand-inner').on( 'click', function( e ){
            e.preventDefault();
            jQuery("html, body").animate({
                scrollTop: "0px"
            }, {
                duration: reducedMotion ? 0 : 300,
                easing: "swing"
            });
        } );
    }

})( jQuery );



jQuery(document).ready(function ( $ ) {

    if ( isMobile.any() ) {
        jQuery( 'body' ).addClass( 'body-mobile' ).removeClass( 'body-desktop' );
    } else {
        jQuery( 'body' ).addClass( 'body-desktop') .removeClass( 'body-mobile' );
    }

    /**
     * Reveal Animations When Scrolling
     */
    if ( coletivo_js_settings.coletivo_disable_animation != '1' ) {
        var wow = new WOW(
            {
                offset:       50,
                mobile:       false,
                live:         false
            }
        );
        wow.init();
    }

    /**
     * Center vertical align for navigation.
     */
    if ( coletivo_js_settings.coletivo_vertical_align_menu == '1' ) {
        var header_height = jQuery('.site-header').height();
        jQuery('.site-header .coletivo-menu').css( 'line-height', header_height + "px" );
    }



    /**
     * Section: Hero Full Screen Slideshow
     */
    function hero_full_screen(){
        if ( $( '.hero-slideshow-fullscreen').length > 0 ) {
            var is_transparent = jQuery('body').hasClass('header-transparent');
            var headerH;
            var is_top_header = jQuery('#page > .site-header').length ? true : false;
            if (is_top_header && !is_transparent) {
                headerH = jQuery('.site-header').height();
            } else {
                headerH = 0;
            }
            jQuery('.hero-slideshow-fullscreen').css('height', (jQuery(window).height() - headerH + 1) + 'px');
        }
    }
    jQuery(window).on('resize', function (){
        hero_full_screen();
    });
    hero_full_screen();

    /**
     * Hero sliders
     */
    if( $( '#parallax-hero').length <= 0 ) {
        jQuery('.hero-slideshow-wrapper').each(function () {
            var hero = $(this);
            if (hero.hasClass('video-hero')) {
                return;
            }
            var images = hero.data('images') || false;
            if (typeof images == 'string') {
                images = JSON.parse(images);
            }

            if (images) {
                preload_images(images, function () {
                    hero.backstretch(images, {
                        fade: _to_number(coletivo_js_settings.hero_fade),
                        duration: _to_number(coletivo_js_settings.hero_duration)
                    });
                    hero.addClass('loaded');
                    hero.removeClass('loading');
                    setTimeout(function () {
                        hero.find('.slider-spinner').remove();
                    }, 600);
                });
            } else {
                hero.addClass('loaded');
                hero.removeClass('loading');
                hero.find('.slider-spinner').remove();
            }

        });
    }


    // Parallax Section

    $.stellar({
        scrollProperty: 'scroll',
        positionProperty: 'position',
        responsive: true,
        horizontalScrolling: false,
        verticalScrolling: true,
        parallaxBackgrounds: false,
        parallaxElements: true,
    });


    // Parallax hero
    $('.parallax-hero').each(function () {
        var hero = $(this);
        hero.addClass('loading');
        $('.parallax-bg', hero).imagesLoaded({background: true}, function () {
            hero.find('.hero-slideshow-wrapper').addClass('loaded');
            hero.removeClass('loading');

            hero.stellar({
                scrollProperty: 'scroll',
                positionProperty: 'position',
                horizontalScrolling: false,
            });

            setTimeout(function () {
                hero.find('.hero-slideshow-wrapper').find('.slider-spinner').remove();
            }, 600);
        }).fail(function (instance) {
            hero.removeClass('loading');
            hero.find('.hero-slideshow-wrapper').addClass('loaded');
            hero.find('.hero-slideshow-wrapper').find('.slider-spinner').remove();
        });
    });

    /**
     * Gallery
     */
    function coletivo_gallery_init( $context ){
        // justified
        if ( $.fn.justifiedGallery ) {
            $( '.gallery-justified', $context).imagesLoaded( function(){
                $( '.gallery-justified', $context).each( function(){
                    var margin = $( this).attr( 'data-spacing' ) || 20;
                    var row_height = $( this).attr( 'data-row-height' ) || 120;
                    margin = _to_number( margin );
                    row_height = _to_number( row_height );
                    $( this ).justifiedGallery({
                        rowHeight: row_height,
                        margins: margin,
                        selector: 'a, div:not(.spinner), .inner'
                    });
                } );
            } );
        }

        // Slider
        if ( $.fn.owlCarousel ) {
            // Slider
            $( '.gallery-slider', $context ).owlCarousel({
                items: 1,
                itemsCustom: false,
                itemsDesktop: 1,
                itemsDesktopSmall: 1,
                itemsTablet: 1,
                itemsTabletSmall: false,
                itemsMobile: 1,
                singleItem: true,
                itemsScaleUp: false,

                slideSpeed : 200,
                paginationSpeed : 800,
                rewindSpeed : 1000,
                autoPlay : 4000,
                stopOnHover : true,

                navigation : true,
                navigationText : ["<i class='lg-icon'></i>", "<i class='lg-icon'></i>"],

                pagination : false,
                paginationNumbers : false,
                autoHeight : true,
            });

            $('.gallery-carousel', $context).each( function(){
                var n = $( this ).attr( 'data-col' ) || 5;
                n = _to_number( n );
                if( n <= 0 ) {
                    n = 5;
                }

                $( this ).owlCarousel({
                    items: n,
                    itemsCustom : false,
                    itemsDesktop : [1199, ( n > 4) ? 4 : n ],
                    itemsDesktopSmall : [979, ( n > 3) ? 3 : n ],
                    itemsTablet : [768, ( n > 2) ? 2 : n ],
                    itemsTabletSmall : false,
                    itemsMobile : [479, ( n > 2) ? 2 : n ],
                    singleItem : false,
                    itemsScaleUp : false,

                    slideSpeed : 200,
                    paginationSpeed : 800,
                    rewindSpeed : 1000,
                    autoPlay : 4000,
                    stopOnHover : true,

                    navigation : true,
                    navigationText : ["<i class='lg-icon'></i>", "<i class='lg-icon'></i>"],

                    pagination : false,
                    paginationNumbers : false,
                });

            } );

        }


        function isotope_init (){
            if ( $.fn.isotope ) {
                $(".gallery-masonry", $context ).each(function () {
                    var m = $(this);
                    var gutter = m.attr('data-gutter') || 10;
                    var columns = m.attr('data-col') || 5;

                    gutter = _to_number(gutter);
                    columns = _to_number(columns);

                    var w = $(window).width();
                    if ( w <= 940 ) {
                        columns = columns > 2 ? columns - 1 : columns;
                    }

                    if ( w <= 720 ) {
                        columns = columns > 3 ? 3 : columns;
                    }

                    if ( w <= 576 ) {
                        columns = columns > 2 ? 2 : columns;
                    }

                    //gutter = gutter / 2;
                   // m.parent().css({'margin-left': -gutter, 'margin-right': -gutter});
                    m.find('.g-item').css({'width': ( 100 / columns  ) + '%', 'float': 'left', 'padding': 0});
                   // m.find('.g-item .inner').css({'padding': gutter / 2});
                    m.isotope({
                        // options
                        itemSelector: '.g-item',
                        percentPosition: true,
                        masonry: {
                            columnWidth: '.inner'
                        }
                    });

                });
            }
        }
        $( ".gallery-masonry", $context ).imagesLoaded( function() {
            isotope_init();
        });


        $( window ).resize( function(){
            isotope_init();
        } );

        if ( $.fn.lightGallery ) {

            $('.enable-lightbox', $context).lightGallery({
                mode: 'lg-fade',
                selector: 'a',
                getCaptionFromTitleOrAlt: false
                //cssEasing : 'cubic-bezier(0.25, 0, 0.25, 1)'
            });

        }
    }

    /**
     * Start the scripts of the sections inside an element.
     */
    function coletivo_sections_init( $context ) {
        // Text rotator
        $( '.js-rotating', $context ).Morphext({
            // The [in] animation type. Refer to Animate.css for a list of available animations.
            animation: coletivo_js_settings.hero_animation,
            // An array of phrases to rotate are created based on this separator.
            separator: "|",
            // The delay between the changing of each phrase in milliseconds.
            speed: parseInt( coletivo_js_settings.hero_speed )
        });

        // Responsive videos
        $context.fitVids();

        // Video lightbox
        if ( $.fn.lightGallery ) {
            // Captions only come from data-sub-html, escaped on the server: title and
            // alt are plain text and would be parsed as HTML. See CVE-2025-5092.
            $( '.videolightbox-popup', $context ).lightGallery({
                getCaptionFromTitleOrAlt: false
            });
        }

        // Counter Up
        $( '.counter', $context ).counterUp({
            delay: 10,
            time: 1000
        });

        // Parallax
        $( '.section-parallax', $context ).each( function() {
            var section = $( this );
            $( '.parallax-bg', section ).imagesLoaded( { background: true }, function() {
                section.stellar({
                    scrollProperty: 'scroll',
                    positionProperty: 'position',
                    horizontalScrolling: false
                });
            } );
        } );

        coletivo_gallery_init( $( '.gallery-content', $context ) );
    }

    coletivo_sections_init( $( '.site-content' ) );

    if ( 'undefined' !== typeof wp && wp.customize && wp.customize.selectiveRefresh ) {
        wp.customize.selectiveRefresh.bind( 'partial-content-rendered', function( placement ) {
            if ( 0 === placement.partial.id.indexOf( 'section-' ) ) {
                coletivo_sections_init( placement.container );
                // Trigger resize to make other sections work.
                $( window ).resize();
            }
        } );
    }

});
