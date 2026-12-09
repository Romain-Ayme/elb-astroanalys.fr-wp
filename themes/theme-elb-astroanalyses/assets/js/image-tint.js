/**
 * Bloc Image : réglage « Teinte dorée » (0–100 %) dans la barre latérale.
 * Sans réglage, l'image suit la valeur globale (Personnaliser > Couleurs du site).
 */
(function (wp) {
	var el = wp.element.createElement
	var Fragment = wp.element.Fragment
	var __ = wp.i18n.__

	wp.hooks.addFilter("blocks.registerBlockType", "elb/image-tint-attr", function (settings, name) {
		if (name !== "core/image") return settings
		settings.attributes = Object.assign({}, settings.attributes, {
			elbTint: { type: "number" },
		})
		return settings
	})

	function style(tint) {
		return { "--elb-img-tint": String(tint / 100) }
	}

	wp.hooks.addFilter(
		"editor.BlockEdit",
		"elb/image-tint-control",
		wp.compose.createHigherOrderComponent(function (BlockEdit) {
			return function (props) {
				if (props.name !== "core/image") return el(BlockEdit, props)
				var tint = props.attributes.elbTint
				return el(
					Fragment,
					null,
					el(BlockEdit, props),
					el(
						wp.blockEditor.InspectorControls,
						null,
						el(
							wp.components.PanelBody,
							{ title: __("Teinte dorée", "elb-astro"), initialOpen: true },
							el(wp.components.RangeControl, {
								label: __("Intensité (%)", "elb-astro"),
								help: __("0 = couleurs d’origine, 100 = teinte dorée maximale. Vide = réglage global du site.", "elb-astro"),
								value: tint,
								min: 0,
								max: 100,
								step: 5,
								allowReset: true,
								initialPosition: 80,
								onChange: function (v) {
									props.setAttributes({ elbTint: v === undefined || v === null ? undefined : v })
								},
							}),
						),
					),
				)
			}
		}, "withElbTint"),
	)

	// Aperçu dans l'éditeur.
	wp.hooks.addFilter(
		"editor.BlockListBlock",
		"elb/image-tint-preview",
		wp.compose.createHigherOrderComponent(function (BlockListBlock) {
			return function (props) {
				if (props.name !== "core/image" || typeof props.attributes.elbTint !== "number") {
					return el(BlockListBlock, props)
				}
				var wrapperProps = Object.assign({}, props.wrapperProps, {
					style: Object.assign({}, (props.wrapperProps || {}).style, style(props.attributes.elbTint)),
				})
				return el(BlockListBlock, Object.assign({}, props, { wrapperProps: wrapperProps }))
			}
		}, "withElbTintPreview"),
	)

	// Enregistrement dans le HTML du bloc.
	wp.hooks.addFilter("blocks.getSaveContent.extraProps", "elb/image-tint-save", function (extra, blockType, attributes) {
		if (blockType.name !== "core/image" || typeof attributes.elbTint !== "number") return extra
		extra.style = Object.assign({}, extra.style, style(attributes.elbTint))
		return extra
	})
})(window.wp)
