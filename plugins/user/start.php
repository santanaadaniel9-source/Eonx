<?php

return [
    'command' => 'start',
    'description' => 'Inicia el bot y muestra mensaje de bienvenida',
    'usage' => '/start',
    'permission' => 'commands.basic',
    'execute' => function($bot, $message) {
        $chatId = $message['chat']['id'];
        $messageId = $message['message_id'];
        $userId = $message['from']['id'];
        $username = $message['from']['username'] ?? $message['from']['first_name'];
        
        // Obtener el gestor de idiomas
        $lang = $bot->getLanguageManager();
        
        // Obtener fecha y hora actual
        $dateTime = date('Y-m-d h:i:s A');
        
        // Construir el mensaje usando textos del JSON con idioma del usuario
        $responseText = $lang->get('commands.start.welcome_title', [], $userId) . "  |  $dateTime " . $lang->get('commands.start.location', [], $userId) . ".\n\n";
        $responseText .= $lang->get('commands.start.greeting', ['username' => $username], $userId) . "\n";
        $responseText .= $lang->get('commands.start.separator', [], $userId) . "\n";
        $responseText .= $lang->get('commands.start.status', [], $userId);
        
        // Obtener el keyboard desde el KeyboardManager
        $keyboardManager = $bot->getKeyboardManager();
        $keyboard = $keyboardManager->getKeyboard('main_menu');
        
        // Enviar mensaje citando el mensaje original
        $bot->sendMessage($chatId, $responseText, $keyboard, $messageId);
    }
];
