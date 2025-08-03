<?php

return [
    'command' => 'example',
    'description' => 'Comando de ejemplo que muestra cómo crear plugins',
    'usage' => '/example [texto opcional]',
    'permission' => 'commands.basic',
    'execute' => function($bot, $message) {
        $chatId = $message['chat']['id'];
        $messageId = $message['message_id'];
        $userId = $message['from']['id'];
        $text = $message['text'];
        $username = $message['from']['username'] ?? $message['from']['first_name'];
        
        // Obtener el gestor de idiomas
        $lang = $bot->getLanguageManager();
        
        // Extraer argumentos del comando
        $args = explode(' ', $text);
        array_shift($args); // Remover el comando
        $userText = implode(' ', $args);
        
        // Construir el mensaje usando las traducciones con idioma del usuario
        $responseText = $lang->get('commands.example.title', [], $userId) . "\n\n";
        $responseText .= $lang->get('commands.example.user_info', ['username' => $username], $userId) . "\n";
        $responseText .= $lang->get('commands.example.chat_id', ['chatId' => $chatId], $userId) . "\n";
        
        if (!empty($userText)) {
            $responseText .= $lang->get('commands.example.user_message', ['userText' => $userText], $userId) . "\n";
        } else {
            $responseText .= $lang->get('commands.example.no_message', [], $userId) . "\n";
        }
        
        $responseText .= "\n" . $lang->get('commands.example.technical_info', [], $userId) . "\n";
        $responseText .= $lang->get('commands.example.tech_details', [], $userId);
        
        // Crear teclado inline simple
        $keyboard = [
            'inline_keyboard' => [
                [
                    ['text' => '👍 ¡Genial!', 'callback_data' => 'example_great'],
                    ['text' => 'ℹ️ Más Info', 'callback_data' => 'example_info']
                ],
                [
                    ['text' => '🔄 Ejecutar de nuevo', 'callback_data' => 'example_again']
                ]
            ]
        ];
        
        // Log del comando
        $bot->log($lang->get('commands.example.log_message', ['username' => $username], $userId));
        
        $bot->sendMessage($chatId, $responseText, $keyboard, $messageId);
    }
];
