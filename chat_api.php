<?php
define('AJAX_SCRIPT', true); 
//require_once('../../config.php');
require_once(__DIR__.'/../../../config.php');
require_once(__DIR__.'/lib.php');
require_once(__DIR__.'/classes/model.php');

require_login();
require_sesskey();
//  agregado por  recomendacion ia
header('Content-Type: application/json');


$action   = required_param('action', PARAM_ALPHANUMEXT);
$courseid = required_param('courseid', PARAM_INT);
$contextid = required_param('contextid', PARAM_INT);

$context = context_course::instance($courseid);
require_capability('block/ai_chat:usechat', $context);

$model = new \block_ai_chat\model();

switch ($action) {

    case 'send_message':
        $message = required_param('message', PARAM_TEXT);

        // Historial + settings
        $history   = $model->get_user_history($USER->id, $courseid, 5);
        $settings  = $model->get_course_settings($courseid);

        // Contexto real del curso vía API Moodle
        $coursecontext = block_ai_chat_fetch_course_context($courseid, $USER->id);

        // Construir prompt restringido
        $prompt = block_ai_chat_build_prompt($message, $history, $settings, $coursecontext);

        // Llamada a Gemini
        $response = block_ai_chat_call_ai_service($prompt);

        // Guardar historial
        $model->save_message($USER->id, $courseid, $contextid, $message, $response);

        echo json_encode([
            'response' => $response
        ]);
        break;

    case 'save_settings':
        require_capability('block/ai_chat:managetools', $context);

        $instructions = required_param('instructions', PARAM_TEXT);
        $restrict = required_param('restrictmodule', PARAM_INT);

        $model->save_course_settings($courseid, $instructions, $restrict);
        echo json_encode(['status' => 'ok']);
        break;

    default:
        echo json_encode(['error' => 'Invalid action']);
        break;
}

exit;
