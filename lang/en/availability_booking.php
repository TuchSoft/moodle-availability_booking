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

/**
 * Language strings.
 *
 * @package availability_booking
 * @copyright 2014 The Open University
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['cachedef_previous_cache'] = 'Previous scheduler dependency information';
$string['description'] = 'Require students to book a slot in a scheduler';
$string['error_selectcmid'] = 'You must select an activity for the completion condition.';
$string['label_cm'] = 'Scheduler';
$string['missing'] = '(Missing scheduler)';
$string['option_previous'] = '*Previous scheduler';
$string['pluginname'] = 'Restriction by scheduler booking';
$string['requires_booking'] = 'You have an appointment booked in <strong>{$a->name}</strong>';
$string['requires_towait'] = 'It\'s time for your appointment in <strong>{$a->name}</strong> (<span class="availability_booking_time">{$a->time}</span> to go)';
$string['requires_missing'] = 'You have an appointment booked in a scheduler that does not exist at the moment, please contact an admin or teacher!';

$string['requires_previous_booking'] = 'You have an appointment booked in <strong>previous scheduler</strong>';
$string['requires_previous_towait'] = 'It\'s time for your appointment in <strong>previous scheduler</strong>';

$string['title'] = 'Scheudler booking';
$string['privacy:metadata'] = 'The Restriction by scheduler booking plugin does not store any personal data.';

$string['student_must_text'] = 'The user must book an appointment in ';
$string['grace_period_text'] = ', a grace period of ';
$string['grace_period_text2'] = ' minutes will be granted.';

