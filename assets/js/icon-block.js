/**
 * Block with an icon of Font Awesome. In the site it is printed by
 * coletivo_render_icon_block().
 */
( function ( blocks, element, blockEditor, components, settings ) {
	var el = element.createElement;
	var options = settings.icons.split( '|' ).map( function ( icon ) {
		return { value: icon, label: icon.replace( /^fa-\w+ fa-/, '' ).replace( /-/g, ' ' ) + ( 0 === icon.indexOf( 'fa-regular' ) ? ' (regular)' : '' ) };
	} );

	blocks.registerBlockType( 'coletivo/icon', {
		apiVersion: 3,
		title: settings.title,
		description: settings.description,
		category: 'design',
		icon: 'star-filled',
		attributes: { icon: { type: 'string', default: 'fa-solid fa-star' } },
		supports: { html: false },
		edit: function ( props ) {
			var icon = props.attributes.icon;
			// Icons chosen in older versions keep their names.
			var list = options.some( function ( option ) {
				return option.value === icon;
			} ) ? options : [ { value: icon, label: icon } ].concat( options );
			return el( element.Fragment, null,
				el( blockEditor.InspectorControls, null,
					el( components.PanelBody, null,
						el( components.ComboboxControl, {
							__next40pxDefaultSize: true,
							__nextHasNoMarginBottom: true,
							label: settings.label,
							placeholder: settings.placeholder,
							value: icon,
							options: list,
							allowReset: false,
							onChange: function ( value ) {
								if ( value ) {
									props.setAttributes( { icon: value } );
								}
							}
						} )
					)
				),
				el( 'div', blockEditor.useBlockProps(), el( 'i', { className: icon, 'aria-hidden': true } ) )
			);
		},
		save: function () {
			return null;
		}
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.coletivoIconBlock );
