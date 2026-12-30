# Tema Coletivo

Fork do OnePress: https://wordpress.org/themes/onepress/

Coletivo is an outstanding creative and flexible WordPress theme well suited
for business, portfolio, digital agency, product showcase, freelancers and
everyone else who appreciate good design. Is a fork of the OnePress theme,
by Fame Themes.

* Contributors: redelivre, brasadesign, famethemes, congthien, kientrong, diegorojas, matheusgimenez, 2aces, viniciusdsales
* Tags: one-column, two-columns, left-sidebar, right-sidebar, fluid-layout, responsive-layout, custom-menu, featured-images, full-width-template, sticky-post, theme-options, threaded-comments, translation-ready, full-site-editing, block-patterns, block-styles, wide-blocks, blue, light
* Tested up to: WordPress 7.2
* Minimum PHP: 8.3
* Tested with PHP: 8.3, 8.4, 8.5 and 8.6
* Stable tag: 3.1
* License: GPLv2 or later
* License URI: http://www.gnu.org/licenses/gpl-2.0.html

Coletivo is distributed under the terms of the GNU GPL

[![Join the chat at https://telegram.me/IdentidadeDigital](https://patrolavia.github.io/telegram-badge/chat.png)](https://t.me/RedeLivreOrg)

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

### How to change the look of the site?

In Customizer > Theme Options > Global choose the style (Classic or Modern), a color palette and the look of the cards. The layout and the button of the header are in Theme Options > Header, and the look of the Hero in Section: Hero > Hero Content Layout.

### How to use the dark mode?

With the Modern style, choose in Customizer > Theme Options > Global how the site opens: light, dark or automatic. You can also let the visitors change it with a button in the header. If your logo has dark letters, add another one for the dark mode in Site Identity.

### Is the theme accessible?

The theme follows the requirements of ABNT NBR 17225, the Brazilian standard for web accessibility, and WCAG 2.2 AA in what depends on it: keyboard, focus, headings, regions, names of links and buttons, animations and screens from 320 pixels. Turn on "Accessible colors and links" in Customizer > Theme Options > Global to also have the colors, the links and the length of the lines. It is already on in new sites.

The content is up to who writes it: alternative text for the photos, captions and Libras for the videos, clear links, headings in order and the colors chosen in the sections and blocks. Plugins need to be checked too.

### Is the theme ready for AI agents?

The structure used by screen readers also helps the agents: headings, regions and names of links and buttons. The theme also prints structured data (schema.org) when there is no SEO plugin doing it. In Customizer > Theme Options > Search and AI agents you can say if the site belongs to an organization or a person and create the llms.txt file, that needs friendly permalinks. Pages with a password or hidden from search engines are not listed, and the e-mail is never included.

### How to list texts published in another site?

Create a post with the title and a summary in the excerpt, and fill in the address in the box "Published in another site". In the lists, the title opens the original text and the name of the site is shown beside the date. These posts are not listed in the sitemaps of WordPress, Yoast SEO and Rank Math.

### How to show my e-mail without receiving spam?

Turn on "Hide the e-mails from robots" in Customizer > Theme Options > Global. The links to e-mails become buttons, and the address is only written in the page after a click. Visitors need JavaScript to see it.

### How to use the Site Editor?

In Appearance > Coletivo Theme, in the Site Editor box, click "See how it looks" to try it (only you see it) and "Turn on" to use it. The header, the footer and the templates are then changed with blocks in Appearance > Editor, where there are also ready combinations of colors and fonts. The colors, the logo, the menu and the widgets of the site are the starting point, and the pages with the Frontpage template keep the sections of the Customizer. "Go back to the Customizer" undoes it at any time. It is off until you turn it on, and needs WordPress 6.6 or later.

The transparent header and the layout of the blog chosen in the Customizer are not used in this mode.

### How to change the sections of the Customizer to blocks?

In Appearance > Coletivo Theme, in the box "Convert the sections to blocks", choose the page. The theme creates a draft with everything you filled in and tells you, in the editor, what could not be copied. The original page is not changed: compare the two, publish the new one and choose it as the homepage in Settings > Reading.

### How to build a page with blocks?

Create a page, choose the Blocks template and open the Patterns tab of the inserter: the sections of the theme are in the Coletivo category. There are also complete pages: Home, About, Services, Projects, Event, Blog and Contact. To start from one of them, use the buttons in Appearance > Coletivo Theme. The options of the Customizer sections are not changed.

### Can I use Elementor, Beaver Builder or another page builder?

Yes. Choose the Blocks template in the page and open it in the builder: the header and the footer of the theme stay, and the content uses the full width. With Elementor, use the button in Appearance > Coletivo Theme to apply the colors and fonts of the theme. Sites that use the Customizer sections in the home page keep them until a content made in the builder is published in that page.

### How to try the theme without installing it?

Open the [demo in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/viniciusdsales/tema-coletivo/update-boostrap/blueprint.json). It runs in the browser and nothing is saved.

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
