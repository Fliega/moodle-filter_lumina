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

use filter_lumina\local\shortcodes;

/**
 * Tests of the codes in texts.
 *
 * @package    filter_lumina
 * @copyright  2026 Fliega {@link http://fliega.com}
 * @author     Fliega
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \filter_lumina\text_filter
 * @covers \filter_lumina\local\shortcodes
 * @covers \filter_lumina\local\datasource
 * @covers \filter_lumina\privacy\provider
 */
final class text_filter_test extends \advanced_testcase {
    /** @var \stdClass Course */
    private \stdClass $course;
    /** @var \stdClass Learner */
    private \stdClass $student;
    /** @var \stdClass Teacher */
    private \stdClass $teacher;

    /**
     * A course with a learner, who uses the page.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        filter_set_global_state('lumina', TEXTFILTER_ON);
        $this->course = $this->getDataGenerator()->create_course();
        $this->student = $this->getDataGenerator()->create_and_enrol($this->course);
        $this->teacher = $this->getDataGenerator()->create_and_enrol($this->course, 'editingteacher');
        $this->setUser($this->student);
    }

    /**
     * Filters a text of the course.
     *
     * @param string $text
     * @return string
     */
    private function filter(string $text): string {
        return format_text($text, FORMAT_HTML, ['context' => \core\context\course::instance($this->course->id), 'noclean' => true]);
    }

    /**
     * Pictures of the only embed in a text.
     *
     * @param string $html
     * @return array
     */
    private function pictures(string $html): array {
        $this->assertSame(1, preg_match('/data-items="([^"]*)"/', $html, $found), $html);
        return json_decode(html_entity_decode($found[1], ENT_QUOTES), true);
    }

    /**
     * Ways to write attributes.
     *
     * @return array
     */
    public static function attribute_texts(): array {
        return [
            'quotes' => [' layout="masonry" limit="5"', ['layout' => 'masonry', 'limit' => '5']],
            'none' => [' activity=42', ['activity' => '42']],
            'single' => [" title='A B'", ['title' => 'A B']],
            'entities' => [' title=&quot;A &amp; B&quot;', ['title' => 'A & B']],
            'curly' => [" folder=\u{201C}18\u{201D}\u{A0}sort=\u{201E}newest\u{201C}", ['folder' => '18', 'sort' => 'newest']],
            'case and spaces' => [' LAYOUT = "Compare"', ['layout' => 'Compare']],
            'unknown' => [' onclick="alert(1)" cmid=3', []],
            'empty' => ['', []],
        ];
    }

    /**
     * Attributes are read in all common spellings.
     *
     * @dataProvider attribute_texts
     * @param string $text
     * @param array $expected
     */
    public function test_attributes(string $text, array $expected): void {
        $this->assertSame($expected, shortcodes::attributes($text));
    }

    /**
     * Texts with codes. X stands for each replaced code, followed by the text inside.
     *
     * @return array
     */
    public static function texts(): array {
        return [
            'alone' => ['<p>[lumina folder=1]</p>', 'X()'],
            'in a sentence' => ['<p>See [lumina folder=1] here</p>', '<p>See X() here</p>'],
            'block' => ['<p>[lumina]</p><p>a</p><p>[/lumina]</p>', 'X(</p><p>a</p><p>)'],
            'block in one paragraph' => ['<p class="x">[lumina]a[/lumina]</p>', 'X(a)'],
            'two' => ['[lumina folder=1] b [lumina]a[/lumina] [LUMINA folder=2]', 'X() b X(a) X()'],
            'brackets inside' => ['[lumina]a [b] c[/lumina]', 'X(a [b] c)'],
            'without end' => ['[lumina]a', 'X()a'],
            'other word' => ['[luminary] [ lumina]', '[luminary] [ lumina]'],
            'in code' => [
                '<pre>[lumina]</pre><code class="a">[lumina x=1]</code>',
                '<pre>[lumina]</pre><code class="a">[lumina x=1]</code>',
            ],
            'in an attribute' => ['<img alt="[lumina folder=1]"><a title=\'> [lumina]\'>b</a>',
                '<img alt="[lumina folder=1]"><a title=\'> [lumina]\'>b</a>'],
            'in a comment' => ['<!-- [lumina] -->', '<!-- [lumina] -->'],
        ];
    }

