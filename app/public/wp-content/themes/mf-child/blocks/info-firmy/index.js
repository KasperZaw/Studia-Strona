// blocks/info-firmy/index.js – bez npm, korzysta z globalnych obiektów wp.*
( function ( blocks, element, blockEditor, components, i18n, ServerSideRender ) {
	var el = element.createElement;
	var __ = i18n.__;

	blocks.registerBlockType( 'mf-child/info-firmy', {
		edit: function ( props ) {
			return el(
				'div',
				blockEditor.useBlockProps(),
				// Przełącznik w panelu bocznym (InspectorControls)
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: __( 'Ustawienia', 'mf-child' ) },
						el( components.ToggleControl, {
							label: __( 'Pokaż telefon', 'mf-child' ),
							checked: !! props.attributes.pokazTelefon,
							onChange: function ( value ) {
								props.setAttributes( { pokazTelefon: value } );
							},
						} )
					)
				),
				// Podgląd w edytorze generuje PHP (render.php)
				el( ServerSideRender, {
					block: 'mf-child/info-firmy',
					attributes: props.attributes,
				} )
			);
		},
		save: function () {
			return null; // blok dynamiczny – HTML powstaje na serwerze
		},
	} );
} )(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.i18n,
	window.wp.serverSideRender
);
