# Lumina Filter for Moodle

Turns a short code into a gallery, wherever Moodle shows formatted text: pages, books, labels, forum posts, quiz questions.

[![CI](https://github.com/Fliega/moodle-filter_lumina/actions/workflows/ci.yml/badge.svg?branch=main)](https://github.com/Fliega/moodle-filter_lumina/actions/workflows/ci.yml)
[![Release](https://img.shields.io/github/v/release/Fliega/moodle-filter_lumina?include_prereleases&label=release)](https://github.com/Fliega/moodle-filter_lumina/releases)
![Moodle 4.5 to 5.3](https://img.shields.io/badge/Moodle-4.5%20to%205.3-f98012)
[![License: GPL v3 or later](https://img.shields.io/badge/license-GPL--3.0--or--later-blue)](LICENSE)

[Codes](#codes) · [The Lumina suite](#the-lumina-suite) · [Compatibility](#compatibility) · [Installation](#installation) ·
[Changelog](CHANGELOG.md) · [Support](SUPPORT.md)

![Lesson page in which several pictures appear as a wall and as a row with depth](docs/screenshots/lesson.png)

## Overview

Pictures in a text usually stand below each other and are small. With this filter, a teacher writes one code around them, and
readers get a wall, a row to swipe through, or a divider between before and after. A click opens the large view.

## The Lumina suite

Three plugins that fit together. Each one has its own repository and its own releases.

| Plugin | What it adds | With this plugin |
| --- | --- | --- |
| [Lumina Gallery](https://github.com/Fliega/moodle-mod_lumina) (`mod_lumina`) | Activity: shared picture walls, peer reviews, blind exhibitions | **Required.** The filter uses its layouts and its large view. |
| [Lumina Course Format](https://github.com/Fliega/moodle-format_lumina) (`format_lumina`) | Course page with a banner, progress and a picture card for each section | Optional. It has no direct link with the filter. |
| **Lumina Filter** (`filter_lumina`) | Galleries inside of pages, books, labels and forum posts | This plugin |

## Codes

Pictures that are already in the text:

```text
[lumina layout="masonry"]
(pictures)
[/lumina]
```

Pictures of a folder in the same course:

```text
[lumina folder="123" layout="coverflow"]
```

Pictures of a Lumina gallery in the same course. The gallery offers this code to teachers, ready to copy:

```text
[lumina activity="123" sort="likes" limit="6"]
```

| Attribute | Values |
| --- | --- |
| `layout` | `masonry` (wall, the default), `coverflow` (row with depth), `compare` (before and after) |
| `activity` | Number of a Lumina gallery: the number after `id=` in its address |
| `folder` | Number of a folder: the number after `id=` in its address |
| `sort` | `newest`, `oldest`, `likes` (galleries only) or `title` |
| `limit` | Largest number of pictures, up to 60 |
| `tag` | Only pictures with this tag (galleries only) |
| `title` | Name of the gallery for screen readers |

`compare` uses the first two pictures of a text or folder as before and after. For a gallery it shows the pairs that their
authors have made.

![Before and after under one divider](docs/screenshots/compare.png)

Codes inside of `<pre>` and `<code>` stay as they are, so you can write about them. Course backups adjust the numbers when a
course is restored or copied.

## Compatibility

| | |
| --- | --- |
| Component | `filter_lumina` |
| Install path | `filter/lumina` |
| Moodle | 4.5 LTS to 5.3 LTS |
| PHP | 8.1 or later, as required by the Moodle release |
| Databases | PostgreSQL, MariaDB and MySQL 8.4 (tested) |
| Release | 1.0.0 (stable) |
| Dependencies | [Lumina Gallery](https://github.com/Fliega/moodle-mod_lumina) (`mod_lumina`) 1.0.0 or later |

## Quality

| What | How much (version 1.0.0) |
| --- | --- |
| Unit tests | 27 tests with 61 checks, on Moodle 4.5, 5.0 and 5.3, each with PostgreSQL, MariaDB and MySQL 8.4 |
| Browser tests | 2 scenarios with 25 steps, on Moodle 4.5 and 5.3 in Chrome and Firefox, and on 5.0 in Chrome |
| Accessibility | Automatic WCAG 2.2 AA checks of a lesson with a gallery, within the browser tests |
| Trial | Lesson with six codes, on Moodle 4.5, 5.0 and 5.3 |
| Appearance | Looked at from 390 to 1920 pixels wide, in light and dark mode, and with the Classic theme of Moodle 4.5 |

Not tested: Safari, real phones and tablets, the Moodle App, and a screen reader used by a person.
The figures come from test sites and do not replace a trial on your own site. The [test plan](docs/TEST_PLAN.md) describes the
cases and the test data.

## Installation

1. Download the ZIP file from the [releases page](https://github.com/Fliega/moodle-filter_lumina/releases) and upload it under
   *Site administration > Plugins > Install plugins*. Alternatively, copy the plugin to `filter/lumina` (`public/filter/lumina` in
   Moodle 5.1 and later).
2. Open *Site administration > Notifications* and complete the installation.
3. Switch the filter on under *Site administration > Plugins > Filters > Manage filters*. Set it to *Off, but available* if
   teachers should switch it on for their course or activity.

Install the [Lumina Gallery](https://github.com/Fliega/moodle-mod_lumina) first. The filter does not work without it.

## Security and privacy

- Readers see only what they may open themselves. Pictures of a hidden folder, of another group or from a course they cannot
  enter are left out.
- A code that does not work shows nothing to learners. Teachers see what is wrong.
- The plugin stores no personal data and sends nothing to other servers.

## Known limitations

- Up to 20 codes in one text and 60 pictures for each code.
- Folders and galleries have to be in the same course as the text, or in a course the reader can enter.
- E-mails and the Moodle App have no scripts. They show the plain pictures or a link.

## Support and contributing

- Questions, bug reports and feature requests: [SUPPORT.md](SUPPORT.md)
- Security problems: [SECURITY.md](SECURITY.md)
- Development and pull requests: [CONTRIBUTING.md](CONTRIBUTING.md), [developer guide](docs/DEVELOPER.md), [test plan](docs/TEST_PLAN.md)
- Version history: [CHANGELOG.md](CHANGELOG.md)
- Notes on upgrades: [UPGRADING.md](UPGRADING.md)

## License

Copyright 2026 [Fliega](http://fliega.com). Licensed under the [GNU General Public License v3 or later](LICENSE).
Provided without warranty; use at your own risk.
