# Changelog

All notable changes to `atendwa/filament-theme-codebook` are documented here, in the form of [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [Unreleased]

### Added

- The Codebook theme for Filament 5, in light and dark mode, with its login page, charts and optional error pages.
- An Appearance page for the accent colour and the fonts of everyone, whose place and access the panel decides.
- In local development, a way to switch between installed themes.
- How the panel works comes with the theme: a menu at the top, full width, filters, forms and records from the side, a View button with an arrow, and "—" in empty cells. `behaviour(false)` leaves it out.

### Changed

- The login page is one card in the middle, without the picture beside it. The error pages keep theirs.
- A heading and its description have a little more room between them.
- Descriptions stay within a readable width and break into even lines, and meters are thinner.
- Numbers stand halfway up their cells.
- Icons beside words are paler than the words, code is as large as the text around it, and pointing at a row or an entry gives a lighter colour.
- Cards, columns and the spaces between them follow the squares of the page.
- A line stands between the side menu and the page, as under the header.
- Fields, editors, search boxes and buttons have the light line of a card.
- Charts mark the last point of a line and show fewer dates.
- The side menu has more room and paler icons.
- A card that is a link gets a light coloured line when you point at it, and no longer a large shadow.

### Fixed

- The small chart in a card of figures stays inside the card.
- Screen readers count the groups of the menu as part of it.
- The last row of a table keeps its corners in Firefox.
- An empty table keeps the ends of its head in Firefox.
- The lines of the squares have one thickness at every zoom, fall on the borders beside them, and stop short of a card.
- Widgets beside each other have the same height.
- The top and bottom of a window follow its round corners.
- The horizontal scroll bar of a table stays within the card.