    /**
     * Codes are found where they are meant, and nowhere else.
     *
     * @dataProvider texts
     * @param string $text
     * @param string $expected
     */
    public function test_find(string $text, string $expected): void {
        $this->assertSame($expected, shortcodes::replace($text, fn(array $attributes, ?string $body): string => "X($body)"));
    }

    /**
     * A long text with many brackets stays fast and whole.
     */
    public function test_long_text(): void {
        $text = str_repeat('<p title="a > b">Some [text] with [/brackets] ', 20000);
        $start = microtime(true);
        $this->assertSame($text . 'X()', shortcodes::replace($text . '[lumina folder=1]', fn(): string => 'X()'));
        $this->assertLessThan(3, microtime(true) - $start);
    }

    /**
     * Pictures between the codes.
     */
    public function test_inline(): void {
        $html = $this->filter('<p>[lumina layout="masonry" title="Six &amp; more"]</p>'
            . '<p><img src="https://example.com/1.jpg?a=1&amp;b=2" '
            . 'alt="A &amp; &quot;B&quot;" width="300" height="200"></p><figure><img src="/x/2.jpg"><figcaption>Two <b>words</b>'
            . '</figcaption></figure><img src="javascript:alert(1)"><img src="java&#9;script:alert(1)">'
            . '<img src="data:image/png;base64,AA"><img src="">'
            . '<img src="pix/3.jpg?t=1:2"><p>[/lumina]</p>');
        $this->assertStringContainsString('lumina-embed', $html);
        $this->assertStringContainsString('aria-label="Six &amp; more"', $html);
        $pictures = $this->pictures($html);
        $this->assertSame(['https://example.com/1.jpg?a=1&b=2', '/x/2.jpg', 'pix/3.jpg?t=1:2'], array_column($pictures, 'full'));
        $this->assertSame(['A & "B"', 300], [$pictures[0]['alt'], $pictures[0]['width']]);
        // The measures in the text give the proportions. The file itself may be larger.
        $this->assertFalse($pictures[0]['measured']);
        $this->assertSame('Two words', $pictures[1]['caption']);
        $this->assertStringNotContainsString('script:', $html);
        $two = '<img src="/1.jpg" alt="Old"><img src="/2.jpg" alt="New">';
        $pictures = $this->pictures($this->filter("[lumina layout=compare]{$two}[/lumina]"));
        $this->assertSame(['New', 'Old'], [$pictures[0]['alt'], $pictures[0]['before']['alt']]);
        // One measure alone gives no proportions.
        $two = '<img src="/1.jpg" alt="Old" width="800"><img src="/2.jpg" alt="New" width="800">';
        $after = $this->pictures($this->filter("[lumina layout=compare]{$two}[/lumina]"))[0];
        $this->assertSame([4, 3, false], [$after['width'], $after['height'], $after['measured']]);
    }

    /**
     * Creates a folder with files.
     *
     * @param array $settings
     * @return \stdClass
     */
    private function folder(array $settings = []): \stdClass {
        $folder = $this->getDataGenerator()->create_module('folder', $settings + ['course' => $this->course->id]);
        $picture = $this->getDataGenerator()->get_plugin_generator('mod_lumina')->picture();
        $files = ['b_10.jpg' => $picture, 'b_2.jpg' => $picture, 'notes.txt' => __FILE__, 'drawing.svg' => __FILE__];
        foreach ($files as $name => $path) {
            get_file_storage()->create_file_from_pathname([
                'contextid' => \core\context\module::instance($folder->cmid)->id,
                'component' => 'mod_folder',
                'filearea' => 'content',
                'itemid' => 0,
                'filepath' => '/',
                'filename' => $name,
                'timemodified' => $name === 'b_2.jpg' ? 100 : 200,
            ], $path);
        }
        return $folder;
    }

    /**
     * Pictures of a folder, in the order of their names. Other files stay out.
     */
    public function test_folder(): void {
        $folder = $this->folder();
        $pictures = $this->pictures($this->filter("[lumina folder=\"$folder->cmid\" layout=\"coverflow\"]"));
        $this->assertSame(['b 2', 'b 10'], array_column($pictures, 'alt'));
        $this->assertSame([120, 80], [$pictures[0]['width'], $pictures[0]['height']]);
        $this->assertStringContainsString('/mod_folder/content/0/b_2.jpg', $pictures[0]['full']);
        $pictures = $this->pictures($this->filter("[lumina folder=$folder->cmid sort=newest limit=1]"));
        $this->assertSame(['b 10'], array_column($pictures, 'alt'));
    }

