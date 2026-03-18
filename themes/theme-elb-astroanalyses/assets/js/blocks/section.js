/**
 * Bloc « Section » : fond pleine largeur, titre stylé, InnerBlocks.
 */
;(function (wp) {
	const { registerBlockType } = wp.blocks
	const {
		InspectorControls,
		InnerBlocks,
		useBlockProps,
		useInnerBlocksProps,
		RichText,
		PanelColorSettings,
	} = wp.blockEditor
	const { createElement: el } = wp.element
	const { PanelBody, SelectControl, ToggleControl } = wp.components
	const { __ } = wp.i18n

	function titleHeadingClass(variant, titleTextColor) {
		const base =
			"section-title text-2xl md:text-4xl font-bold uppercase whitespace-nowrap"
		if (titleTextColor) {
			return base
		}
		return base + " section-title-" + variant
	}

	registerBlockType("elb/section", {
		title: __("Section", "elb-astro"),
		category: "design",
		icon: "align-full-width",
		description: __(
			"Section pleine largeur avec fond, titre stylé du thème et contenu libre.",
			"elb-astro",
		),
		edit: function (props) {
			const { attributes, setAttributes } = props
			const title = attributes.title || ""
			const variant = attributes.variant || "dark"
			const tagName = attributes.tagName || "h2"
			const lines = !!attributes.lines
			const titleBgColor = attributes.titleBgColor || ""
			const titleTextColor = attributes.titleTextColor || ""
			const contentTextColor = attributes.contentTextColor || ""

			const blockProps = useBlockProps({
				className: "elb-section elb-section--bleed",
			})

			const richTitle = el(RichText, {
				tagName: tagName,
				className: titleHeadingClass(variant, titleTextColor),
				value: title,
				multiline: false,
				allowedFormats: [],
				onChange: function (v) {
					setAttributes({ title: v })
				},
				placeholder: __("Titre de section", "elb-astro"),
				keepPlaceholderOnFocus: true,
			})

			/** Bandeau pleine largeur en haut si fond titre */
			const inTitleBand = !!(titleBgColor && title)

			let titleWrapClass = "elb-section__title-wrap"
			if (lines) {
				titleWrapClass += " section-title-sides"
			}
			if (!inTitleBand) {
				titleWrapClass += " mb-8"
			}
			if (!titleTextColor) {
				titleWrapClass += " section-title-" + variant
			}
			if (!inTitleBand && titleBgColor) {
				titleWrapClass += " elb-section__title-wrap--padded"
			}

			const titleWrapStyle = {}
			if (titleTextColor) {
				titleWrapStyle.color = titleTextColor
			}
			if (!inTitleBand && titleBgColor) {
				titleWrapStyle.backgroundColor = titleBgColor
			}

			const hasTitleWrapStyle = Object.keys(titleWrapStyle).length > 0

			const titleRow = lines
				? el(
						"div",
						{
							className: titleWrapClass,
							style: hasTitleWrapStyle ? titleWrapStyle : undefined,
						},
						el("div", {
							className: "section-title-sides-line",
							"aria-hidden": "true",
						}),
						richTitle,
						el("div", {
							className: "section-title-sides-line",
							"aria-hidden": "true",
						}),
					)
				: el(
						"div",
						{
							className: titleWrapClass,
							style: hasTitleWrapStyle ? titleWrapStyle : undefined,
						},
						richTitle,
					)

			const innerBlocksProps = useInnerBlocksProps(
				{
					className:
						"elb-section__body min-h-[4rem] border border-dashed border-(--color-violet)/30 rounded-sm p-4" +
						(contentTextColor ? " elb-section__body--custom-text" : ""),
					style: contentTextColor ? { color: contentTextColor } : undefined,
				},
				{
					renderAppender: InnerBlocks.ButtonBlockAppender,
				},
			)

			const containerMain =
				"elb-section__container mx-auto max-w-(--max-width) px-6 md:px-8 " +
				(inTitleBand ? "pt-6 pb-10 md:pt-8 md:pb-14" : "py-10 md:py-14")

			return el(
				"section",
				blockProps,
				el(
					InspectorControls,
					null,
					el(PanelColorSettings, {
						title: __("Couleurs", "elb-astro"),
						initialOpen: true,
						colorSettings: [
							{
								value: titleBgColor,
								onChange: function (c) {
									setAttributes({ titleBgColor: c || "" })
								},
								label: __("Fond du haut (titre), pleine largeur", "elb-astro"),
							},
							{
								value: titleTextColor,
								onChange: function (c) {
									setAttributes({ titleTextColor: c || "" })
								},
								label: __("Texte du titre (et lignes)", "elb-astro"),
							},
							{
								value: contentTextColor,
								onChange: function (c) {
									setAttributes({ contentTextColor: c || "" })
								},
								label: __("Texte du contenu", "elb-astro"),
							},
						],
					}),
					el(
						PanelBody,
						{ title: __("Titre", "elb-astro"), initialOpen: false },
						el(SelectControl, {
							label: __(
								"Style du titre (si pas de couleur texte)",
								"elb-astro",
							),
							help: __(
								"Utilisé seulement si « Texte du titre » est vide.",
								"elb-astro",
							),
							value: variant,
							options: [
								{ label: __("Sombre", "elb-astro"), value: "dark" },
								{ label: __("Clair", "elb-astro"), value: "light" },
							],
							onChange: function (v) {
								setAttributes({ variant: v })
							},
						}),
						el(SelectControl, {
							label: __("Balise", "elb-astro"),
							value: tagName,
							options: [
								{ label: "H2", value: "h2" },
								{ label: "H3", value: "h3" },
								{ label: "H4", value: "h4" },
							],
							onChange: function (v) {
								setAttributes({ tagName: v })
							},
						}),
						el(ToggleControl, {
							label: __("Lignes décoratives", "elb-astro"),
							checked: lines,
							onChange: function (v) {
								setAttributes({ lines: v })
							},
						}),
					),
					el(
						PanelBody,
						{ title: __("Mise en page", "elb-astro") },
						el(
							"p",
							{
								className: "components-base-control__help",
								style: { marginTop: 0 },
							},
							__(
								"Fond général de la section (sous le bandeau titre) : onglet Styles.",
								"elb-astro",
							),
						),
					),
				),
				inTitleBand
					? el(
							"div",
							{
								className: "elb-section__title-band",
								style: { backgroundColor: titleBgColor },
							},
							el(
								"div",
								{
									className:
										"elb-section__title-band-inner mx-auto max-w-(--max-width) px-6 py-6 md:px-8 md:py-8",
								},
								titleRow,
							),
						)
					: null,
				el(
					"div",
					{ className: containerMain },
					inTitleBand ? null : titleRow,
					el("div", innerBlocksProps),
				),
			)
		},
		save: function () {
			return el(InnerBlocks.Content)
		},
	})
})(window.wp)
