<?php

const booking_cannotjoin_missing_scheduler = 'cannotjoin_missing_scheduler';
const booking_cannotjoin_missing_appointment = 'cannotjoin_missing_appointment';
const booking_cannotjoin_too_early_or_too_late = 'cannotjoin_too_early_or_too_late';
const booking_canjoin = 'canjoin';

function availability_booking_get_scheulderid($scheduler_cmid, $modinfo = null) {
    global $DB;
    if (!$modinfo) {
        $cm = get_coursemodule_from_id('scheduler', $scheduler_cmid);
        $scheduler = $DB->get_record('scheduler', array('id'=>$cm->instance));
        $schedulerid = $scheduler ? $scheduler->id : null;
    } else {
        $scheduler = $modinfo->cms[$scheduler_cmid];
        $schedulerid = $scheduler ? $scheduler->instance : null;
    }

    return $schedulerid;
}
/**
* Check if a user can be redirected to the room
*/
function availability_booking_can_join($scheduler_cmid, $userid, $gracetime = 0, $modinfo = null): string {
global $DB, $USER;

$schedulerid = availability_booking_get_scheulderid($scheduler_cmid, $modinfo);

if (!$schedulerid) {
    return booking_cannotjoin_missing_scheduler;
}


$query = "SELECT sa.*, ss.* FROM {scheduler_appointment} sa INNER JOIN {scheduler_slots} ss ON sa.slotid = ss.id WHERE sa.studentid = ? AND ss.schedulerid = ?";
$appointments = $DB->get_records_sql($query, [$userid, $scheduler->id]);

if (!$appointments) {
    return booking_cannotjoin_missing_appointment;
}

$user = $USER->id == $userid ? $USER : $DB->get_record('user', ['id' => $userid]);

foreach ($appointments as $ap) {
    $now = (new DateTime('now', core_date::get_user_timezone_object($user)))->getTimestamp();
    $start = (new DateTime('@'.$ap->starttime, core_date::get_user_timezone_object($user)))->getTimestamp();
    $end = (new DateTime('@'.($ap->starttime + ($ap->duration * 60)), core_date::get_user_timezone_object($user)))->getTimestamp();


    if ($now+$gracetime > $start && $now < $end) {
        return booking_canjoin;
    }
}

return booking_cannotjoin_too_early_or_too_late;

}



function availability_booking_get_next_for_user($scheduler_cmid, $userid, $gracetime = 0, $modinfo = null) {
    global $DB, $USER;

    $schedulerid = availability_booking_get_scheulderid($scheduler_cmid, $modinfo);

    $query = "SELECT sa.*, ss.* FROM {scheduler_appointment} sa INNER JOIN {scheduler_slots} ss ON sa.slotid = ss.id WHERE sa.studentid = ? AND ss.schedulerid = ?";
    $appointments = $DB->get_records_sql($query, [$userid, $schedulerid]);

    $user = $USER->id == $userid ? $USER : $DB->get_record('user', ['id' => $userid]);

    $usertime = core_date::get_user_timezone_object($user);
    $now = (new DateTime('now', $usertime))->getTimestamp();

    $next_time_remaining = PHP_INT_MAX; // Inizializza con un valore molto grande

    foreach ($appointments as $ap) {
        $start = (new DateTime('@' . $ap->starttime, $usertime))->getTimestamp();
        $time_remaining = $start - $now;

        // Considera solo appuntamenti futuri
        if ($time_remaining > 0 && $time_remaining < $next_time_remaining) {
            $next_time_remaining = $time_remaining;
        }
    }

    // Se nessun appuntamento futuro è stato trovato, restituisci -1
    return $next_time_remaining === PHP_INT_MAX ? -1 : $next_time_remaining;
}