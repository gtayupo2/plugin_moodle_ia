<?php
namespace block_ai_chat;
defined('MOODLE_INTERNAL') || die();

class controller {
    public function render_block() {
        global $USER, $COURSE, $PAGE;

        $context = \context_course::instance($COURSE->id);
        $is_teacher = has_capability('block/ai_chat:managetools', $context);

        $renderer = $PAGE->get_renderer('block_ai_chat');
        $model = new model();

        return $renderer->render_from_template('block_ai_chat/chat_ui', [
            'userid' => $USER->id,
            'courseid' => $COURSE->id,
            'contextid' => $context->id,
            'sesskey' => sesskey(),
            'is_teacher' => $is_teacher,
            'history' => $model->get_user_history($USER->id, $COURSE->id),
            'api_endpoint' => (new \moodle_url('/blocks/ai_chat/chat_api.php'))->out(false),
            'uniqid' => uniqid()
        ]);
    }
}