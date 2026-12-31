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

/**
 * Finds [lumina] codes in HTML.
 *
 * Codes inside of tags and in examples of code stay untouched. HTML put into an attribute could end it, and guides want to
 * show the codes themselves.
 *
 * @package    filter_lumina
 * @copyright  2026 Fliega {@link http://fliega.com}
 * @author     Fliega
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class shortcodes {
    /** @var string Start of a tag up to its end. Attributes may contain ">" */
    private const REST_OF_TAG = '(?:[^>"\']++|"[^"]*+"|\'[^\']*+\')*+>';

    /** @var string[] Attributes with a meaning */
    private const ATTRIBUTES = ['layout', 'activity', 'folder', 'sort', 'limit', 'tag', 'title'];

    /**
     * Replaces every code.
     *
     * @param string $html
     * @param callable $render Gets the attributes and the text between the codes, or null, and returns HTML
     * @return string The text as it was if it is too long to be searched
     */
    public static function replace(string $html, callable $render): string {
        $tag = self::REST_OF_TAG;
        $pattern = '~'
            // Editors put a paragraph around the codes. It goes away with them, if it holds nothing else.
            . "(?<open><p\\b$tag\\s*+)?"
            . '\[lumina(?<attributes>(?:\s[^\]<]*+)?)\]'
            . '(?:(?<body>[^\[]*+(?:\[(?!/?lumina\b)[^\[]*+)*+)\[/lumina\])?'
            . '(?(open)\s*</p>)'
            // What is matched below is skipped.
            . '|<(?<skip>pre|code|script|style|textarea)\b.*?</\k<skip>>(*SKIP)(*FAIL)'
            . "|<[a-z/!]$tag(*SKIP)(*FAIL)"
            . '~is';
        $result = preg_replace_callback($pattern, static function (array $found) use ($render): string {
            return $render(self::attributes($found['attributes']), $found['body']);
        }, $html, -1, $count, PREG_UNMATCHED_AS_NULL);
        return $result ?? $html;
    }

    /**
     * Reads attributes. Editors change quotation marks, so all common kinds are understood.
     *
     * @param string $text
     * @return string[] Only known ones
     */
    public static function attributes(string $text): array {
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5);
        $text = str_replace(["\u{201C}", "\u{201D}", "\u{201E}", "\u{AB}", "\u{BB}"], '"', str_replace("\u{A0}", ' ', $text));
        preg_match_all('/([a-z]+)\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s"\']+))/iu', $text, $found, PREG_SET_ORDER);
        $attributes = [];
        foreach ($found as $match) {
            $name = strtolower($match[1]);
            if (in_array($name, self::ATTRIBUTES, true)) {
                $attributes[$name] = trim(end($match));
            }
        }
        return $attributes;
    }
}