    /**
     * Nothing of a folder leaves it for people who cannot open it.
     */
    public function test_folder_access(): void {
        $hidden = $this->folder(['visible' => 0]);
        $text = "<p>[lumina folder=\"$hidden->cmid\"]</p>";
        $this->assertSame('', trim(strip_tags($this->filter($text))));
        $this->assertStringNotContainsString('b_2', $this->filter($text));
        $this->setUser($this->teacher);
        $this->assertStringContainsString('b_2', $this->filter($text));
        // Another course.
        $other = $this->getDataGenerator()->create_course();
        $foreign = $this->folder(['course' => $other->id]);
        $html = $this->filter("[lumina folder=$foreign->cmid]");
        $this->assertStringNotContainsString('b_2', $html);
        $this->assertStringContainsString(get_string('problem_folder', 'filter_lumina'), $html);
        $this->setUser($this->student);
        $this->assertStringNotContainsString('alert', $this->filter("[lumina folder=$foreign->cmid]"));
    }

    /**
     * Pictures of a gallery follow the rules of the gallery.
     */
    public function test_gallery(): void {
        $generator = $this->getDataGenerator()->get_plugin_generator('mod_lumina');
        $gallery = $generator->create_instance(['course' => $this->course->id, 'name' => 'Wall & more']);
        $author = $this->getDataGenerator()->create_and_enrol($this->course);
        $record = ['luminaid' => $gallery->id, 'userid' => $author->id];
        $first = $generator->create_item($record + ['title' => 'First', 'tags' => 'sea']);
        $generator->create_item(['luminaid' => $gallery->id, 'userid' => $author->id, 'title' => 'Second']);
        $generator->create_item(['luminaid' => $gallery->id, 'userid' => $author->id, 'title' => 'Waiting', 'status' => 0]);
        $generator->create_reaction(['itemid' => $first->id, 'userid' => $this->student->id]);
        $titles = fn(string $more): array =>
            array_column($this->pictures($this->filter("[lumina activity=\"$gallery->cmid\" $more]")), 'title');
        $this->assertSame(['Second', 'First'], $titles(''));
        $this->assertSame(['First', 'Second'], $titles('sort="likes"'));
        $this->assertSame(['Second'], $titles('limit="1"'));
        $this->assertSame(['First'], $titles('tag="Sea"'));
        $role = \core\di::get(\moodle_database::class)->get_field('role', 'id', ['shortname' => 'student']);
        assign_capability('mod/lumina:view', CAP_PROHIBIT, $role, \core\context\module::instance($gallery->cmid)->id);
        $this->assertStringNotContainsString('First', $this->filter("[lumina activity=$gallery->cmid]"));
        // A folder is no gallery.
        $folder = $this->folder();
        $this->assertStringNotContainsString('lumina-embed', $this->filter("[lumina activity=$folder->cmid]"));
    }

    /**
     * Names stay as they are, and texts without codes are not touched.
     */
    public function test_untouched(): void {
        $context = \core\context\course::instance($this->course->id);
        set_config('filterall', 1);
        \filter_manager::reset_caches();
        $this->assertSame('A [lumina folder=1]', format_string('A [lumina folder=1]', true, ['context' => $context]));
        $filter = new text_filter($context, []);
        $this->assertSame('Plain', $filter->filter('Plain'));
        $this->assertNull($filter->filter(null));
    }

    /**
     * E-mails and the app get the plain pictures or a link.
     */
    public function test_plain(): void {
        $folder = $this->folder(['name' => 'A & B']);
        $filter = new class (\core\context\course::instance($this->course->id), []) extends text_filter {
            /**
             * No scripts here.
             *
             * @return bool
             */
            protected function is_interactive(): bool {
                return false;
            }
        };
        $this->assertSame('<img src="/1.jpg">', $filter->filter('<p>[lumina]<img src="/1.jpg">[/lumina]</p>'));
        $this->assertMatchesRegularExpression(
            '~^<a href="[^"]*/mod/folder/view.php\?id=' . $folder->cmid . '">A &amp; B</a>$~',
            $filter->filter("[lumina folder=$folder->cmid]")
        );
        $this->assertSame('', $filter->filter('[lumina folder=99999]'));
    }

