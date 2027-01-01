# Lumina Filter: reference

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

![Before and after under one divider](screenshots/compare.png)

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
| Release | 1.0.1 (stable) |
| Dependencies | [Lumina Gallery](https://github.com/Fliega/moodle-mod_lumina) (`mod_lumina`) 1.0.1 or later |

## Security and privacy

- Readers see only what they may open themselves. Pictures of a hidden folder, of another group or from a course they cannot
  enter are left out.
- A code that does not work shows nothing to learners. Teachers see what is wrong.
- The plugin stores no personal data and sends nothing to other servers.

## Known limitations

- Up to 20 codes in one text and 60 pictures for each code.
- Folders and galleries have to be in the same course as the text, or in a course the reader can enter.
- E-mails and the Moodle App have no scripts. They show the plain pictures or a link.
