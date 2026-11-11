/**
 * Bloc « Section » : fond pleine largeur, titre stylé, InnerBlocks.
 *
 * Couleurs :
 * - fond de section et texte du contenu : supports natifs (onglet Styles : Typographie / Arrière-plan),
 *   attributs backgroundColor / textColor (slugs de palette) ou style.color.* (hex) ;
 * - bandeau et texte du titre : titleBandColor / titleColor (slugs de palette) avec
 *   repli hex customTitleBandColor / customTitleColor.
 * Les métadonnées (attributs, supports) viennent de blocks/section/block.json.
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
	const { useSelect } = wp.data
	const { __ } = wp.i18n

	const HEX_RE = /^#([0-9a-f]{3}|[0-9a-f]{6}|[0-9a-f]{8})$/i
	const LEGACY_KEYS = ["titleBgColor", "titleTextColor", "contentTextColor"]

	function sanitizeHex(c) {
		c = typeof c === "string" ? c.trim() : ""
		return HEX_RE.test(c) ? c.toLowerCase() : ""
	}

	/**
	 * Palette du fichier theme.json (injectée par PHP, cf. inc/section-migration.php) ;
	 * repli : palette des réglages de l'éditeur.
	 */
	function themePalette() {
		if (Array.isArray(window.elbAstroThemePalette)) {
			return window.elbAstroThemePalette
		}
		const settings = wp.data.select("core/block-editor").getSettings() || {}
		return Array.isArray(settings.colors) ? settings.colors : []
	}

	/** Hex → slug : premier slug de la palette en cas de doublon (#999449 = fond). */
	function slugForHex(hex, palette) {
		hex = sanitizeHex(hex)
		if (!hex) {
			return ""
		}
		const list = palette || themePalette()
		for (let i = 0; i < list.length; i++) {
			if (sanitizeHex(list[i].color) === hex) {
				return list[i].slug
			}
		}
		return ""
	}

	/** Équivalent JS de elb_astro_migrate_section_attrs() (PHP). */
	function migrateSectionAttrs(attrs) {
		const out = Object.assign({}, attrs)
		const palette = themePalette()
		const pairs = {
			titleBgColor: ["titleBandColor", "customTitleBandColor"],
			titleTextColor: ["titleColor", "customTitleColor"],
		}
		Object.keys(pairs).forEach(function (oldKey) {
			if (!(oldKey in out)) {
				return
			}
			const hex = sanitizeHex(out[oldKey])
			delete out[oldKey]
			if (!hex) {
				return
			}
			const slug = slugForHex(hex, palette)
			if (slug) {
				out[pairs[oldKey][0]] = slug
			} else {
				out[pairs[oldKey][1]] = hex
			}
		})

		let style = out.style ? JSON.parse(JSON.stringify(out.style)) : undefined

		if ("contentTextColor" in out) {
			const hex = sanitizeHex(out.contentTextColor)
			delete out.contentTextColor
			if (hex) {
				const slug = slugForHex(hex, palette)
				if (slug) {
					out.textColor = slug
				} else {
					style = style || {}
					style.color = Object.assign({}, style.color, { text: hex })
				}
			}
		}

		if (style && style.color && style.color.background && !out.backgroundColor) {
			const slug = slugForHex(style.color.background, palette)
			if (slug) {
				out.backgroundColor = slug
				delete style.color.background
				if (Object.keys(style.color).length === 0) {
					delete style.color
				}
			}
		}

		if (style && Object.keys(style).length > 0) {
			out.style = style
		} else {
			delete out.style
		}
		return out
	}

	function hasLegacyAttrs(attrs) {
		attrs = attrs || {}
		for (let i = 0; i < LEGACY_KEYS.length; i++) {
			if (LEGACY_KEYS[i] in attrs) {
				return true
			}
		}
		const bg = attrs.style && attrs.style.color && attrs.style.color.background
		return !!(bg && !attrs.backgroundColor && slugForHex(bg))
	}

	/** Slug → valeur CSS (variable de preset), sinon hex validé, sinon "". */
	function cssColor(slug, custom) {
		if (slug && /^[a-z0-9-]+$/.test(slug)) {
			return "var(--wp--preset--color--" + slug + ")"
		}
		return sanitizeHex(custom)
	}

	/** Slug → hex de la palette courante (pour afficher la valeur dans le sélecteur). */
	function hexForSlug(slug, colors) {
		for (let i = 0; i < colors.length; i++) {
			if (colors[i].slug === slug) {
				return colors[i].color
			}
		}
		return ""
	}

	function titleHeadingClass(variant, hasTitleColor) {
		const base =
			"section-title text-2xl md:text-4xl font-bold uppercase whitespace-nowrap"
		if (hasTitleColor) {
			return base
		}
		return base + " section-title-" + variant
	}

	const legacyAttributes = {
		anchor: { type: "string", default: "" },
		title: { type: "string", default: "" },
		variant: { type: "string", default: "dark" },
		tagName: { type: "string", default: "h2" },
		lines: { type: "boolean", default: true },
		titleBgColor: { type: "string", default: "" },
		titleTextColor: { type: "string", default: "" },
		contentTextColor: { type: "string", default: "" },
	}

	registerBlockType("elb/section", {
		edit: function (props) {
			const { attributes, setAttributes } = props
			const title = attributes.title || ""
			const variant = attributes.variant || "dark"
			const tagName = attributes.tagName || "h2"
			const lines = !!attributes.lines

			// Palette courante de l'éditeur (reflète les changements faits dans l'éditeur de site).
			const colors = useSelect(function (select) {
				const s = select("core/block-editor").getSettings() || {}
				return Array.isArray(s.colors) ? s.colors : []
			}, [])

			const titleBg = cssColor(
				attributes.titleBandColor,
				attributes.customTitleBandColor,
			)
			const titleTx = cssColor(attributes.titleColor, attributes.customTitleColor)
			const contentTx = cssColor(
				attributes.textColor,
				attributes.style && attributes.style.color
					? attributes.style.color.text
					: "",
			)

			function pickerValue(slug, custom) {
				return (slug && hexForSlug(slug, colors)) || sanitizeHex(custom) || undefined
			}

			function onPick(slugKey, customKey) {
				return function (value) {
					const next = {}
					next[slugKey] = undefined
					next[customKey] = undefined
					if (value) {
						const slug = slugForHex(value, colors)
						if (slug) {
							next[slugKey] = slug
						} else {
							next[customKey] = value
						}
					}
					setAttributes(next)
				}
			}

			const blockProps = useBlockProps({
				className: "elb-section elb-section--bleed",
			})

			const richTitle = el(RichText, {
				tagName: tagName,
				className: titleHeadingClass(variant, !!titleTx),
				value: title,
				multiline: false,
				allowedFormats: [],
				onChange: function (v) {
					setAttributes({ title: v })
				},
				placeholder: __("Titre de section", "elb-astro"),
			})

			/** Bandeau pleine largeur en haut si fond titre */
			const inTitleBand = !!(titleBg && title)

			let titleWrapClass = "elb-section__title-wrap"
			if (lines) {
				titleWrapClass += " section-title-sides"
			}
			if (!inTitleBand) {
				titleWrapClass += " mb-8"
			}
			if (!titleTx) {
				titleWrapClass += " section-title-" + variant
			}
			if (!inTitleBand && titleBg) {
				titleWrapClass += " elb-section__title-wrap--padded"
			}

			const titleWrapStyle = {}
			if (titleTx) {
				titleWrapStyle.color = titleTx
			}
			if (!inTitleBand && titleBg) {
				titleWrapStyle.backgroundColor = titleBg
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

			// La couleur de texte native n'est pas posée sur le conteneur
			// (__experimentalSkipSerialization) : on l'applique au corps, comme au rendu PHP.
			const innerBlocksProps = useInnerBlocksProps(
				{
					className:
						"elb-section__body min-h-[4rem] border border-dashed border-(--color-violet)/30 rounded-sm p-4" +
						(contentTx ? " elb-section__body--custom-text" : ""),
					style: contentTx ? { color: contentTx } : undefined,
				},
				{
					renderAppender: InnerBlocks.ButtonBlockAppender,
				},
			)

			const containerMain =
				"elb-section__container mx-auto max-w-(--max-width) px-6 py-6 md:px-8 md:py-8"

			return el(
				"section",
				blockProps,
				el(
					InspectorControls,
					null,
					el(PanelColorSettings, {
						title: __("Couleurs du titre", "elb-astro"),
						initialOpen: true,
						colorSettings: [
							{
								value: pickerValue(
									attributes.titleBandColor,
									attributes.customTitleBandColor,
								),
								onChange: onPick("titleBandColor", "customTitleBandColor"),
								label: __("Fond du haut (titre), pleine largeur", "elb-astro"),
							},
							{
								value: pickerValue(attributes.titleColor, attributes.customTitleColor),
								onChange: onPick("titleColor", "customTitleColor"),
								label: __("Texte du titre (et lignes)", "elb-astro"),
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
								"Fond général de la section (Arrière-plan) et couleur du texte du contenu (Typographie) : onglet Styles.",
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
								style: { backgroundColor: titleBg },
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
		deprecated: [
			{
				// v1 : couleurs du titre et du contenu en hex (titleBgColor, titleTextColor,
				// contentTextColor), fond natif seul. Même save → isEligible force la migration
				// même quand le bloc est valide (sinon les anciennes couleurs seraient perdues).
				attributes: legacyAttributes,
				supports: {
					anchor: true,
					html: false,
					color: { background: true, text: false },
					spacing: { padding: true },
				},
				isEligible: function (attrs) {
					return hasLegacyAttrs(attrs)
				},
				migrate: function (attrs, innerBlocks) {
					return [migrateSectionAttrs(attrs), innerBlocks]
				},
				save: function () {
					return el(InnerBlocks.Content)
				},
			},
		],
	})

	// Exposé pour les tests manuels / la console.
	window.elbAstroMigrateSectionAttrs = migrateSectionAttrs
})(window.wp)
