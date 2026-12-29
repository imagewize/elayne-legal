# Changelog

All notable changes to Elayne Legal are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/) and the project uses
[Semantic Versioning](https://semver.org/).

## [Unreleased]

## [1.2.0] - 2026-12-29

Prepared for submission to the WordPress.org theme directory.

### Added
- `theme.json` with the Legal Corporate design, so it applies on activation. Before, a new site showed Elayne's default look until the variation was picked. Preset lists keep the parent's other slugs, because a child `theme.json` replaces the parent's lists. Sites with saved styles keep them.
- `templates/index.html` (the parent's index pattern), which Theme Check requires for the `full-site-editing` tag.
- `readme.txt` copyright section with source and license of every bundled font and graphic; `style-variations` and other valid directory tags in both `style.css` and `readme.txt`.

### Fixed
- Site Editor: header and footer showed "Template part has been deleted or is unavailable". The parent's `"theme":"elayne"` attribute is now also retargeted in its template patterns (REST requests) and template files, not only at render time.
- Footer copyright line shows the site title and current year instead of "2026 Legal Services Demo"; the demo-only disclaimer is now a general one.
- Sample phone number replaced by a 555 placeholder.
- Theme URI pointed to a page that does not exist; it is now the GitHub repository. `law-firm` and `legal` are not valid directory tags and are gone from `readme.txt`.
- Eight unused images in `patterns/images/legal/` (two photos, six icons) are gone. No pattern used them, and Elayne still ships the same files.

## [1.1.1] - 2026-11-26

### Changed
- Tested up to WordPress 7.2 (tested on 7.2-RC3 on the demo `/legal/` subsite with parent Elayne 4.15.0: lint/wpcs/pt-cli clean, Sentinel 18/18, front end of all four pages, Site Editor 0 invalid blocks, both style variations registered, `debug.log` clean).
- Requires at least raised 7.0 → 7.1, matching the Elayne 4.15.0 parent requirement.

## [1.1.0] - 2026-11-14

### Added
- `on-primary` palette slug in Legal Blue and Legal Corporate, for Elayne's colour contract: the
  text colour on a `primary` background (both use their `base`). A child variation replaces
  Elayne's palette, so it must define every contract slug itself.
- `accent` and `accent-light` palette slugs in both variations, which Elayne's colour contract now
  requires. Legal Blue matches Elayne's Legal Blue (`#8A6A12` / `#D4AF37`); Legal Corporate uses
  its own golds (`#8A6A12` / `#C9A85A`), with the accent darkened to pass WCAG AA on white.

### Fixed
- Block-style CSS passes Elayne's colour contract check (which now covers CSS): the gold button
  hovers use the variation's `accent` (deep gold, falling back to the old `#7f6424` on sites whose
  saved global styles predate it), and the expertise cards use `primary-alt` at 85% instead of a
  literal navy.
- The corporate footer's divider was a hard-coded `rgba(255,255,255,0.1)` border in the pattern; it
  is now a 10% tint of the footer text colour in `legal-corporate-footer.css`.

## [1.0.0] - 2026-10-25

### Added
- Page composites `page-legal-about`, `page-legal-services` and `page-legal-contact`: a navy page header plus the Legal Corporate sections, replacing the older per-page pattern lists.
- Button hover states from the prototype (`legal-buttons.css`): gold darkens, navy deepens, outline fills navy, and the hero outline button turns white with navy text.
- Header nav links get the gold underline on hover.

### Fixed
- Header brand (mark, site name and tagline) links to the home page.
- Header nav links showed a double underline (the current-page text underline plus the gold border); only the gold line remains.
- Only the white main bar of the header is sticky (offset for the admin bar); the utility bar scrolls away. The header wrappers use `display: contents` so the bar can stick against the page, which the header element's own box could not do.

### Changed
- Removed the unused `legal-services` card grid and the Mona Sans font file; the variation inherits Mona Sans from Elayne.
- README rewritten, `readme.txt` and `screenshot.jpg` added.
- Header bars use the same 1200px container as the page sections, so the logo lines up with the content.
- `legal-stats` is now a navy band with gold serif figures and a gold rule, and `legal-contact` a short intro with an email button beside four detail cards (phone, email, office, hours). Both use the Legal Corporate eyebrow and serif headings; the contact pattern no longer needs parent icon images.
- About intro and team patterns restyled to Legal Corporate (eyebrow, serif headings, bordered cards); the about intro no longer has its own banner and H1, so the page header is the only one.
- Buttons match the prototype: 4px radius, `.7rem 1.25rem` padding, sentence-case Explore buttons in departments and CTA strip.
- CTA strip is now a dark gold band with a white heading and one white "Book free consultation" button with an arrow.
- Button hovers redefine the preset colour variables instead of using `!important`.
- Hero: left column text and enquiry card are top-aligned like the prototype.
- README logo is now the EOS Icons gavel (MIT) instead of the Codicons scales.

### Removed
- Bundled attorney photos (`attorney-1..3.webp`); the team cards are text-only and the demo adds portraits as media uploads.
- `hero-cover-slanted-legal` pattern (unused).

### Added
- `package.json` with `@imwz/wp-pattern-sentinel` and `validate` scripts, so patterns can be checked in the Gutenberg editor like in Elayne.
- Child theme of Elayne for law firms, extracted from the legal patterns bundled in Elayne 4.11.0.
- Legal Corporate style variation: Source Serif 4 headings, Open Sans body, compact type scale, navy and gold palette.
- Legal Blue style variation.
- Legal Corporate Header pattern: navy utility bar plus white sticky bar with monogram brand mark, navigation and consultation button.
- Legal Corporate Footer pattern and `parts/footer.html`: navy brand block, link columns and disclaimer bar.
- Legal Hero with Enquiry Form and Legal Practice Areas (filterable) patterns.
- Legal Corporate Home Page composite pattern (`page-legal-home`), starting with the enquiry hero.
- Legal Gold CTA Strip pattern.
- Legal Services Ticker pattern and `legal-ticker` block style: editable list duplicated into a scrolling track on render, paused on hover and static with reduced motion.
- Legal Departments (What We Do) pattern and `legal-departments` block style: five numbered cards with linked service lists in a 3 + 2 grid, last card in navy, arrow icon from `assets/images/icons/arrow-right.svg`. Added to `page-legal-home`.
- Legal Expertise Band pattern (navy cover block, headline and four feature points in a 2 x 2 grid) and `legal-expertise.css`, enqueued against `core/cover`. Ships as a solid colour because the prototype photo is Unsplash-licensed; add a background image to the cover for the faint texture. Added to `page-legal-home`.
- Legal Offices pattern and `legal-offices` block style: decorative map panel (`assets/images/offices-map.svg`) beside three office cards with address, phone, hours and an optional "Opening soon" badge. Added to `page-legal-home`.
- Legal Client Reviews: `legal-testimonials` restyled to the prototype's three review cards (gold stars, serif quote, role and location) in native blocks, no extra CSS.
- Practice areas: joined card grid with hover background, office chips on each card, and an office dropdown (the script swaps the native office buttons for a `<select>`; no `wp:html` block).
- Dev tooling: sentinel (browser block validation) wired to the demo `/legal/` subsite through Trellis, plus `composer lint`, `composer wpcs:scan` and `composer wpcs:fix` for PHP outside `patterns/`. Documented in CLAUDE.md.
- Legal about, stats, team, testimonials and contact patterns.
- `render_block_data` filter that retargets the parent's `"theme":"elayne"` template-part references so the child's `parts/header.html` renders.
- Bundled fonts: Source Serif 4 and Open Sans.
