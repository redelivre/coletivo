/**
 * Block with the button that changes between the light and the dark mode. In
 * the site it is printed by coletivo_render_scheme_toggle().
 */
( function ( blocks, element, blockEditor, settings ) {
	blocks.registerBlockType( 'coletivo/scheme-toggle', {
		apiVersion: 3,
		title: settings.title,
		description: settings.description,
		category: 'theme',
		icon: 'lightbulb',
		supports: { html: false, multiple: false, reusable: false },
		edit: function () {
			return element.createElement( 'div', blockEditor.useBlockProps( {
				dangerouslySetInnerHTML: { __html: settings.button },
				style: settings.active ? undefined : { opacity: 0.4 },
				title: settings.active ? undefined : settings.description
			} ) );
		},
		save: function () {
			return null;
		}
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.coletivoSchemeToggle );
