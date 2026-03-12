<?php
defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'AI Chat Assistant';
$string['typemessage'] = 'Escribe tu pregunta...';
$string['send'] = 'Enviar';
$string['teachertools'] = 'Teacher Tools';

$string['privacy:metadata:block_ai_chat_history'] = 'Stores conversation history between user and AI assistant';
$string['privacy:metadata:block_ai_chat_history:userid'] = 'User ID';
$string['privacy:metadata:block_ai_chat_history:courseid'] = 'Course ID';
$string['privacy:metadata:block_ai_chat_history:message'] = 'User message';
$string['privacy:metadata:block_ai_chat_history:response'] = 'AI response';
$string['privacy:metadata:block_ai_chat_history:timestamp'] = 'Time of interaction';

$string['privacy:metadata:block_ai_chat_progress'] = 'Stores progress tracking for users';
$string['privacy:metadata:block_ai_chat_progress:userid'] = 'User ID';
$string['privacy:metadata:block_ai_chat_progress:courseid'] = 'Course ID';
$string['privacy:metadata:block_ai_chat_progress:progress'] = 'Progress data';

$string['geminiapikey'] = 'API Key IA';
$string['geminiapikey_desc'] = 'Introduce tu clave de API de la IA.';
$string['geminimodel'] = 'Model IA';
$string['geminimodel_desc'] = 'Modelo  a utilizar (ej. gpt-5.3-codex, gpt-5.3-chat-latest, Llama4 ).';


$string['apikeyIA'] = 'API Key IA';
$string['apikeyIA_desc'] = 'Introduce tu clave de API de la IA.';
$string['modelIA'] = 'Model IA';
$string['modelIA_desc'] = 'Modelo  a utilizar (ej. gpt-5.3-codex, gpt-5.3-chat-latest, Llama4 ).';


$string['allowguests'] = 'Allow guests';
$string['allowguests_desc'] = 'Allow guest users to use the chat assistant.';
$string['logging'] = 'Enable logging';
$string['logging_desc'] = 'Store chat interactions for analysis.';
$string['logging_retention_period'] = 'Log retention (days)';
$string['logging_retention_period_desc'] = 'How many days to keep logs (0 = forever)';
$string['allowteachertools'] = 'Enable teacher tools';
$string['allowteachertools_desc'] = 'Allow teachers to set instructions and restrictions.';

$string['moodleurl'] = 'Moodle API URL';
$string['moodleurl_desc'] = 'Ejemplo: https://moodlegpt.gconex.com';
$string['moodletoken'] = 'Moodle API Token';
$string['moodletoken_desc'] = 'Token del servicio web con permisos de lectura.';

$string['promptia'] = 'Moodle  Escriba el Prompt IA';
$string['promptia_desc'] = 'Moodle permite escribir el prompt IA al Usuario admin.';
