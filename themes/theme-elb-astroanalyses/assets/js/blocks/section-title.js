/**
 * Editor script for dynamic block "elb/section-title".
 * Métadonnées (attributs, supports dont color.text) : blocks/section-title/block.json.
 */

;(function (wp) {
	const { registerBlockType } = wp.blocks
	const { InspectorControls, RichText, useBlockProps } = wp.blockEditor
	const { createElement } = wp.element
	const { PanelBody, SelectControl, ToggleControl } = wp.components
	const { __ } = wp.i18n

	registerBlockType("elb/section-title", {
		edit: function (props) {
			const { attributes, setAttributes } = props
			const blockProps = useBlockProps()

			const title = attributes.title || ""
			const variant = attributes.variant || "dark"
			const tagName = attributes.tagName || "h2"
			const lines = !!attributes.lines
			// Couleur de texte native (posée sur le conteneur par useBlockProps) :
			// elle remplace la couleur de la variante.
			const hasNativeText = !!(
				attributes.textColor ||
				(attributes.style && attributes.style.color && attributes.style.color.text)
			)
			const headingClass =
				"section-title" +
				(hasNativeText ? "" : " section-title-" + variant) +
				" text-2xl md:text-4xl font-bold uppercase whitespace-nowrap"

			return createElement(
				"div",
				blockProps,
				createElement(
					InspectorControls,
					null,
					createElement(
						PanelBody,
						{ title: __("Réglages", "elb-astro") },
						createElement(SelectControl, {
							label: __("Style", "elb-astro"),
							help: __(
								"Ignoré si une couleur de texte est choisie (Styles → Couleur).",
								"elb-astro",
							),
							value: variant,
							options: [
								{ label: __("Sombre", "elb-astro"), value: "dark" },
								{ label: __("Clair", "elb-astro"), value: "light" },
							],
							onChange: function (nextVariant) {
								setAttributes({ variant: nextVariant })
							},
						}),
						createElement(SelectControl, {
							label: __("Balise", "elb-astro"),
							value: tagName,
							options: [
								{ label: "H2", value: "h2" },
								{ label: "H3", value: "h3" },
								{ label: "H4", value: "h4" },
							],
							onChange: function (nextTagName) {
								setAttributes({ tagName: nextTagName })
							},
						}),
						createElement(ToggleControl, {
							label: __("Afficher les lignes décoratives", "elb-astro"),
							checked: lines,
							onChange: function (nextLines) {
								setAttributes({ lines: nextLines })
							},
						}),
					),
				),
				lines
					? createElement(
							"div",
							{ className: "section-title-sides" },
							createElement("div", {
								className: "section-title-sides-line",
								"aria-hidden": "true",
							}),
							createElement(RichText, {
								tagName: tagName,
								className: headingClass,
								value: title,
								multiline: false,
								allowedFormats: [],
								onChange: function (nextTitle) {
									setAttributes({ title: nextTitle })
								},
								placeholder: "--- titre ---",
							}),
							createElement("div", {
								className: "section-title-sides-line",
								"aria-hidden": "true",
							}),
						)
					: createElement(RichText, {
							tagName: tagName,
							className: headingClass,
							value: title,
							multiline: false,
							allowedFormats: [],
							onChange: function (nextTitle) {
								setAttributes({ title: nextTitle })
							},
							placeholder: "--- titre ---",
						}),
			)
		},
		save: function () {
			// Dynamic render is handled by PHP (render.php).
			return null
		},
	})
})(window.wp)
