<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace filter_lumina\local;

use mod_lumina\local\gallery;
use mod_lumina\output\embed;

/**
 * Pictures for one code: from the text itself, from a folder or from a gallery.
 *
 * Folders and galleries show only what the reader could open there as well.
 *
 * @package    filter_lumina
 * @copyright  2026 Fliega {@link http://fliega.com}
 * @author     Fliega
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class datasource {
    /** @var int Most pictures of one code */
    private const MAX_PICTURES = 60;
    /** @var string[] Types of pictures in folders. SVG files can hold scripts */
    private const MIMETYPES = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/avif'];

    /** @var string Why there is nothing to show */
    private string $problem = 'empty';

    /**
     * Reads one code.
     *
     * @param array $attributes
     * @param string|null $body
     */
    public function __construct(
        /** @var array Attributes of the code */
        private readonly array $attributes,
        /** @var string|null HTML between the opening and the closing code */
        private readonly ?string $body,
    ) {
    }

    /**
     * Key of the text that says why there is nothing to show.
     *
     * @return string
     */
    public function problem(): string {
        return $this->problem;
    }

    /**
     * The pictures, ready to be shown.
     *
     * @return embed|null Null if there is nothing, or nothing that this person may see
     */
    public function embed(): ?embed {
        $layout = strtolower($this->attributes['layout'] ?? '');
        $layout = in_array($layout, embed::LAYOUTS, true) ? $layout : embed::MASONRY;
        $embed = match ($this->source()) {
            'activity' => $this->from_gallery($layout),
            'folder' => $this->from_pictures($this->folder_pictures(), $layout),
            default => $this->from_pictures($this->inline_pictures(), $layout),
        };
        return $embed && !$embed->is_empty() ? $embed : null;
    }

    /**
     * What is shown without scripts and styles: the text as it was written, or a link to the activity.
     *
     * @return string
     */
    public function plain(): string {
        $source = $this->source();
        if ($source === '') {
            return (string) $this->body;
        }
        $cm = $this->activity($source === 'activity' ? 'lumina' : 'folder');
        return $cm ? \core\output\html_writer::link($cm->url, $cm->get_formatted_name()) : '';
    }

    /**
     * Where the pictures come from.
     *
     * @return string activity, folder or empty for the text itself
     */
    private function source(): string {
        return isset($this->attributes['activity']) ? 'activity' : (isset($this->attributes['folder']) ? 'folder' : '');
    }

    /**
     * Number of pictures that the author wants.
     *
     * @param int $default
     * @return int
     */
    private function limit(int $default): int {
        $limit = (int) ($this->attributes['limit'] ?? 0);
        return $limit > 0 ? min(self::MAX_PICTURES, $limit) : $default;
    }

    /**
     * Activity of the code, if the reader can open it.
     *
     * @param string $modname
     * @return \cm_info|null
     */
    private function activity(string $modname): ?\cm_info {
        global $DB;
        $this->problem = $modname === 'lumina' ? 'activity' : 'folder';
        $cmid = (int) $this->attributes[$this->problem];
        // The course module can be gone: codes stay in texts when an activity is deleted.
        $record = $cmid > 0 ? get_coursemodule_from_id($modname, $cmid) : false;
        $course = $record ? $DB->get_record('course', ['id' => $record->course]) : false;
        // Everybody can enter the site home, but nobody is enrolled there.
        if (!$course || ((int) $course->id !== SITEID && !can_access_course($course, null, '', true))) {
            return null;
        }
        $cm = get_fast_modinfo($course)->cms[$cmid] ?? null;
        return $cm && $cm->uservisible && !$cm->deletioninprogress ? $cm : null;
    }

    /**
     * Pictures of a gallery.
     *
     * @param string $layout
     * @return embed|null
     */
    private function from_gallery(string $layout): ?embed {
        $cm = $this->activity('lumina');
        if (!$cm || !has_capability('mod/lumina:view', $cm->context)) {
            return null;
        }
        $this->problem = 'empty';
        return embed::from_gallery(gallery::from_cmid((int) $cm->id), $layout, [
            'sort' => strtolower($this->attributes['sort'] ?? 'newest'),
            'tag' => $this->attributes['tag'] ?? '',
            'limit' => $this->limit(12),
        ]);
    }

    /**
     * Pictures by their addresses.
     *
     * @param array $pictures
     * @param string $layout
     * @return embed
     */
    private function from_pictures(array $pictures, string $layout): embed {
        return embed::from_pictures($pictures, $layout, $this->attributes['title'] ?? '');
    }

    /**
     * Pictures in a folder.
     *
     * @return array
     */
    private function folder_pictures(): array {
        $cm = $this->activity('folder');
        if (!$cm || !has_capability('mod/folder:view', $cm->context)) {
            return [];
        }
        $this->problem = 'empty';
        $files = array_filter(
            get_file_storage()->get_area_files($cm->context->id, 'mod_folder', 'content', 0, 'filepath, filename', false),
            static fn(\stored_file $file): bool => in_array($file->get_mimetype(), self::MIMETYPES, true)
        );
        $this->sort($files);
        return array_map($this->folder_picture(...), array_slice(array_values($files), 0, $this->limit(self::MAX_PICTURES)));
    }

    /**
     * Puts files in the order of the code. Names are compared like in a list of files: 2 comes before 10.
     *
     * @param \stored_file[] $files
     */
    private function sort(array &$files): void {
        $sort = strtolower($this->attributes['sort'] ?? '');
        $path = static fn(\stored_file $file): string => $file->get_filepath() . $file->get_filename();
        usort($files, static fn(\stored_file $a, \stored_file $b): int => match ($sort) {
            'newest' => $b->get_timemodified() <=> $a->get_timemodified(),
            'oldest' => $a->get_timemodified() <=> $b->get_timemodified(),
            default => 0,
        } ?: strnatcasecmp($path($a), $path($b)));
    }

    /**
     * One picture of a folder.
     *
     * @param \stored_file $file
     * @return array
     */
    private function folder_picture(\stored_file $file): array {
        $url = \core\url::make_pluginfile_url(
            $file->get_contextid(),
            'mod_folder',
            'content',
            0,
            $file->get_filepath(),
            $file->get_filename()
        );
        $name = trim(preg_replace('/[_\s]+/u', ' ', pathinfo($file->get_filename(), PATHINFO_FILENAME)));
        [$width, $height] = $this->size($file);
        return ['url' => $url->out(false), 'alt' => $name, 'width' => $width, 'height' => $height];
    }

    /**
     * Width and height of a file.
     *
     * @param \stored_file $file
     * @return int[] Zeros if the file cannot be read
     */
    private function size(\stored_file $file): array {
        $cache = \core_cache\cache::make('filter_lumina', 'sizes');
        $size = $cache->get($file->get_contenthash());
        if (!is_array($size)) {
            $info = $file->get_imageinfo();
            $size = $info ? [(int) $info['width'], (int) $info['height']] : [0, 0];
            $cache->set($file->get_contenthash(), $size);
        }
        return $size;
    }

    /**
     * Pictures between the opening and the closing code.
     *
     * @return array
     */
    private function inline_pictures(): array {
        if (stripos((string) $this->body, '<img') === false) {
            return [];
        }
        $document = new \DOMDocument();
        $before = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="utf-8"?><div>' . $this->body . '</div>', LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($before);
        $pictures = [];
        foreach ($document->getElementsByTagName('img') as $image) {
            // Browsers ignore line breaks and tabs in an address, so they could hide a scheme.
            $url = trim(preg_replace('/[\x00-\x1F]+/', '', $image->getAttribute('src')));
            // Web addresses and relative ones. "javascript:", "data:" and the like have no place here.
            if ($url === '' || (preg_match('~^[^/?#]*:~', $url) && !preg_match('~^https?://~i', $url))) {
                continue;
            }
            $pictures[] = [
                'url' => $url,
                'alt' => trim($image->getAttribute('alt')),
                'caption' => $this->caption($image),
                'width' => (int) $image->getAttribute('width'),
                'height' => (int) $image->getAttribute('height'),
                'scaled' => true,
            ];
        }
        return array_slice($pictures, 0, $this->limit(self::MAX_PICTURES));
    }

    /**
     * Caption of a picture in the text.
     *
     * @param \DOMElement $image
     * @return string
     */
    private function caption(\DOMElement $image): string {
        for ($node = $image->parentNode; $node instanceof \DOMElement; $node = $node->parentNode) {
            if ($node->nodeName === 'figure') {
                $caption = $node->getElementsByTagName('figcaption')->item(0);
                return $caption ? trim(preg_replace('/\s+/u', ' ', $caption->textContent)) : '';
            }
        }
        return trim($image->getAttribute('title'));
    }
}
