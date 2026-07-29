=== TourDates ===
Contributors: julianloehr
Tags: tour, gigs, concerts, band, events
Requires at least: 6.3
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add, display, and manage your band's tour dates. Show the next gig or a list of upcoming gigs via a shortcode or block. Past gigs move to history automatically.

== Description ==

TourDates lets a band manage their gigs from the WordPress admin and embed them anywhere on the site.

* Manage gigs from a native "Tour Dates" admin menu (add / edit / delete).
* Each gig has a date (required), optional time, event name, optional location/venue, ticket URL, and description.
* Display the next gig by default, or a list of upcoming gigs.
* Past gigs are automatically hidden on the frontend and kept in an admin "Past" history view.
* Embed via the `[tourdates]` shortcode or the "Tour Dates" block.
* Styled out of the box and fully customizable via CSS variables and an accent-color setting.

== Usage ==

Shortcode:

* `[tourdates]` — shows the next upcoming gig.
* `[tourdates mode="list" count="5"]` — shows a list of the next 5 upcoming gigs.
* `[tourdates mode="list" count="all"]` — shows all upcoming gigs.
* `[tourdates past="yes"]` — adds an expander with past gigs below the component.
* `[tourdates label="no"]` — hides the small "Next Gig" label above the featured gig.

Block:

* Add the "Tour Dates" block in the editor and choose the display mode in the block settings.
* In "Next gig" mode you can toggle the "Next Gig" label, allow expanding into the upcoming list (with its own count / show-all controls), and show a past-gigs expander.
* In "List" mode you can set the number of gigs or show all, and optionally show a past-gigs expander.

Settings:

* Tour Dates → Settings lets you configure the default mode, list length, empty-state message, accent color, and ticket button style.

== Customization ==

Override the CSS variables on the `.tourdates` container in your theme, for example:

`.tourdates { --td-accent: #0a7cff; --td-radius: 8px; }`

== Changelog ==

= 1.0.1 =
* Added four button styles (round or square, filled or transparent) selectable in the settings.
* Squared the date badges and reworked the description placement.
* Made more display elements optional and removed the custom date format option.
* Fixed the button hover jump and the list marker styling.
* Removed unused code, dead CSS, and duplicate markup; simplified the templates and shortcode.

= 1.0.0 =
* Initial release.
