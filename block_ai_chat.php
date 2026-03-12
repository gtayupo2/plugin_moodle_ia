<?php
defined('MOODLE_INTERNAL') || die();

class block_ai_chat extends block_base {

    public function init() {
        $this->title = get_string('pluginname', 'block_ai_chat');
    }

    public function get_content() {
        global $PAGE;

        if ($this->content !== null) {
            return $this->content;
        }

        // . Solo usuarios logueados y no invitados
        if (!isloggedin() || isguestuser()) {
            return null;
        }

        // . Solo dentro de cursos
        if ($PAGE->context->contextlevel != CONTEXT_COURSE) {
            return null;
        }

        require_once(__DIR__.'/classes/controller.php');
        $controller = new \block_ai_chat\controller();

        $this->content = new stdClass();
        $this->content->text = $controller->render_block();
        $this->content->footer = '';

        // . Cargar JS del widget flotante
        $this->page->requires->js_call_amd('block_ai_chat/widget', 'init');

        return $this->content;
    }

    public function has_config() {
        return true;
    }

    public function instance_allow_multiple() {
        return false;
    }

    public function applicable_formats() {
        return [
            'course-view' => true,
            'site-index' => false,
            'my' => false
        ];
    }

   public function hide_header() {
    return true;
}

public function html_attributes() {
    $attributes = parent::html_attributes();
    $attributes['class'] .= ' block-ai-chat-wrapper';
    return $attributes;
}

}
