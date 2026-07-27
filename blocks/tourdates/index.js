/**
 * Tour Dates block — editor script.
 *
 * Server-rendered block with a simple controls panel. Written without JSX so
 * it can run directly in the browser with no build step.
 */
( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var registerBlockType = wp.blocks.registerBlockType;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var SelectControl = wp.components.SelectControl;
	var RangeControl = wp.components.RangeControl;
	var ToggleControl = wp.components.ToggleControl;
	var ServerSideRender = wp.serverSideRender;
	var useBlockProps = wp.blockEditor.useBlockProps;

	registerBlockType( 'tourdates/gigs', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps();

			var controls = [];

			controls.push(
				el( SelectControl, {
					key: 'mode',
					label: __( 'Display mode', 'tourdates' ),
					value: attributes.mode,
					options: [
						{ label: __( 'Next gig only', 'tourdates' ), value: 'next' },
						{ label: __( 'List of upcoming gigs', 'tourdates' ), value: 'list' },
					],
					onChange: function ( value ) {
						setAttributes( { mode: value } );
					},
				} )
			);

			if ( 'list' === attributes.mode ) {
				controls.push(
					el( ToggleControl, {
						key: 'showAll',
						label: __( 'Show all upcoming gigs', 'tourdates' ),
						checked: !! attributes.showAll,
						onChange: function ( value ) {
							setAttributes( { showAll: value } );
						},
					} )
				);

				if ( ! attributes.showAll ) {
					controls.push(
						el( RangeControl, {
							key: 'count',
							label: __( 'Number of gigs', 'tourdates' ),
							value: attributes.count,
							min: 1,
							max: 50,
							onChange: function ( value ) {
								setAttributes( { count: value } );
							},
						} )
					);
				}
			}

			if ( 'next' === attributes.mode ) {
				controls.push(
					el( ToggleControl, {
						key: 'showNextGigLabel',
						label: __( 'Show “Next Gig” label', 'tourdates' ),
						checked: !! attributes.showNextGigLabel,
						onChange: function ( value ) {
							setAttributes( { showNextGigLabel: value } );
						},
					} )
				);

				controls.push(
					el( ToggleControl, {
						key: 'expand',
						label: __( 'Allow expanding into upcoming list', 'tourdates' ),
						checked: !! attributes.expand,
						onChange: function ( value ) {
							setAttributes( { expand: value } );
						},
					} )
				);

				if ( attributes.expand ) {
					controls.push(
						el( ToggleControl, {
							key: 'expandShowAll',
							label: __( 'Show all upcoming gigs in expander', 'tourdates' ),
							checked: !! attributes.expandShowAll,
							onChange: function ( value ) {
								setAttributes( { expandShowAll: value } );
							},
						} )
					);

					if ( ! attributes.expandShowAll ) {
						controls.push(
							el( RangeControl, {
								key: 'expandCount',
								label: __( 'Max gigs in expander', 'tourdates' ),
								value: attributes.expandCount,
								min: 1,
								max: 50,
								onChange: function ( value ) {
									setAttributes( { expandCount: value } );
								},
							} )
						);
					}
				}
			}

			controls.push(
				el( ToggleControl, {
					key: 'showPast',
					label: __( 'Show past gigs expander', 'tourdates' ),
					checked: !! attributes.showPast,
					onChange: function ( value ) {
						setAttributes( { showPast: value } );
					},
				} )
			);

			return el(
				'div',
				blockProps,
				el(
					InspectorControls,
					{ key: 'inspector' },
					el(
						PanelBody,
						{ title: __( 'Tour Dates Settings', 'tourdates' ), initialOpen: true },
						controls
					)
				),
				el( ServerSideRender, {
					key: 'ssr',
					block: 'tourdates/gigs',
					attributes: attributes,
				} )
			);
		},
		save: function () {
			// Server-rendered.
			return null;
		},
	} );
} )( window.wp );
