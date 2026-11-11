# Task 3 report
Status: DONE_WITH_CONCERNS
- Templates created: index, front-page, page, page-mentions-legales, 404, search. theme.json: customTemplates + styles.elements.link (textDecoration none, hover underline; NO color).
- input.css: .wp-site-blocks flex column (footer at bottom), nav item gap (unlayered, WP's own gap rule is unlayered), nav hover underline.
- wp_is_block_theme() = true; / 200, 404 for unknown; page + mentions template tested with temp pages (deleted). Nav migration run (wp_navigation #112).
- Verified: sticky header top=0 after scroll; burger opens/closes on 390px; no JS/page errors; header/footer/nav links visible; footer link underlines on hover, nav hover underlines.
- Accueil desktop/mobile visually identical to before except noted below.
## Residual differences
- Link colour: not set in theme.json (a WP unlayered colour would override header/footer utilities and preflight inherit). Links inherit as in the original; .entry-content a stays violet via input.css.
- Nav: original current-item white (scrollspy) is lost: theme.js targets #primary-menu (absent); guarded, no errors. Task 7.
- Nav wording/size matches; gap via CSS 2rem; mobile overlay is WP core navigation overlay (violet) instead of custom dropdown.
- 404: original fallback was full-width unpadded box with "Aucun article pour le moment" + two buttons; new one is a padded max-width box "Page introuvable" with one rounded Accueil button (WP button radius).
- Mentions title (light) and links are olive/violet on same-colour backgrounds as in original PHP (quirk preserved).
- Real mentions page absent from test DB (/mentions-legales/ is 404), tested with a temp page.
- No debug.log exists in container (WP_DEBUG_LOG off); no errors seen on stderr.

## Fix round 1
- Removed hover entry from theme.json elements.link (kept textDecoration none, no colour).
- input.css: unlayered `a:hover{underline}`; unlayered none overrides for a.no-underline, a.hover\:no-underline, .page-numbers, .submit-btn, .post-nav prev/next a, site-title/logo links, wp-block-button__link; then `a.hover\:underline:hover` re-underlines (sidebar links, excerpt links use no-underline hover:underline).
- Fixed misleading nav comment; removed role="status" from 404.html; paragraph given opacity-85 (approximation of /85 text alpha).
Verification (rest/hover text-decoration-line, Playwright, temp page deleted):
plain none/underline; no-underline none/none; hover:no-underline none/none; no-underline hover:underline none/underline; page-numbers none/none; submit-btn none/none; post-nav prev+next none/none; single-sidebar-link none/underline; sidebar-cats a none/underline; nav link none/underline; site title none/none; footer text link none/underline (footer logo link none/none).
accueil + 404 re-captured, unchanged.
