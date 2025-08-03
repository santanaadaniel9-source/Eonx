<?php

return [
    'command' => 'help',
    'description' => 'Muestra la lista de comandos disponibles',
    'usage' => '/help',
    'permission' => 'commands.help',
    'execute' => function($bot, $message) {
        $chatId = $message['chat']['id'];
        $messageId = $message['message_id'];
        $userId = $message['from']['id'];
        $username = $message['from']['username'] ?? $message['from']['first_name'];
        $config = $bot->getConfig();
        
        // Obtener el gestor de idiomas
        $lang = $bot->getLanguageManager();
        
        // Construir el mensaje usando textos del JSON
        $helpText = $lang->get('commands.help.title', [], $userId) . "\n\n";
        $helpText .= $lang->get('commands.help.available_commands', [], $userId) . "\n\n";
        
        // Lista de comandos usando traducciones
        $commands = $lang->get('commands.help.commands_list', [], $userId);
        foreach ($commands as $command => $description) {
            $helpText .= "<b>$command</b> - $description\n";
        }
        
        $helpText .= "\n" . $lang->get('commands.help.technical_info', [], $userId) . "\n";
        $techDetails = $lang->get('commands.help.tech_details', ['version' => $config['bot_settings']['version']], $userId);
        $helpText .= $techDetails . "\n\n";
        
        $helpText .= $lang->get('commands.help.prefixes_title', [], $userId) . "\n";
        $prefixes = implode(', ', $config['command_prefixes']);
        $helpText .= $lang->get('commands.help.prefixes_description', ['prefixes' => $prefixes], $userId) . "\n";
        $helpText .= $lang->get('commands.help.prefixes_example', [], $userId) . "\n\n";
        
        $helpText .= $lang->get('commands.help.how_to_create', [], $userId) . "\n";
        $creationSteps = $lang->get('commands.help.creation_steps', [], $userId);
        $helpText .= $creationSteps . "\n\n";
        
        $helpText .= $lang->get('commands.help.need_help', [], $userId) . "\n";
        $helpText .= $lang->get('commands.help.help_footer', [], $userId);
        
        // Teclado simple
        $keyboard = [
            'inline_keyboard' => [
                [
                    ['text' => '🎯 Ejecutar Example', 'callback_data' => 'run_example'],
                    ['text' => '🔄 Reiniciar Bot', 'callback_data' => 'restart_bot']
                ],
                [
                    ['text' => '🔧 Info Técnica', 'callback_data' => 'tech_info']
                ]
            ]
        ];
        
        $bot->sendMessage($chatId, $helpText, $keyboard, $messageId);
    }
];
