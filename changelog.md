=========
CHANGELOG
=========

## 3.1
* Posts published in another site: fill in the address in the post editor, and the links of the post go straight to the original text. The name of the site is shown beside the date, and the post stays out of the sitemap
* Hide the e-mails from robots, in Customizer > Theme Options > Global: the links to e-mails become buttons that show the address after a click. It is off until it is turned on
* Contact: the fields of Facebook, Instagram and Twitter are now a list with any social network, such as TikTok, Threads, Bluesky, Mastodon and LinkedIn. What was already filled in is kept
* Social networks: the name Signal shows the icon of the app
* Logo width, in Customizer > Site Identity
* New style for the blocks of categories, tags and terms: Pills
* New patterns: Blog with categories, and the Blog page, also in Appearance > Coletivo Theme
* The cards of the lists of posts in blocks have the same height
* In the Modern style, the lists of posts do not show the gray image when no post of the page has a featured image
* Security: the button that hides an e-mail writes the attributes of the link one by one, so a crafted link can not add code to it
* Minimum PHP 8.3. Tested with PHP 8.3, 8.4, 8.5 and 8.6

## 3.0
* Site Editor: the header, the footer and the templates can be changed with blocks. It is off until it is turned on in Appearance > Coletivo Theme, can be tried before without changing the site, and can be turned off at any time. The sites that do not turn it on do not change
* The Site Editor starts with the colors, the fonts, the logo, the menu, the button of the header and the widgets already chosen, and has ready combinations of colors and fonts
* Converter: creates a draft in blocks with the sections filled in the Customizer, without changing the original page, and tells what could not be copied
* All the sections of the home page are now patterns: partners, social networks, video, store and Hero with slides were missing
* New styles for the groups (light, dark and primary section) and for the galleries (slides), and a block with the icons of the theme
* Slides and rotating words in blocks have a button to pause and stop for the visitors who prefer less motion
* The dark mode, the light animations, the accessibility, the structured data and the llms.txt file work in the block templates, and so do the headers and footers made in Elementor Pro and Beaver Themer
* The summary of the pages made with blocks, in the structured data and in llms.txt, now includes the text of the Hero
* The light animations also work in the grids of blocks
* The demo in WordPress Playground opens in the Site Editor mode

## 2.7
* Structured data (schema.org) of the site, the pages and the posts, with the logo, the social networks, the phone and the address shown in the site. It is not printed when a SEO plugin already does it, and can be disabled
* Optional llms.txt file, a summary of the public pages, posts and products for AI assistants, with an introduction written by the owner of the site. With WooCommerce, it is added to the file of the store
* New section in Customizer > Theme Options > Search and AI agents

## 2.6
* Accessibility based on ABNT NBR 17225, the Brazilian standard for the web, and WCAG 2.2 AA, in the Classic, Modern and dark styles
* New option in Customizer > Theme Options > Global: accessible colors and links. It darkens the colors that are hard to read, underlines the links in the texts and limits the length of the lines. It is on in new sites and off in the sites that already use the theme
* Visible focus for the keyboard on any color, Esc closes the menus, and the links of the menu move the focus to the section
* Button to pause the Hero slideshow, the rotating text and the gallery sliders. Visitors who prefer less motion see them stopped
* Headings, main region, sidebar, menus, icons, photos and videos have the right structure and name for screen readers
* Links that open in a new tab say it to screen readers
* Fix the fields of the checkout in the dark mode

## 2.5
* Dark mode for the Modern style: the owner of the site chooses if it opens light, dark or in automatic, following the device of the visitor. It works with page cache
* Optional button in the header to change between light and dark, that remembers the choice of the visitor
* Logo for the dark mode, in Customizer > Site Identity
* The sections and blocks with their own background, and the pages made in page builders, keep their colors in the dark mode
* Light animations when scrolling, without jQuery: appear, rise or grow. They also work in the Modern style and in the pages made of blocks, and respect the visitors who prefer less motion

## 2.4
* Color palettes: eight ready combinations in Customizer > Theme Options > Global, for the Classic and Modern styles
* Hero: text on the left, in the center or in a box, photo on the side and solid color without photo, in Customizer > Section: Hero > Hero Content Layout
* Cards: with border, shadow, background color or without background, in Features, Services, Team and the posts shown as cards
* Header: menu beside the logo or logo in the center with the menu below, and an optional button at the end of the menu
* Nothing changes in the sites that do not choose a variation

## 2.3
* Page builders: Elementor, Beaver Builder and SiteOrigin work in the Blocks template with rows in full width, in the Classic and Modern styles
* Elementor: one click in Appearance > Coletivo Theme applies the colors and fonts of the theme and starts the new pages in full width
* Elementor Pro and Beaver Themer: support for a header and a footer made in the builder
* Beaver Builder: the colors of the theme are in the color picker
* SiteOrigin: the titles follow the font color of the row
* Pages with the Frontpage template can be opened in the builders. When a content made in the builder is published, the page changes to the Blocks template
* Classic editor: quotes look the same as in the site, in the Modern style

## 2.2
* Block patterns: 19 sections ready to use in the block editor (Heroes, Features, About, Services, Steps, Prices, Projects, Gallery, Numbers, Team, Testimonials, Schedule, Latest posts, Questions, Notice, Call to action and Contact), in the Classic and Modern styles
* Pages ready to use: Home, About, Services, Projects, Event and Contact. Create them with one click in Appearance > Coletivo Theme, or choose one when a new page is created
* Block styles: Card for groups; Check marks and Without markers for lists
* Blueprint to try the theme in the browser with WordPress Playground
* New page template: Blocks, without title and sidebar, for pages made only of blocks
* Block editor: secondary color in the palette of both styles; in the Modern style, the light color follows the primary color

