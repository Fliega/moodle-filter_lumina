# Listing for the Moodle plugins directory

## Name

Lumina Filter

## Short summary

Image gallery filter for Moodle: a short code turns pictures in a page, book, label or forum post into a masonry wall, a carousel or a before and after slider. Also for folders. Needs Lumina Gallery.

## Description

Lumina Filter shows pictures inside of texts as a gallery. Write one code around the pictures of a page, or give the number of a folder or of a Lumina gallery. A click on a picture opens a large view with zoom and slideshow.

### Codes

- [lumina layout="masonry"] pictures [/lumina]: pictures that are already in the text
- [lumina folder="123" layout="coverflow"]: pictures of a Moodle folder
- [lumina activity="123" sort="likes" limit="6"]: pictures of a Lumina gallery

The layouts are masonry (a wall), coverflow (a carousel with depth) and compare (before and after with a divider).

### Where it works

In everything that Moodle shows as formatted text: pages, books, labels, section descriptions, forum posts and quiz questions.

### The Lumina suite

Lumina Filter (filter_lumina) is one of three plugins that fit together. Each has its own page in this directory.

- Lumina Gallery (mod_lumina): a shared picture wall with notes, peer reviews and blind exhibitions. Mandatory. The filter uses its layouts and its large view, so install it first. https://github.com/Fliega/moodle-mod_lumina
- Lumina Course Format (format_lumina): a course page with a banner, progress and a picture card for each section. Optional. Course page in the same style. https://github.com/Fliega/moodle-format_lumina

### Quick start

1. Install Lumina Gallery (mod_lumina), then this filter.
2. Switch the filter on under Site administration, Plugins, Filters, Manage filters.
3. Put three pictures into a page and write [lumina] before and [/lumina] after them.

### Permissions

Readers see only pictures that they may open themselves. Pictures of a hidden folder, of another group or of a course they cannot enter are left out. If a code does not work, teachers see a hint and learners see nothing.

### Privacy and GDPR

The plugin stores no personal data and sends nothing to other servers.

### Accessibility

Rows and dividers work with the keyboard, and image descriptions are kept. A lesson with a gallery passes the automatic checks for WCAG 2.2 AA. An audit by a person has not been done yet.

### Limits

- Up to 20 codes in one text and 60 pictures for each code.
- E-mails and the Moodle App have no scripts. They show plain pictures or a link.

## Tags

image gallery, filter, carousel, masonry, before and after, slider, shortcode, lightbox

## Links

- Source code: https://github.com/Fliega/moodle-filter_lumina
- Documentation: https://github.com/Fliega/moodle-filter_lumina#readme
- Issue tracker: https://github.com/Fliega/moodle-filter_lumina/issues
