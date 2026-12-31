# This file is part of Moodle - https://moodle.org/
#
# @copyright  2026 Fliega {@link http://fliega.com}
# @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later

@filter @filter_lumina
Feature: Pictures of a text become a gallery
  In order to look at pictures while I read
  As a learner
  I need to see galleries inside of pages

  Background:
    Given the "lumina" filter is "on"
    And the following "users" exist:
      | username | firstname | lastname  | email               |
      | ann      | Ann       | Mensah    | ann@example.com     |
      | ben      | Ben       | Tanaka    | ben@example.com     |
    And the following "courses" exist:
      | fullname    | shortname |
      | Photography | PHOTO     |
    And the following "course enrolments" exist:
      | user | course | role    |
      | ann  | PHOTO  | student |
      | ben  | PHOTO  | student |

  @javascript @accessibility
  Scenario: Pictures between the codes open in the large view
    Given the following "activities" exist:
      | activity | course | name   | content                                                                                                                      |
      | page     | PHOTO  | Lesson | <p>[lumina layout="masonry"]</p><p><img src="../../pix/moodlelogo.png" alt="First"><img src="../../pix/moodlelogo.png?second" alt="Second"></p><p>[/lumina]</p> |
    When I am on the "Lesson" "page activity" page logged in as "ann"
    Then I should see "2" Lumina pictures
    And I should not see "[lumina"
    And the page should meet accessibility standards
    And I click on ".lumina-tile a" "css_element"
    And I should see "First" in the ".lumina-lightbox" "css_element"
    And I click on "Next picture" "button" in the ".lumina-lightbox" "css_element"
    And I should see "Second" in the ".lumina-lightbox" "css_element"
    And I press the escape key
    And ".lumina-lightbox" "css_element" should not be visible

  @javascript
  Scenario: A code for a folder that does not exist shows nothing to learners
    Given the following "activities" exist:
      | activity | course | name   | content                                     |
      | page     | PHOTO  | Lesson | <p>Before [lumina folder="987654"] after</p> |
    When I am on the "Lesson" "page activity" page logged in as "ann"
    Then I should see "Before"
    And I should see "after"
    And I should not see "[lumina"
    And ".lumina-embed" "css_element" should not exist
