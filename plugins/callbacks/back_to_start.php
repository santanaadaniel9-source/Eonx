<?php

return [
    'callback_data' => 'back_to_start',
    'description' => 'Vuelve al mensaje de inicio',
    'execute' => function($bot, $callbackQuery) {
        $chatId = $callbackQuery['message']['chat']['id'];
        $messageId = $callbackQuery['message']['message_id'];
        $userId = $callbackQuery['from']['id'];
        $username = $callbackQuery['from']['username'] ?? $callbackQuery['from']['first_name'];
        
        // Obtener el gestor de idiomas
        $lang = $bot->getLanguageManager();
        
        // Obtener fecha y hora actual
        $dateTime = date('Y-m-d h:i:s A');
        
        // Construir el mensaje original de inicio usando textos del JSON con idioma del usuario
        $responseText = $lang->get('commands.start.welcome_title', [], $userId) . "  |  $dateTime " . $lang->get('commands.start.location', [], $userId) . ".\n\n";
        $responseText .= $lang->get('commands.start.greeting', ['username' => $username], $userId) . "\n";
        $responseText .= $lang->get('commands.start.separator', [], $userId) . "\n";
        $responseText .= $lang->get('commands.start.status', [], $userId);
        
        // Obtener el keyboard desde el KeyboardManager
        $keyboardManager = $bot->getKeyboardManager();
        $keyboard = $keyboardManager->getKeyboard('main_menu');
        
        // Editar el mensaje para volver al inicio
        $bot->editMessage($chatId, $messageId, $responseText, $keyboard);
        
        // Responder al callback query sin texto para evitar alertas
        $bot->answerCallbackQuery($callbackQuery['id'], '');
    }
];
