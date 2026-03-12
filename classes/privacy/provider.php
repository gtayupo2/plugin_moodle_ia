<?php
namespace block_ai_chat\privacy;

defined('MOODLE_INTERNAL') || die();

use core_privacy\local\metadata\collection;
use core_privacy\local\metadata\provider as metadata_provider;
use core_privacy\local\request\plugin\provider as plugin_provider;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\writer;
use core_privacy\local\request\helper;

class provider implements metadata_provider, plugin_provider {

    /**
     * Describe la información almacenada por el plugin.
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table('block_ai_chat_history', [
            'userid' => 'privacy:metadata:block_ai_chat_history:userid',
            'courseid' => 'privacy:metadata:block_ai_chat_history:courseid',
            'message' => 'privacy:metadata:block_ai_chat_history:message',
            'response' => 'privacy:metadata:block_ai_chat_history:response',
            'timestamp' => 'privacy:metadata:block_ai_chat_history:timestamp'
        ], 'privacy:metadata:block_ai_chat_history');

        $collection->add_database_table('block_ai_chat_progress', [
            'userid' => 'privacy:metadata:block_ai_chat_progress:userid',
            'courseid' => 'privacy:metadata:block_ai_chat_progress:courseid',
            'progress' => 'privacy:metadata:block_ai_chat_progress:progress'
        ], 'privacy:metadata:block_ai_chat_progress');

        return $collection;
    }

    /**
     * Devuelve los contextos que contienen datos del usuario.
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $contextlist = new contextlist();
        $sql = "SELECT ctx.id
                  FROM {block_ai_chat_history} h
                  JOIN {context} ctx ON ctx.id = h.contextid
                 WHERE h.userid = ?";
        $contextlist->add_from_sql($sql, [$userid]);
        return $contextlist;
    }

    /**
     * Exporta los datos personales del usuario.
     */
    public static function export_user_data(approved_contextlist $contextlist) {
        global $DB;
        foreach ($contextlist->get_contexts() as $context) {
            $records = $DB->get_records('block_ai_chat_history', [
                'userid' => $contextlist->get_user()->id,
                'contextid' => $context->id
            ]);

            $data = [];
            foreach ($records as $record) {
                $data[] = [
                    'message' => $record->message,
                    'response' => $record->response,
                    'timestamp' => userdate($record->timestamp)
                ];
            }

            writer::with_context($context)->export_data([], (object)['history' => $data]);
        }
    }

    /**
     * Elimina todos los datos de usuario en todos los contextos.
     */
    public static function delete_data_for_all_users_in_context(\context $context) {
        global $DB;
        $DB->delete_records('block_ai_chat_history', ['contextid' => $context->id]);
        $DB->delete_records('block_ai_chat_progress', ['contextid' => $context->id]);
    }

    /**
     * Elimina los datos de un usuario en todos los contextos aprobados.
     */
    public static function delete_data_for_user(approved_contextlist $contextlist) {
        global $DB;
        foreach ($contextlist->get_contexts() as $context) {
            $DB->delete_records('block_ai_chat_history', [
                'userid' => $contextlist->get_user()->id,
                'contextid' => $context->id
            ]);
            $DB->delete_records('block_ai_chat_progress', [
                'userid' => $contextlist->get_user()->id,
                'contextid' => $context->id
            ]);
        }
    }
}