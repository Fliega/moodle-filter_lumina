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

namespace filter_lumina;

use filter_lumina\local\datasource;
use filter_lumina\local\shortcodes;
use mod_lumina\output\embed;

/**
 * Turns [lumina] codes in texts into picture walls, flows and comparisons.
 *
 * @package    filter_lumina
 * @copyright  2026 Fliega {@link http://fliega.com}
 * @author     Fliega
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class text_filter extends \core_filters\text_filter {
    /** @var int Codes per text. Each one can load many pictures */
    private const MAX_PER_TEXT = 20;

    /**
     * Names of courses, activities and sections stay as they are: a picture wall has no place in a heading.
     *
     * @param string $text
     * @param array $options
     * @return string
     */
    public function filter_stage_string(string $text, array $options): string {
        return $text;
    }

    /**
     * Replaces the codes of a text.
     *
     * @param string $text
     * @param array $options
     * @return string
     */
    public function filter($text, array $options = []) {
        if (!is_string($text) || stripos($text, '[lumina') === false) {
            return $text;
        }
        $count = 0;
        return shortcodes::replace($text, function (array $attributes, ?string $body) use (&$count): string {
            return ++$count <= self::MAX_PER_TEXT ? $this->render($attributes, $body) : $this->hint('toomany');
        });
    }

    /**
     * HTML for one code.
     *
     * @param array $attributes
     * @param string|null $body Text between the opening and the closing code
     * @return string
     */
    private function render(array $attributes, ?string $body): string {
        global $PAGE;
        $source = new datasource($attributes, $body);
        if (!$this->is_interactive()) {
            return $source->plain();
        }
        $embed = $source->embed();
        if (!$embed) {
            return $this->hint($source->problem());
        }
        return $PAGE->get_renderer('mod_lumina')->render($embed);
    }

    /**
     * Whether the text goes to a browser page with scripts and styles. E-mails and the mobile app have neither.
     *
     * @return bool
     */
    protected function is_interactive(): bool {
        return !(defined('WS_SERVER') && WS_SERVER) && (!CLI_SCRIPT || PHPUNIT_TEST);
    }

    /**
     * Tells people who can correct the text what is wrong. Everybody else sees nothing.
     *
     * @param string $problem Key of a text
     * @return string
     */
    private function hint(string $problem): string {
        $context = $this->context instanceof \core\context ? $this->context : \core\context\system::instance();
        if (!has_capability('moodle/course:manageactivities', $context)) {
            return '';
        }
        return \core\output\html_writer::div(get_string('problem_' . $problem, 'filter_lumina'), 'alert alert-warning');
    }
}