## 2.1
* New style: Modern, with new typography, spacing, buttons, cards, forms, header and footer. Choose it in Customizer > Theme Options > Global
* Sites that already use the theme keep the Classic style, without changes; new sites start with the Modern one
* Modern style: secondary color and fonts in the Customizer. The fonts are served by the theme, without Google Fonts
* Modern style: the primary color is darkened in the links when it is too light to be read
* Modern style: block editor with the same look as the site, secondary color in the palette, font sizes, spacing, borders and line height
* Modern style: respect the reduced motion preference of the visitor
* New filter for developers: `coletivo_js_settings`

## 2.0
* Sections can be repeated: duplicate and remove them in the list of the Customizer. The copy follows the original until its options are changed ([#20](https://github.com/redelivre/coletivo/issues/20))
* Pages with the Frontpage template can have their own sections, order and options: check "Use its own sections" in the page editor ([#23](https://github.com/redelivre/coletivo/issues/23), [#37](https://github.com/redelivre/coletivo/issues/37))
* New section: Partners, with logos and links ([#25](https://github.com/redelivre/coletivo/issues/25))
* New section: Counter, with animated numbers
* Portfolio: show any type of content, as a list, cards or a grid of images, without Jetpack ([#25](https://github.com/redelivre/coletivo/issues/25))
* News: choose the category, the order and the layout
* Recommended plugins in Appearance > Coletivo Theme ([#25](https://github.com/redelivre/coletivo/issues/25))
* Footer: four widget areas
* Global: sidebar on the left or removed, and option to disable the Google Fonts
* Hero: open the buttons in a new tab
* Contact: more than one phone and e-mail; show the section when only the address or WhatsApp is filled
* Block editor: wide and full width blocks, theme colors and styles
* WooCommerce: zoom, lightbox and slider in the product gallery
* Bootstrap: remove from the CSS the components that need its JavaScript, never loaded (modal, dropdown, navbar, carousel, tabs and others); 28% smaller ([#36](https://github.com/redelivre/coletivo/issues/36))
* Customizer: the fields of each section are now in their own file, in `inc/customizer`. Child themes that load the `inc/customizer-*.php` files must use the new paths
* Spanish translation; Brazilian Portuguese completed; new `languages/coletivo.pot`
* New sections are hidden by default, so updating does not change the site
* Tested with WordPress 7.2, PHP 8.4, jQuery 3.7 and WooCommerce

## 1.9.9
* Customizer: all options of the sections update the preview without reloading the page ([#2](https://github.com/redelivre/coletivo/issues/2))

## 1.9.8
* New section: Store, with products or product categories of WooCommerce ([#34](https://github.com/redelivre/coletivo/issues/34), based on [#42](https://github.com/redelivre/coletivo/pull/42))

## 1.9.7
* Customizer: new list of sections, with buttons to show, hide and edit each one and support for the keyboard ([#35](https://github.com/redelivre/coletivo/issues/35))
* Customizer: fix the name of the sections, broken since jQuery 3

## 1.9.6
* Sections: background color, background image and text color ([#29](https://github.com/redelivre/coletivo/issues/29))

## 1.9.5
* New section: Widgets, from 1 to 4 columns ([#28](https://github.com/redelivre/coletivo/issues/28))

## 1.9.4
* New section: Content, with the content of a page, in the normal or in the full width ([#19](https://github.com/redelivre/coletivo/issues/19))
* Styles for the blocks of the block editor in the Content section ([#21](https://github.com/redelivre/coletivo/issues/21))
* Sections created after the order was saved are now shown

## 1.9.3
* Footer: option to show the logo and link of who developed the site ([#6](https://github.com/redelivre/coletivo/issues/6))

## 1.9.2
* Pages: option to hide the page title ([#7](https://github.com/redelivre/coletivo/issues/7))

## 1.9.1
* Gallery: show the galleries created in the block editor, including those inside groups, columns and synced patterns ([#41](https://github.com/redelivre/coletivo/issues/41))
* Gallery: show all galleries of the page, not only the first one

## 1.9
* Update Font Awesome from 4.7.0 to 6.7.2, keeping the icons already in use
* New icons in the Customizer icon picker
* Menu: section links work from any page
* Menu: submenus no longer cut off at the right side
* Menu: keyboard and screen reader support
* Tested with WordPress 7.2 and PHP 8.4

## 1.8
* Fix smooth scroll with jQuery 3 and links to other pages
* Fix Google Fonts blocked by the query string removal
* Security: fix stored XSS in the gallery lightbox (CVE-2025-5092)
* Security: escape section ids, links and colors; add nonce to the dashboard actions
* Update Bootstrap from 4.0.0-alpha.2 to 5.3.9, CSS only, and remove Tether and the unused Bootstrap files. Child themes that need the Bootstrap JavaScript must load their own copy

## 1.7
* Add Section: Sections for ordering
* New feature for rename each section

### 1.6.1
* Fix problems for Add portfolio Section

## 1.6
* Add Portfolio Section

### 1.5.3
* Fix files permission, security problem

### 1.5.2
* Fix repeater fields in Customizer for older version of WP/JQuery.

### 1.5.1
* Ops... :)

## 1.5
* Universalize Contact Form fot other plugins with shortcode as JetPack
* Add Social Profiles as a new Section
* Changed domain name for all functions and translations strings

### 1.4.1
* Fix Css for alternative Gallery layouts

## 1.4
* Add Gallery Section

### 1.3.1
* Fix Icons Bug

## 1.3.0
* Ready for 4.7 Customizer and CSS

### 1.2.1
* Fix Translations Bugs

## 1.2.0
* Ready for Translations

## 1.1.0
* Ready for Parent Theme

## 1.0.0
* Initial release
