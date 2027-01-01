# Test plan

Tester: ______  Date: ______  Plugin version: ______  Moodle: ______  PHP: ______  Database: ______  Browser: ______

Copy this file before you tick anything. The numbers of the cases stay the same; new cases get new numbers.

## Setup

- A test site with Moodle 4.5 to 5.3 on PostgreSQL, MariaDB or MySQL, debugging at level DEVELOPER.
- The [Lumina Gallery](https://github.com/Fliega/moodle-mod_lumina), and a course made with its script `real_course.php`.
- *Manage filters*: *Lumina* is *On*.

## Test data

| What | How to make it |
| --- | --- |
| Folder | Five photos named `b 2.jpg`, `b 10.jpg` and so on, a text file, an SVG file |
| Page "Lesson" | One code of each kind from the README, with the numbers of your folder and gallery |
| Forum | One post with a code |
| Hidden folder | Two photos |

## Automatic tests

```bash
vendor/bin/phpunit --testsuite filter_lumina_testsuite
php admin/tool/behat/cli/run.php --tags=@filter_lumina
```

## Short round (about 15 minutes)

- [ ] TP-01 Three photos between `[lumina]` and `[/lumina]` in a page: a wall. A click opens the large view. *Automatic: embed.feature*
- [ ] TP-02 The same with `layout="coverflow"`: arrows, touch and arrow keys move the row.
- [ ] TP-03 Two photos with `layout="compare"`: the first one is "before".
- [ ] TP-04 `[lumina folder="..."]`: the photos of the folder in the order of their names, without text file and SVG.
      *Automatic: test_folder*
- [ ] TP-05 Copy the code from a gallery (*Show these pictures in a text*) into a page. The pictures appear.
- [ ] TP-06 A code between `<code>` and `</code>`: stays as it is.
- [ ] TP-07 Lesson at 390 pixels: nothing is cut off.

## Codes

- [ ] TP-20 Typographic quotation marks, as some editors write them: the code works. *Automatic: test_attributes*
- [ ] TP-21 `limit="3"`, `sort="likes"`, `tag="night"`. *Automatic: test_gallery*
- [ ] TP-22 Number of a folder that does not exist: a teacher sees a hint, a learner nothing. *Automatic: embed.feature*
- [ ] TP-23 21 codes in one text: the last one is not shown. *Automatic: test_too_many*
- [ ] TP-24 A code in the name of an activity stays as it is, also with *Apply to: Content and headings*.
- [ ] TP-25 Several galleries on one page: the large view of each goes only through its own pictures. *Automatic:
      embed.feature*
- [ ] TP-26 Restore or copy the course: the codes in the copy show the copied folder and gallery.
- [ ] TP-43 Ten codes on one page: each opens its own large view. *Automatic: test_many*
- [ ] TP-42 A picture of 1600 pixels, 300 pixels wide in the text, between the codes: the large view fills the window. *Automatic for the data: test_inline*

## Access

- [ ] TP-30 Hidden folder: teachers see its photos in the page, learners do not. *Automatic: test_folder_access*
- [ ] TP-31 Gallery with separate groups: two learners of different groups see different pictures in the same page.
      *Automatic: embed.feature, test_readers*
- [ ] TP-32 Picture that waits for approval: not in the page, not even for its author's classmates in the page source.
      *Automatic: test_readers*
- [ ] TP-33 Number of a gallery in a course in which the reader is not enrolled: no pictures. *Automatic: test_readers*
- [ ] TP-34 Text with a code on the front page of the site, for a gallery on the front page: visible for logged in people.
- [ ] TP-35 Image with the address `javascript:alert(1)` between the codes: left out. *Automatic: test_inline*
- [ ] TP-36 Page source of a lesson with a picture of a blind exhibition: neither author nor camera. *Automatic: test_blind*

## Other places

- [ ] TP-40 Forum post by e-mail: plain pictures or a link, no code. *Automatic: test_plain*
- [ ] TP-41 Moodle App: the same.

## Real test

A page with six codes in a course made with `real_course.php`. It counts as passed if the page opens in less than two seconds
for learners, without a message of PHP or an error in the browser console.

## Tracing a bug

- *Site administration > Development > Debugging*: level DEVELOPER, messages displayed. Reload the page and look at its foot.
- Browser console and network tab. Web services answer with a text even if they fail.
- Nothing is replaced: is the filter on for the site, the course and the activity? Filters do not run in names.
- The code is visible with its brackets: the editor has put formatting inside of the brackets. Paste it again without formatting.
- Old pictures: *Purge all caches*.

A bug report needs the versions of plugin, Moodle, PHP and database, the browser, the role, the steps, and what you expected.
