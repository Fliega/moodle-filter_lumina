<picture><source media="(prefers-color-scheme: dark)" srcset="docs/images/hero-dark.svg"><img src="docs/images/hero-light.svg" width="100%" alt="Lumina Filter. You type a short code between two paragraphs. They see a wall of five pictures."></picture>

<p align="center">
<a href="https://github.com/Fliega/moodle-filter_lumina/releases"><img src="docs/images/button-download.svg" width="124" alt="Download"></a>
<a href="docs/reference.md#codes"><img src="docs/images/button-codes.svg" width="114" alt="All codes"></a>
<a href="https://github.com/Fliega/moodle-mod_lumina"><img src="docs/images/button-gallery.svg" width="210" alt="Lumina Gallery (needed)"></a>
</p>

Lumina Filter works wherever Moodle shows formatted text: pages, books, labels, forum posts, quiz questions. A click on a picture opens it large.

**The pictures are already in your text.** Write the code around them:

```text
[lumina layout="masonry"]
(pictures)
[/lumina]
```

**They are in a folder of the course.** The number is the one after `id=` in the address of the folder:

```text
[lumina folder="123" layout="coverflow"]
```

**They are in a [Lumina Gallery](https://github.com/Fliega/moodle-mod_lumina).** The gallery offers this code ready to copy, here for
the six that people like most:

```text
[lumina activity="123" sort="likes" limit="6"]
```

There are three layouts: `masonry` is a wall, `coverflow` a row to swipe through, and `compare` puts two pictures under one divider:

<img src="docs/screenshots/compare.png" width="520" alt="A harbour before and after editing, under one divider">

<details>
<summary><b>What if somebody may not see a picture?</b> Then it is left out.</summary>

<br>

Pictures of a hidden folder, of another group or of a course the reader cannot enter are not shown. A code that does not work shows
nothing to learners, and tells teachers what is wrong. E-mails and the Moodle App get plain pictures or a link.

</details>

### Install

1. Install the [Lumina Gallery](https://github.com/Fliega/moodle-mod_lumina) first. The filter does not work without it.
2. Upload the [ZIP](https://github.com/Fliega/moodle-filter_lumina/releases) under *Site administration > Plugins > Install plugins*
   (Moodle 4.5 to 5.3).
3. Switch it on under *Site administration > Plugins > Filters > Manage filters*.

The third plugin of the family, the [Lumina Course Format](https://github.com/Fliega/moodle-format_lumina), gives the course page a
banner and picture cards. It works with or without this one.

## Quality

<details>
<summary>30 unit tests on two databases, browser tests in Chrome and Firefox. Not tried on Safari, real phones or in the Moodle App.</summary>

<br>

| What | How much (version 1.0.1; the rows marked * were measured with 1.0.0) |
|---|---|
| Unit tests | 30 tests with 81 checks, Moodle 4.5 and 5.3, each on PostgreSQL and MariaDB |
| Browser tests | 3 scenarios with 48 steps in Chrome on Moodle 4.5 and 5.3, with accessibility checks; in Firefox with an earlier version |
| Accessibility * | Automatic WCAG 2.2 AA checks of a lesson with a gallery, within the browser tests |
| Trial * | Lesson with six codes, on Moodle 4.5, 5.0 and 5.3 |
| Appearance * | Looked at from 390 to 1920 pixels wide, in light and dark mode, and with the Classic theme of Moodle 4.5 |

Not tested: Safari, real phones and tablets, the Moodle App, and a screen reader used by a person. The
[test plan](docs/TEST_PLAN.md) has the cases for a trial on your own site.

</details>

---

[Reference](docs/reference.md) | [Changes](CHANGELOG.md) | [Upgrading](UPGRADING.md) | [Help](SUPPORT.md) | [Security](SECURITY.md) | [Contribute](CONTRIBUTING.md) | [GPL v3 or later](LICENSE), by [Fliega](http://fliega.com), no warranty
