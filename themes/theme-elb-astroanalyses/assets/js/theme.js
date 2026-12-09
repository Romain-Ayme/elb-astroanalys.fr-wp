/**
 * ELB Astroanalys theme scripts
 */

;(function () {
	"use strict"

	// Mobile menu toggle
	var menuToggle = document.querySelector(".menu-toggle")
	var mobileMenu = document.getElementById("mobile-menu")
	var primaryMenu = document.getElementById("primary-menu")

	if (menuToggle && mobileMenu) {
		menuToggle.addEventListener("click", function () {
			var expanded = this.getAttribute("aria-expanded") === "true"
			this.setAttribute("aria-expanded", String(!expanded))
			mobileMenu.classList.toggle("hidden")
			mobileMenu.setAttribute("aria-hidden", String(expanded))
		})
	}

	// Close mobile menu when clicking a link (anchor)
	if (mobileMenu) {
		mobileMenu.addEventListener("click", function (e) {
			var link = e.target.closest("a")
			if (link) {
				menuToggle.setAttribute("aria-expanded", "false")
				mobileMenu.classList.add("hidden")
				mobileMenu.setAttribute("aria-hidden", "true")
			}
		})
	}

	// One-page: highlight current section in nav (scroll spy)
	function getSectionIdFromHref(href) {
		if (!href || href.indexOf("#") === -1) return null
		var hash = href.split("#")[1]
		return hash ? hash.trim() : null
	}

	function onScrollOrResize() {
		if (!primaryMenu || !document.body.classList.contains("front-page")) return
		var links = primaryMenu.querySelectorAll('a[href*="#"]')
		if (!links.length) return
		var sections = []
		links.forEach(function (link) {
			var id = getSectionIdFromHref(link.getAttribute("href"))
			if (id) {
				var el = document.getElementById(id)
				if (el)
					sections.push({
						id: id,
						link: link,
						top: el.getBoundingClientRect().top,
					})
			}
		})
		var viewportMiddle = window.innerHeight * 0.4
		var current = null
		for (var i = 0; i < sections.length; i++) {
			if (sections[i].top <= viewportMiddle) current = sections[i]
		}
		if (!current && sections.length) current = sections[0]
		var activeId = current ? current.id : null
		// Mettre à jour le menu principal et le menu mobile
		;[primaryMenu, document.getElementById("mobile-menu-list")].forEach(
			function (menu) {
				if (!menu) return
				menu.querySelectorAll('a[href*="#"]').forEach(function (link) {
					var id = getSectionIdFromHref(link.getAttribute("href"))
					link.classList.toggle("is-active", id === activeId)
				})
			},
		)
	}

	window.addEventListener("scroll", onScrollOrResize, { passive: true })
	window.addEventListener("resize", onScrollOrResize)
	onScrollOrResize()
})()

;(function () {
	document.addEventListener("keydown", function (e) {
		if (e.key !== "Escape") return
		var t = document.querySelector(".menu-toggle")
		var m = document.getElementById("mobile-menu")
		if (t && m && !m.classList.contains("hidden")) {
			m.classList.add("hidden")
			m.setAttribute("aria-hidden", "true")
			t.setAttribute("aria-expanded", "false")
			t.focus()
		}
	})
})()
