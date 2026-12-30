# Tema Coletivo

Fork do OnePress: https://wordpress.org/themes/onepress/

Coletivo is an outstanding creative and flexible WordPress theme well suited
for business, portfolio, digital agency, product showcase, freelancers and
everyone else who appreciate good design. Is a fork of the OnePress theme,
by Fame Themes.

* Contributors: redelivre, brasadesign, famethemes, congthien, kientrong, diegorojas, matheusgimenez, 2aces
* Tags: one-column, two-columns, left-sidebar, right-sidebar, fluid-layout, responsive-layout, custom-menu, featured-images, full-width-template, sticky-post, theme-options, threaded-comments, translation-ready, blue, light
* Tested up to: WordPress 7.2
* Tested with PHP: 8.4
* Stable tag: 2.0
* License: GPLv2 or later
* License URI: http://www.gnu.org/licenses/gpl-2.0.html

Coletivo is distributed under the terms of the GNU GPL

[![Join the chat at https://telegram.me/IdentidadeDigital](https://patrolavia.github.io/telegram-badge/chat.png)](https://t.me/RedeLivreOrg)

## What's new

### 2.0 (December 2026)

Tested with WordPress 7.2, PHP 8.4 and jQuery 3.7.

* **Repeated sections:** in Customize > Sections, use the duplicate button and
  publish. The copy follows the original until its options are changed.
* **Sections by page:** in the editor of a page with the Frontpage template,
  check "Use its own sections" and open the page in the Customizer.
* **New sections since 1.9:** Content, Widgets, Store (WooCommerce), Partners and
  Counter. They are hidden until you show them, so updating does not change the
  site.
* **Section styles:** background color, background image and text color.
* **Languages:** English, Brazilian Portuguese and Spanish.

For developers:

* The fields of the Customizer are in `inc/customizer`, one file per section.
* The options of copies and pages have a suffix, explained in
  `inc/section-copies.php`. Read them with `get_theme_mod()` as usual inside the
  templates of the sections.
* `inc/customizer-*.php` files were moved. Child themes that load them directly
  must use the new paths.
* The Bootstrap CSS no longer has modal, dropdown, navbar, carousel, tabs and
  other components that need its JavaScript.

### 1.9 (December 2026)

| Library | Before | Now |
| --- | --- | --- |
| Bootstrap | 4.0.0-alpha.2 (1.7) | 5.3.9, CSS only |
| Font Awesome | 4.7.0 | 6.7.2 Free, with the v4 compatibility styles |
| Tether | bundled | removed |

* Bootstrap's JavaScript is no longer loaded: the theme does not use it. Child
  themes that need it must enqueue their own copy.
* Icons already saved in the Customizer keep working. New icons are saved with
  their style, e.g. `fa-brands fa-tiktok`.
* Menu links to sections (e.g. `#contact`) work from any page.

See [changelog.md](./changelog.md) for the full list, including security fixes.

# capturas
![Screenshot](./screenshot.png)

## Installation

1. In your admin panel, go to Appearance > Themes and click the Add New button.
2. Click Upload and Choose File, then select the theme's .zip file. Click Install Now.
3. Click Activate to use your new theme right away.

## Frequently Asked Questions 

### How to set up the blog page?
First create a page and give it a name ( Note this page will also be the URL of your blog, example "Blog", "News" ...  ), at the right site - Template section select Blog Page and then Save. Now you can access your blog at http://yourdomain.com/blog ( or http://yourdomain.com/news )

### How to set up the one page menu like the demo? 

There are a lot of sections available in these theme: Hero, Features, Your Slider, Featured Page, Content, Services, Counter, Portfolio, Store, Video Lightbox, Gallery, Team, Partners, Widgets, News, Contact.
For each section, you will need to create a text link menu with anchor point to the ID of the section, like:
	http://yourdomain.com/#features
	http://yourdomain.com/#yourslider
	http://yourdomain.com/#featuredpage
	http://yourdomain.com/#services
	http://yourdomain.com/#portfolio
	http://yourdomain.com/#videolightbox
	http://yourdomain.com/#gallery
	http://yourdomain.com/#team
	http://yourdomain.com/#news
	http://yourdomain.com/#contact
You can also change the section ID by going to Customizer -> Section: About ( for example. ) -> Section Settings -> Section ID.

## Credits
 - OnePress Contributors: famethemes, congthien, kientrong
OnePress Theme, Copyright 2015 FameThemes

 - Underscores
Based on Underscores http://underscores.me/, (C) 2012-2015 Automattic, Inc., [GPLv2 or later](https://www.gnu.org/licenses/gpl-2.0.html)

 - Normalize
normalize.css http://necolas.github.io/normalize.css/, (C) 2012-2015 Nicolas Gallagher and Jonathan Neal, [MIT](http://opensource.org/licenses/MIT)

 - Google Fonts

	Source: https://www.google.com/fonts/specimen/Raleway
	License: SIL Open Font License, 1.1 - scripts.sil.org/OFL

	Source: https://www.google.com/fonts/specimen/Open+Sans
	License: SIL Open Font License, 1.1 - scripts.sil.org/OFL

 - Unsplash images
    License: https://unsplash.com/license (http://creativecommons.org/publicdomain/zero/1.0 - CC0)

 - FitVids
    Source: https://github.com/davatron5000/FitVids.js/blob/master/jquery.fitvids.js
    License: Released under the WTFPL license - http://sam.zoy.org/wtfpl/

 - Morphext
    Source: http://morphext.fyianlai.com/
    License: The MIT License (MIT) - https://github.com/MrSaints/Morphext/blob/master/LICENSE

 - WOWjs
    Source: http://mynameismatthieu.com/WOW/
    License: https://github.com/matthieua/WOW/blob/master/LICENSE-MIT

 - Bootstrap 5.3.9
    Source: https://github.com/twbs/bootstrap
    License: https://github.com/twbs/bootstrap/blob/main/LICENSE MIT LICENSE

 - jQuery Parallax
    Source: http://www.ianlunn.co.uk/plugins/jquery-parallax/
    License: Dual licensed under the MIT and GPL licenses: https://github.com/IanLunn/jQuery-Parallax#jquery-parallax

 - Font Awesome Free 6.7.2
    Source: https://fontawesome.com
    License: https://fontawesome.com/license/free (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT)
