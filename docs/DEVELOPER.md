# Developer guide

The filter replaces `[lumina ...]` in formatted text with a gallery. It finds the codes and collects the pictures. Drawing them is
the work of `mod_lumina\output\embed` in the [Lumina Gallery](https://github.com/Fliega/moodle-mod_lumina).

## Where things are

| Path | What is in it |
| --- | --- |
| `classes/text_filter.php` | Entry point for Moodle: limits, hints for teachers, plain output for e-mails and the app |
| `classes/local/shortcodes.php` | Finds codes in HTML and reads their attributes |
| `classes/local/datasource.php` | Pictures of a gallery, of a folder or between the codes, with the checks who may see them |
| `db/caches.php` | `sizes`: width and height of files in folders, by content hash |

## From code to gallery

1. `text_filter::filter()` returns at once if the text has no `[lumina`. Most texts end here.
2. `shortcodes::replace()` walks through the text. It steps over tags, comments, `<pre>` and `<code>`, so a code inside of an
   attribute stays as it is. An opening code without an end counts as a code of its own.
3. `datasource::embed()` picks the source by attribute: `activity`, `folder`, or the text between the codes.
4. `text_filter::render()` draws the result. If there is nothing to show, teachers get a hint and everybody else gets nothing.

The editor turns quotation marks into entities or typographic ones. `shortcodes::attributes()` accepts all of them.

## Access

Filtered text can be stored, but this filter runs for each reader. For a gallery or folder, `datasource` checks in this order:
the activity exists and is of the expected type, the reader can enter its course, the activity is visible to them, and they hold
the right to view it. The site home has no enrolled people and is therefore allowed without the second check.

A teacher learns that a number does not work, but not why. Otherwise the hint would tell which activities exist in other courses.

## Addresses of pictures

Pictures between the codes come from the text, so their addresses are checked again: `http`, `https` and addresses without a
scheme are used, anything else is left out.

## Backup

The numbers in the codes change when a course is copied. The gallery does this in `mod_lumina\local\embed_decode_rule`, because
filters have no part in backups.

## Testing

```bash
vendor/bin/phpunit --testsuite filter_lumina_testsuite
php admin/tool/behat/cli/run.php --tags=@filter_lumina
```

The [test plan](TEST_PLAN.md) has the cases to try by hand.

## Traps

- `filter_stage_string()` returns the text without a change. With *Apply to: Content and headings*, a gallery would otherwise end up in the
  name of a course.
- The patterns in `shortcodes` use possessive quantifiers. Without them, a long text full of brackets reaches the limit of PCRE and
  comes back empty.
