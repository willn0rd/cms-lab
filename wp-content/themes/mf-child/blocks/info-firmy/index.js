(function (blocks, element, blockEditor, ServerSideRender, components) {
	var el = element.createElement;
	var InspectorControls = blockEditor.InspectorControls;
	var PanelBody = components.PanelBody;
	var ToggleControl = components.ToggleControl;

	blocks.registerBlockType('mf-child/info-firmy', {
		edit: function (props) {
			return el(
				element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Ustawienia firmy' },
						el(ToggleControl, {
							label: 'Pokaż numer telefonu',
							checked: props.attributes.pokazTelefon,
							onChange: function (val) {
								props.setAttributes({ pokazTelefon: val });
							},
						})
					)
				),
				el(
					'div',
					blockEditor.useBlockProps(),
					el(ServerSideRender, {
						block: 'mf-child/info-firmy',
						attributes: props.attributes,
					})
				)
			);
		},
		save: function () {
			return null; // Blok dynamiczny — HTML generuje render.php po stronie serwera
		},
	});
})(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.serverSideRender,
	window.wp.components
);