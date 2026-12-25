/**
 * Jollity blocks — one generic editor UI for every server-rendered section block.
 * Block fields are defined in PHP (inc/blocks.php) and passed here as JEC_BLOCKS.
 */
( function ( wp, cfg ) {
	if ( ! wp || ! cfg ) {
		return;
	}
	var el = wp.element.createElement;
	var registerBlockType = wp.blocks.registerBlockType;
	var be = wp.blockEditor;
	var c = wp.components;
	var ServerSideRender = wp.serverSideRender;
	var t = cfg.i18n;

	function toOptions( spec ) {
		if ( spec === 'icons' ) {
			return [ { value: '', label: '—' } ].concat(
				cfg.icons.map( function ( i ) {
					return { value: i, label: i };
				} )
			);
		}
		if ( typeof spec === 'string' && spec.indexOf( 'terms:' ) === 0 ) {
			return cfg.terms[ spec.slice( 6 ) ] || [];
		}
		if ( spec && typeof spec === 'object' ) {
			return Object.keys( spec ).map( function ( k ) {
				return { value: k, label: spec[ k ] };
			} );
		}
		return [];
	}

	function MediaField( props ) {
		var value = props.value;
		return el(
			c.BaseControl,
			{ label: props.def.label, __nextHasNoMarginBottom: true },
			el(
				be.MediaUploadCheck,
				null,
				el( be.MediaUpload, {
					allowedTypes: [ 'image' ],
					value: value && value.id,
					onSelect: function ( m ) {
						var url = m.sizes && m.sizes.large ? m.sizes.large.url : m.url;
						props.onChange( { id: m.id, url: url, alt: m.alt || '' } );
					},
					render: function ( o ) {
						return el(
							'div',
							{ className: 'jec-media-control' },
							value && value.url
								? el( 'img', { src: value.url, alt: '', style: { maxWidth: '100%', borderRadius: '6px', display: 'block', marginBottom: '8px' } } )
								: null,
							el( c.Button, { variant: 'secondary', onClick: o.open }, value && value.url ? t.replace : t.choose ),
							value && value.url
								? el(
										c.Button,
										{
											variant: 'link',
											isDestructive: true,
											onClick: function () {
												props.onChange( undefined );
											},
											style: { marginLeft: '8px' },
										},
										t.remove
								  )
								: null
						);
					},
				} )
			)
		);
	}

	function itemTitle( item, i ) {
		var label = item && ( item.title || item.label || item.value || item.caption );
		return ( i + 1 ) + '. ' + ( label ? String( label ).slice( 0, 40 ) : t.item );
	}

	function RepeaterField( props ) {
		var items = Array.isArray( props.value ) ? props.value : [];
		var fields = props.def.fields || {};
		function update( next ) {
			props.onChange( next );
		}
		return el(
			c.BaseControl,
			{ label: props.def.label, __nextHasNoMarginBottom: true },
			el(
				'div',
				{ className: 'jec-repeater' },
				items.map( function ( item, i ) {
					return el(
						c.PanelBody,
						{ key: i, title: itemTitle( item, i ), initialOpen: false, className: 'jec-repeater__item' },
						Object.keys( fields ).map( function ( key ) {
							return el( Field, {
								key: key,
								def: fields[ key ],
								value: item ? item[ key ] : undefined,
								onChange: function ( v ) {
									var next = items.slice();
									next[ i ] = Object.assign( {}, item, ( function () {
										var o = {};
										o[ key ] = v;
										return o;
									} )() );
									update( next );
								},
							} );
						} ),
						el(
							'div',
							{ style: { display: 'flex', gap: '6px', flexWrap: 'wrap' } },
							el( c.Button, {
								size: 'small',
								variant: 'secondary',
								disabled: i === 0,
								onClick: function () {
									var next = items.slice();
									var tmp = next[ i - 1 ];
									next[ i - 1 ] = next[ i ];
									next[ i ] = tmp;
									update( next );
								},
							}, t.up ),
							el( c.Button, {
								size: 'small',
								variant: 'secondary',
								disabled: i === items.length - 1,
								onClick: function () {
									var next = items.slice();
									var tmp = next[ i + 1 ];
									next[ i + 1 ] = next[ i ];
									next[ i ] = tmp;
									update( next );
								},
							}, t.down ),
							el( c.Button, {
								size: 'small',
								variant: 'link',
								isDestructive: true,
								onClick: function () {
									var next = items.slice();
									next.splice( i, 1 );
									update( next );
								},
							}, t.remove )
						)
					);
				} ),
				el(
					c.Button,
					{
						variant: 'primary',
						onClick: function () {
							update( items.concat( [ {} ] ) );
						},
						style: { marginTop: '8px' },
					},
					t.add
				)
			)
		);
	}

	function Field( props ) {
		var def = props.def;
		var common = { label: def.label, help: def.help, __nextHasNoMarginBottom: true };
		switch ( def.control ) {
			case 'textarea':
				return el( c.TextareaControl, Object.assign( {}, common, { value: props.value || '', onChange: props.onChange, rows: 4 } ) );
			case 'toggle':
				return el( c.ToggleControl, Object.assign( {}, common, { checked: !! props.value, onChange: props.onChange } ) );
			case 'select':
				return el(
					c.SelectControl,
					Object.assign( {}, common, {
						value: props.value === undefined || props.value === null ? '' : String( props.value ),
						options: toOptions( def.options ),
						onChange: props.onChange,
						__next40pxDefaultSize: true,
					} )
				);
			case 'number':
				return el(
					c.TextControl,
					Object.assign( {}, common, {
						type: 'number',
						min: 0,
						value: props.value === undefined || props.value === null ? '' : props.value,
						onChange: function ( v ) {
							props.onChange( v === '' ? 0 : Number( v ) );
						},
						__next40pxDefaultSize: true,
					} )
				);
			case 'media':
				return el( MediaField, props );
			case 'repeater':
				return el( RepeaterField, props );
			default:
				return el(
					c.TextControl,
					Object.assign( {}, common, {
						type: def.control === 'url' ? 'url' : 'text',
						value: props.value || '',
						onChange: props.onChange,
						__next40pxDefaultSize: true,
					} )
				);
		}
	}

	function attrType( def ) {
		switch ( def.control ) {
			case 'toggle':
				return 'boolean';
			case 'number':
				return 'number';
			case 'repeater':
				return 'array';
			case 'media':
				return 'object';
			default:
				return 'string';
		}
	}

	cfg.blocks.forEach( function ( block ) {
		var attributes = {};
		Object.keys( block.fields ).forEach( function ( key ) {
			var def = block.fields[ key ];
			attributes[ key ] = { type: attrType( def ) };
			if ( def.default !== undefined ) {
				attributes[ key ].default = def.default;
			} else if ( def.control === 'repeater' ) {
				attributes[ key ].default = [];
			}
		} );

		registerBlockType( block.name, {
			apiVersion: 3,
			title: block.title,
			description: block.description,
			icon: block.icon,
			category: 'jollity',
			attributes: attributes,
			supports: { html: false },
			edit: function ( props ) {
				var blockProps = be.useBlockProps( { className: 'jec-editor-block' } );
				return el(
					'div',
					blockProps,
					el(
						be.InspectorControls,
						null,
						el(
							c.PanelBody,
							{ title: t.content, initialOpen: true },
							Object.keys( block.fields ).map( function ( key ) {
								return el(
									'div',
									{ key: key, style: { marginBottom: '16px' } },
									el( Field, {
										def: block.fields[ key ],
										value: props.attributes[ key ],
										onChange: function ( v ) {
											var o = {};
											o[ key ] = v;
											props.setAttributes( o );
										},
									} )
								);
							} )
						)
					),
					el(
						c.Disabled,
						null,
						el( ServerSideRender, {
							block: block.name,
							attributes: props.attributes,
							httpMethod: 'POST',
							EmptyResponsePlaceholder: function () {
								return el( c.Placeholder, { icon: block.icon, label: block.title, instructions: t.empty } );
							},
						} )
					)
				);
			},
			save: function () {
				return null;
			},
		} );
	} );
} )( window.wp, window.JEC_BLOCKS );
