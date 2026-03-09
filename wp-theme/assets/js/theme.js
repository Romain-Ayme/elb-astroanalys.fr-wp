/**
 * ELB Astroanalyses theme scripts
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
			this.setAttribute("aria-expanded", !expanded)
			mobileMenu.classList.toggle("active")
			mobileMenu.setAttribute("aria-hidden", expanded)
		})
	}

	// Close mobile menu when clicking a link (anchor)
	if (mobileMenu) {
		mobileMenu.addEventListener("click", function (e) {
			var link = e.target.closest("a")
			if (link && link.getAttribute("href").indexOf("#") !== -1) {
				menuToggle.setAttribute("aria-expanded", "false")
				mobileMenu.classList.remove("active")
				mobileMenu.setAttribute("aria-hidden", "true")
			}
		})
	}

	// Smooth scroll for anchor links (handled by CSS scroll-behavior: smooth)
	// Optional: highlight current section in nav
	function onScrollOrResize() {
		if (!primaryMenu || window.innerWidth > 768) return
		// Could add active class to nav item based on scroll position
	}

	window.addEventListener("scroll", onScrollOrResize, { passive: true })
	window.addEventListener("resize", onScrollOrResize)
})()
