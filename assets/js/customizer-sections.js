/**
 * List of sections of the Customizer: order, show, hide, edit and rename.
 */
( function( api, $, l10n ) {

	/**
	 * Call a function now and on every change of a setting.
	 */
	function watch( id, callback ) {
		api( id, function( setting ) {
			callback( setting.get() );
			setting.bind( callback );
		} );
	}

	/**
	 * Change the name of a panel in all places where the Customizer shows it.
	 */
	function renamePanel( panel, name ) {
		var head = panel.headContainer.find( '.accordion-section-title' ),
			button = head.find( '.accordion-trigger' );
		if ( button.length ) {
			head = button;
		}
		head.contents().filter( function() {
			return 3 === this.nodeType && $.trim( this.nodeValue );
		} ).first().replaceWith( document.createTextNode( name ) );
		panel.contentContainer.find( '.panel-title' ).text( name );
		_.each( panel.sections(), function( section ) {
			var action = section.contentContainer.find( '.customize-section-title .customize-action' ),
				parts = action.text().split( '\u25b8' );
			if ( parts.length > 1 ) {
				action.text( parts[0] + '\u25b8 ' + name );
			}
		} );
	}

	function iconButton( icon, label ) {
		return $( '<button type="button" class="button-link"><span class="dashicons" aria-hidden="true"></span><span class="screen-reader-text"></span></button>' )
			.attr( 'title', label )
			.find( '.dashicons' ).addClass( icon ).end()
			.find( '.screen-reader-text' ).text( label ).end();
	}

	api.controlConstructor.coletivo_sections = api.Control.extend( {

		ready: function() {
			var control = this;
			control.list = control.container.find( '.coletivo-sections' );
			_.each( control.params.sections, function( section ) {
				control.list.append( control.createRow( section ) );
			} );
			control.list.sortable( {
				axis: 'y',
				items: '> li',
				placeholder: 'coletivo-section-placeholder',
				forcePlaceholderSize: true,
				update: function() {
					control.save();
				}
			} );
		},

		createRow: function( section ) {
			var control = this,
				row = $( '<li></li>' ).attr( 'data-id', section.id ),
				move = $( '<button type="button" class="button-link coletivo-section-name"></button>' ).attr( 'title', l10n.move ).text( section.label ),
				toggle = iconButton( 'dashicons-visibility', l10n.hide ),
				edit = iconButton( 'dashicons-edit', l10n.edit );

			row.append( move, toggle, edit );

			move.on( 'keydown', function( event ) {
				var other = 38 === event.which ? row.prevAll( ':visible' ).first() : ( 40 === event.which ? row.nextAll( ':visible' ).first() : $() );
				if ( 38 !== event.which && 40 !== event.which ) {
					return;
				}
				event.preventDefault();
				if ( other.length ) {
					row[ 38 === event.which ? 'insertBefore' : 'insertAfter' ]( other );
					move.trigger( 'focus' );
					control.save();
				}
			} );

			edit.on( 'click', function() {
				api.panel( section.panel ).focus();
			} );

			toggle.on( 'click', function() {
				var setting = api( section.disable );
				setting.set( control.isOn( setting.get() ) ? 0 : 1 );
			} );
			watch( section.disable, function( value ) {
				var hidden = control.isOn( value ),
					label = hidden ? l10n.show : l10n.hide;
				row.toggleClass( 'is-hidden', hidden );
				toggle.attr( 'title', label ).find( '.screen-reader-text' ).text( label );
				toggle.find( '.dashicons' ).toggleClass( 'dashicons-visibility', ! hidden ).toggleClass( 'dashicons-hidden', hidden );
			} );

			watch( section.title, function( value ) {
				var title = $.trim( $( '<div>' ).html( $.parseHTML( String( value || '' ) ) ).text() ),
					name = title ? l10n.before_section_title + title : section.label;
				move.text( name );
				api.panel( section.panel, function( panel ) {
					panel.deferred.embedded.done( function() {
						renamePanel( panel, name );
					} );
				} );
			} );

			// Sections that are not available, e.g. without their plugin.
			api.panel( section.panel, function( panel ) {
				function update( active ) {
					row.toggle( active );
				}
				update( panel.active.get() );
				panel.active.bind( update );
			} );

			return row;
		},

		isOn: function( value ) {
			return true === value || '1' === String( value );
		},

		/**
		 * Save the order, keeping the position of names that are not in the list.
		 */
		save: function() {
			var names = this.list.children( 'li' ).map( function() {
					return $( this ).attr( 'data-id' );
				} ).get(),
				listed = names.slice(),
				order = _.compact( String( this.setting.get() ).split( ',' ) );
			order = _.map( _.union( order, listed ), function( name ) {
				return _.contains( listed, name ) ? names.shift() : name;
			} );
			this.setting.set( order.join( ',' ) );
		}
	} );

} )( wp.customize, jQuery, window.coletivo_customizer );