    /**
     * Too many codes in one text.
     */
    public function test_too_many(): void {
        $this->setUser($this->teacher);
        $html = $this->filter(str_repeat('[lumina]<img src="/1.jpg">[/lumina]', 22));
        $this->assertSame(20, substr_count($html, 'data-items='));
        $this->assertSame(2, substr_count($html, get_string('problem_toomany', 'filter_lumina')));
        $this->assertTrue(get_string_manager()->string_exists(privacy\provider::get_reason(), 'filter_lumina'));
    }

    /**
     * The same page for different readers: each gets what the gallery itself would show, and nothing else is in the source.
     */
    public function test_readers(): void {
        $data = $this->getDataGenerator();
        $generator = $data->get_plugin_generator('mod_lumina');
        $gallery = $generator->create_instance([
            'course' => $this->course->id, 'groupmode' => SEPARATEGROUPS, 'requireapproval' => 1,
        ]);
        foreach (['Monday' => 1, 'Friday' => 1, 'Waiting' => 0] as $title => $status) {
            $people[$title] = $data->create_and_enrol($this->course);
            $group = $data->create_group(['courseid' => $this->course->id]);
            groups_add_member($group->id, $people[$title]->id);
            $generator->create_item([
                'luminaid' => $gallery->id, 'userid' => $people[$title]->id, 'title' => "$title p<0.05", 'status' => $status,
            ]);
        }
        $text = "<p>[lumina activity=\"$gallery->cmid\"]</p>";
        $this->setUser($people['Monday']);
        $html = $this->filter($text);
        $this->assertSame(['Monday p<0.05'], array_column($this->pictures($html), 'title'));
        foreach (['Friday', 'Waiting', fullname($people['Friday'])] as $secret) {
            $this->assertStringNotContainsString($secret, $html);
        }
        // Somebody in no group, somebody from outside, and a visitor see none of the three.
        $this->setUser($data->create_and_enrol($this->course));
        $this->assertStringNotContainsString('p&lt;0.05', $this->filter($text));
        foreach ([$data->create_user(), guest_user()] as $outsider) {
            $this->setUser($outsider);
            $this->assertSame('', trim($this->filter($text)));
        }
        $this->setUser($this->teacher);
        $this->assertCount(2, $this->pictures($this->filter($text)));
    }

    /**
     * A text does not tell who took the pictures of a blind exhibition.
     */
    public function test_blind(): void {
        $generator = $this->getDataGenerator()->get_plugin_generator('mod_lumina');
        $gallery = $generator->create_instance(['course' => $this->course->id, 'mode' => 'blind']);
        $author = $this->getDataGenerator()->create_and_enrol($this->course, 'student', ['lastname' => 'Brindlewood']);
        $generator->create_item(['luminaid' => $gallery->id, 'userid' => $author->id, 'exif' => ['camera' => 'Rolleiflex']]);
        $html = $this->filter("[lumina activity=$gallery->cmid sort=newest]");
        $this->assertCount(1, $this->pictures($html));
        $this->assertStringNotContainsString('Brindlewood', $html);
        $this->assertStringNotContainsString('Rolleiflex', $html);
    }

    /**
     * Many galleries on one page have different ids, and the cost of each does not grow with its pictures.
     */
    public function test_many(): void {
        global $DB;
        $generator = $this->getDataGenerator()->get_plugin_generator('mod_lumina');
        $text = '';
        foreach ([1, 12] as $pictures) {
            $gallery = $generator->create_instance(['course' => $this->course->id]);
            for ($i = 0; $i < $pictures; $i++) {
                $generator->create_item(['luminaid' => $gallery->id, 'userid' => $this->teacher->id]);
            }
            $code = "[lumina activity=$gallery->cmid]";
            $this->filter($code);
            $before = $DB->perf_get_reads();
            $this->filter($code);
            $reads[] = $DB->perf_get_reads() - $before;
            $text .= str_repeat("<p>$code</p>", 5);
        }
        $this->assertSame($reads[0], $reads[1]);
        $this->assertLessThan(15, $reads[1]);
        preg_match_all('/lumina-embed" id="([^"]+)"/', $this->filter($text), $found);
        $this->assertCount(10, array_unique($found[1]));
    }
}
