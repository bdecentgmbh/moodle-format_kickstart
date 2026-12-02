<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace format_kickstart;

/**
 * Hook callbacks for format_kickstart.
 *
 * @package    format_kickstart
 * @copyright  2026 bdecent gmbh <https://bdecent.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {
    /**
     * Tell site admins that Kickstart Pro needs to be updated, when it is too old for this format.
     *
     * Shown on site-level admin pages and in Kickstart courses, as a notification in the page content: HTML at
     * the top of the body would be hidden behind the fixed navbar of Boost.
     *
     * @param \core\hook\output\before_http_headers $hook
     */
    public static function before_http_headers(\core\hook\output\before_http_headers $hook): void {
        global $CFG, $PAGE;

        // This runs on every page: check the cheap conditions before loading the format library.
        if (during_initial_install() || isset($CFG->kickstart_pro) || !is_siteadmin()) {
            return;
        }
        // Course pages with the admin layout (course settings, backup, and adding a course in a category) do not count.
        $siteadminpage = $PAGE->pagelayout === 'admin' && $PAGE->context->contextlevel == CONTEXT_SYSTEM;
        if (!$siteadminpage && ($PAGE->course->format ?? '') !== 'kickstart') {
            return;
        }
        require_once($CFG->dirroot . '/course/format/kickstart/lib.php');
        if (!format_kickstart_pro_outdated()) {
            return;
        }
        \core\notification::warning(get_string('prooutdated', 'format_kickstart', FORMAT_KICKSTART_MIN_PRO_RELEASE));
    }
}
