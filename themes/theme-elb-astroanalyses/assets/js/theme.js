/**
 * ELB Astroanalyses : scrollspy du menu (ancres de la page d'accueil).
 */
;(function () {
	"use strict"

	function sectionId(href) {
		var hash = href && href.split("#")[1]
		return hash ? hash.trim() : null
	}

	function update() {
		var links = document.querySelectorAll(".wp-block-navigation a[href*='#']")
		if (!links.length) return
		var sections = []
		links.forEach(function (link) {
			var id = sectionId(link.getAttribute("href"))
			var el = id && document.getElementById(id)
			if (el) {
				sections.push({ id: id, top: el.getBoundingClientRect().top })
			}
		})
		if (!sections.length) return
		var limit = window.innerHeight * 0.4
		var current = sections[0]
		sections.forEach(function (s) {
			if (s.top <= limit) current = s
		})
		links.forEach(function (link) {
			link.classList.toggle("is-active", sectionId(link.getAttribute("href")) === current.id)
		})
	}

	window.addEventListener("scroll", update, { passive: true })
	window.addEventListener("resize", update)
	update()
})()
