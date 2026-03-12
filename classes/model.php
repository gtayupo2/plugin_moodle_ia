<?php
namespace block_ai_chat;
defined('MOODLE_INTERNAL') || die();

class model {
    public function get_user_history($userid, $courseid, $limit = 10) {
        global $DB;
        return $DB->get_records('block_ai_chat_history', ['userid'=>$userid,'courseid'=>$courseid], 'timestamp DESC', '*', 0, $limit);
    }

    public function save_message($userid, $courseid, $contextid, $message, $response) {
        global $DB;
        $record = (object)[
            'userid' => $userid,
            'courseid' => $courseid,
            'contextid' => $contextid,
            'message' => $message,
            'response' => $response,
            'timestamp' => time()
        ];
        $DB->insert_record('block_ai_chat_history', $record);
    }

    public function get_course_settings($courseid) {
        global $DB;
        return $DB->get_record('block_ai_chat_settings', ['courseid'=>$courseid]) ?: (object)[
            'instructions' => '',
            'restrictmodule' => 0
        ];
    }

    public function save_course_settings($courseid, $instructions, $restrictmodule) {
        global $DB;
        $record = $DB->get_record('block_ai_chat_settings', ['courseid'=>$courseid]);
        if ($record) {
            $record->instructions = $instructions;
            $record->restrictmodule = $restrictmodule;
            $DB->update_record('block_ai_chat_settings', $record);
        } else {
            $DB->insert_record('block_ai_chat_settings', (object)[
                'courseid' => $courseid,
                'instructions' => $instructions,
                'restrictmodule' => $restrictmodule
            ]);
        }
    }

    public function update_progress($userid, $courseid, $progress) {
        global $DB;
        $record = $DB->get_record('block_ai_chat_progress', ['userid'=>$userid,'courseid'=>$courseid]);
        if ($record) {
            $record->progress = json_encode($progress);
            $record->lastupdated = time();
            $DB->update_record('block_ai_chat_progress', $record);
        } else {
            $DB->insert_record('block_ai_chat_progress', (object)[
                'userid'=>$userid,
                'courseid'=>$courseid,
                'progress'=>json_encode($progress),
                'lastupdated'=>time()
            ]);
        }
    }

    public function get_progress($userid, $courseid) {
        global $DB;
        $record = $DB->get_record('block_ai_chat_progress', ['userid'=>$userid,'courseid'=>$courseid]);
        return $record ? json_decode($record->progress, true) : [];
    }
}