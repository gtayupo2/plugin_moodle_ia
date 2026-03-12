
<?php
defined('MOODLE_INTERNAL') || die();


function block_ai_chat_call_ai_service($prompt) {
    global $CFG;

    $apikey = get_config('block_ai_chat', 'apikeyIA');
    $model  = get_config('block_ai_chat', 'modelIA') ?: 'gemini-3-flash-preview';
   // $prompt = get_config('block_ai_chat', 'promptia');


    if (empty($apikey)) {
        return "⚠️ Error: API Key no configurada.";
    }

     // ✅ NUEVA URL
    $url = "https://models.mygpt.com.ve/v1/chat/completions";
 
    /*
    $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=".$apikey;

    $data = json_encode([
        'contents' => [
            [
                'parts' => [
                    ['text' => $prompt]
                ]
            ]
        ]
    ]);  */

     $data = json_encode([
        "model" => $model,
        "messages" => [
            ["role" => "user", "content" => $prompt]
        ]
        
        
    ]);

    require_once($CFG->libdir.'/filelib.php');
    $curl = new curl();
    
     // ✅ Este es el método correcto en Moodle
    $curl->setHeader('Content-Type: application/json');
    // gregado curl
    $curl->setHeader('Authorization: Bearer ' . $apikey);


    $response = $curl->post($url, $data);    



    $json = json_decode($response, true);

    // ✅ DEVOLVER RESPUESTA REAL
    /*if (isset($json['candidates'][0]['content']['parts'][0]['text'])) {
        return $json['candidates'][0]['content']['parts'][0]['text'];
    }  */

     if (!empty($json['choices']) && 
    !empty($json['choices'][0]['message']['content'])) {
    $content = $json['choices'][0]['message']['content'];
    return $content;
    }



    // ✅ MOSTRAR ERROR SI FALLA
    return "⚠️ Error en Gemini: " . ($json['error']['message'] ?? 'No response');
} 

function block_ai_chat_moodle_api_call($function, $params = []) {
    global $CFG;
    $moodleurl = rtrim(get_config('block_ai_chat', 'moodleurl'), '/');
    $token = get_config('block_ai_chat', 'moodletoken');

    if (empty($moodleurl) || empty($token)) {
        return null;
    }

    $url = $moodleurl . '/webservice/rest/server.php';
    $params = array_merge($params, [
        'wstoken' => $token,
        'wsfunction' => $function,
        'moodlewsrestformat' => 'json'
    ]);

    require_once(__DIR__.'/../../lib/filelib.php');
    $curl = new curl();
    $response = $curl->post($url, $params);

    return json_decode($response, true);
}

function block_ai_chat_fetch_course_context($courseid, $userid) {
    // 1. Verificar cursos del usuario
    $courses = block_ai_chat_moodle_api_call('core_enrol_get_users_courses', [
        'userid' => $userid
    ]);

    $valid = false;
    if (is_array($courses)) {
        foreach ($courses as $c) {
            if ($c['id'] == $courseid) {
                $valid = true;
                $courseinfo = $c;
                break;
            }
        }
    }
    if (!$valid) {
        return ['error' => 'El usuario no está matriculado en este curso.'];
    }

    // 2. Obtener contenido real del curso
    $contents = block_ai_chat_moodle_api_call('core_course_get_contents', [
        'courseid' => $courseid
    ]);

    $modules = [];
    if (is_array($contents)) {
        foreach ($contents as $section) {
            if (!empty($section['modules'])) {
                foreach ($section['modules'] as $mod) {
                    $modules[] = $mod['name'] . ' (' . $mod['modname'] . ')';
                }
            }
        }
    }

    return [
        'course' => $courseinfo['fullname'] ?? '',
        'summary' => strip_tags($courseinfo['summary'] ?? ''),
        'modules' => $modules
    ];
}

function block_ai_chat_build_prompt($message, $history, $settings, $coursecontext) {
   /* $prompt = "Eres un asistente de Moodle. SOLO puedes responder con información del CONTEXTO. "
           . "Si no está en el CONTEXTO, di: 'No dispongo de esa información'.\n\n"; */
   
    $prompt = get_config('block_ai_chat', 'promptia');        

    if (isset($coursecontext['error'])) {
        $prompt .= "ERROR: {$coursecontext['error']}\n\n";
        return $prompt;
    }

    $prompt .= "CONTEXTO:\n";
    $prompt .= "Curso: {$coursecontext['course']}\n";
    $prompt .= "Descripción: {$coursecontext['summary']}\n";
    $prompt .= "Actividades:\n";
    foreach ($coursecontext['modules'] as $m) {
        $prompt .= "- {$m}\n";
    }

    $prompt .= "\nHistorial reciente:\n";
    foreach ($history as $h) {
        $prompt .= "Usuario: {$h->message}\n\n <br><br>";
        $prompt .= "Asistente: {$h->response}\n\n <br><br>";
    }

    $prompt .= "\nPregunta actual: {$message}\n\n";
    $prompt .= "Respuesta:";
    return $prompt;
}
