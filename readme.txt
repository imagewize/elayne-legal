=== Elayne Legal ===
Contributors: Rhand
Tags: block-patterns, block-styles, custom-colors, editor-style, full-site-editing, style-variations, translation-ready, wide-blocks
Requires at least: 7.1
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 1.2.0
License: GNU General Public License v3.0 (or later)
License URI: https://www.gnu.org/licenses/gpl-3.0.html

A child theme of Elayne for law firms, attorneys and notaries: a navy and gold design with serif headings, a hero with enquiry form and a filterable practice-areas section.

== Description ==

Elayne Legal turns the Elayne block theme into a ready-made website for a law firm. The Legal Corporate design (navy and gold, Source Serif 4 headings, Open Sans body text) is active as soon as you activate the theme, together with the patterns to build a complete site from the Site Editor: no page builder and no build step.

**Elayne must be installed.** This is a child theme: layouts, templates and the design system come from the parent, and Elayne Legal adds the legal-specific patterns and styles on top.

= What you get =

* **Two-bar header** - a utility bar with phone and email above a sticky main bar with the logo, menu and call-to-action button
* **Hero with enquiry form** - headline, short pitch, a consultation request form and a row of key figures
* **Services ticker** - an editable list of services that scrolls as a marquee
* **Filterable practice areas** - tabs and a location filter, built with native blocks and a small script that loads only when the section is on the page
* **Departments** - "What we do" cards for your main areas of law
* **Expertise band** - a navy band with four feature points, and an optional background photo
* **Offices** - a map panel and cards for each office
* **Client reviews, team profiles, stats and contact details**
* **Gold call-to-action strip** and a **three-column footer** with a disclaimer bar
* **Ready-to-insert pages** - Home, About, Services and Contact assembled from the sections above, each under a shared navy page header

= Style variations =

* **Legal Corporate** (default) - navy and gold, Source Serif 4 headings and Open Sans body text, with a compact type scale
* **Legal Blue** - a professional navy blue and gold palette

Switch between them in **Appearance → Editor → Styles**.

= Good to know =

* All patterns use native WordPress blocks and can be edited freely in the editor
* Pattern slugs stay in the `elayne/legal-*` namespace, so these patterns replace the copies still bundled in the Elayne parent theme
* Fonts are bundled with the theme, so no requests go to external font services
* Translation ready (text domain `elayne-legal`)

The theme ships no photos. The patterns use solid colour blocks and SVG icons, so you add your own.

== Installation ==

1. Go to Appearance > Themes > Add New Theme and search for Elayne Legal, or upload the .zip file, and click Install. WordPress installs the Elayne parent theme for you if it is missing.
2. Activate **Elayne Legal**, not Elayne. The Legal Corporate design applies right away.
3. To use the other palette, open Appearance > Editor > Styles and pick **Legal Blue**.
4. Set up the menu under Appearance > Editor > Navigation.
5. Add a page and insert one of the Legal page patterns (Home, About, Services or Contact), then edit the text and contact details.

== Frequently Asked Questions ==

= Does it work without Elayne? =

No. Elayne Legal is a child theme and needs Elayne installed. WordPress installs Elayne along with it when it is missing, and will not activate Elayne Legal without it.

= Can I change the colours and fonts? =

Yes. Everything is editable under Appearance > Editor > Styles, and the patterns use the theme's colour and font presets.

= Does the enquiry form send email? =

The hero embeds a Contact Form 7 form (form ID 1, editable in the shortcode block) when that plugin is active. Without it, styled placeholder fields are shown. You can also swap in another form plugin's shortcode or block.

= Can I use the patterns with another Elayne style variation? =

Yes, though the sections are designed for Legal Corporate and look best with it.

== Changelog ==

= 1.2.0 =
* Added: the Legal Corporate design is now the default, so it shows as soon as the theme is activated.
* Added: license and source details for all bundled fonts and graphics.
* Fixed: the Site Editor shows the header and footer instead of "Template part has been deleted or is unavailable".
* Fixed: the footer shows your own site title and the current year.
* Fixed: sample phone numbers are placeholders. Unused images are gone.

= 1.1.1 =
* CHANGED: Tested up to WordPress 7.2 (tested on 7.2-RC3 on the demo `/legal/` subsite with parent Elayne 4.15.0: Sentinel 18/18, front end and Site Editor clean). Requires at least raised to 7.1, matching Elayne 4.15.0.

= 1.1.0 =
* Added: on-primary, accent and accent-light palette colours in Legal Corporate and Legal Blue, which Elayne 4.12's colour contract requires of every variation.
* Fixed: block-style CSS and the corporate footer divider use palette colours instead of hard-coded values, so they pass Elayne's colour check.

= 1.0.0 =
* First release: Legal Corporate and Legal Blue style variations, two-bar header, hero with enquiry form, services ticker, filterable practice areas, departments, expertise band, offices, reviews, team, stats, contact, CTA strip, footer, and Home, About, Services and Contact page patterns.

== Copyright ==

Elayne Legal WordPress Theme, Copyright 2026 Jasper Frumau
Elayne Legal is distributed under the terms of the GNU GPL v3 or later.

Elayne Legal is a child theme of Elayne (https://wordpress.org/themes/elayne/), Copyright 2025 Jasper Frumau, distributed under the terms of the GNU GPL v3 or later.

Elayne Legal bundles the following third-party resources:

Source Serif 4 (regular and italic)
License: SIL Open Font License 1.1, https://openfontlicense.org
Source: https://fonts.google.com/specimen/Source+Serif+4

Open Sans (regular and italic)
License: SIL Open Font License 1.1, https://openfontlicense.org
Source: https://fonts.google.com/specimen/Open+Sans

EOS Icons gavel icon by SUSE, recoloured (assets/logos/elayne-legal-gavel-dark.svg, assets/logos/elayne-legal-gavel-light.svg)
License: MIT, https://opensource.org/license/mit
Source: https://eos-icons.com/

Created for this theme, licensed under GNU GPL v3 or later:
assets/images/icons/arrow-right.svg, assets/images/offices-map.svg

The screenshot shows only this theme's own patterns and contains no photos.
