<?php
defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage(
        'blocksettingai_chat',
        get_string('pluginname', 'block_ai_chat')
    );

    if ($ADMIN->fulltree) {
        $settings->add(new admin_setting_configtext(
            'block_ai_chat/apikeyIA',
            get_string('apikeyIA', 'block_ai_chat'),
            get_string('apikeyIA_desc', 'block_ai_chat'),
            '',
            PARAM_TEXT
        ));

      /*  $settings->add(new admin_setting_configtext(
            'block_ai_chat/geminimodel',
            get_string('geminimodel', 'block_ai_chat'),
            get_string('geminimodel_desc', 'block_ai_chat'),
            'gemini-pro',
            PARAM_TEXT
        )); */
        $models = [
            'gpt-4o' => 'gpt-4o',
            'gpt-5.3-codex' => 'gpt-5.3-codex',
            'gpt-5.3-chat-latest' => 'gpt-5.3-chat-latest',
            'Llama4' => 'Llama4',
            'gemini/gemini-2.5-pro' => 'gemini/gemini-2.5-pro',
            'gemini/gemini-2.5-flash' => 'gemini/gemini-2.5-flash'
      ];

        $settings->add(new admin_setting_configselect(
       'block_ai_chat/modelIA',
       get_string('modelIA', 'block_ai_chat'),
       get_string('modelIA_desc', 'block_ai_chat'),
      'gpt-4o', // modelo por defecto
       $models
     ));

        $settings->add(new admin_setting_configtext(
            'block_ai_chat/moodleurl',
            get_string('moodleurl', 'block_ai_chat'),
            get_string('moodleurl_desc', 'block_ai_chat'),
            $CFG->wwwroot,
            PARAM_URL
        ));

        $settings->add(new admin_setting_configtextarea(
        'block_ai_chat/promptia',
        get_string('promptia', 'block_ai_chat'),
        get_string('promptia_desc', 'block_ai_chat'),
        'Ask me anything about Moodle...', // Valor predeterminado
        PARAM_TEXT
        ));


        $settings->add(new admin_setting_configtext(
            'block_ai_chat/moodletoken',
            get_string('moodletoken', 'block_ai_chat'),
            get_string('moodletoken_desc', 'block_ai_chat'),
            '',
            PARAM_TEXT
        ));
    }

    $ADMIN->add('blocksettings', $settings);
}