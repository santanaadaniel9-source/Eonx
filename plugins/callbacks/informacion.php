<?php

return [
    'callback_data' => 'informacion',
    'description' => 'Muestra información del bot',
    'execute' => function($bot, $callbackQuery) {
        $chatId = $callbackQuery['message']['chat']['id'];
        $messageId = $callbackQuery['message']['message_id'];
        $userId = $callbackQuery['from']['id'];
        $username = $callbackQuery['from']['username'] ?? $callbackQuery['from']['first_name'];
        
        // Obtener el gestor de idiomas
        $lang = $bot->getLanguageManager();
        
        // Construir el mensaje usando textos del JSON con idioma del usuario
        $responseText = $lang->get('callbacks.informacion.title', [], $userId) . "\n\n";
        $responseText .= $lang->get('callbacks.informacion.bot_name', [], $userId) . "\n";
        $responseText .= $lang->get('callbacks.informacion.version', [], $userId) . "\n";
        $responseText .= $lang->get('callbacks.informacion.language', [], $userId) . "\n";
        $responseText .= $lang->get('callbacks.informacion.environment', [], $userId) . "\n\n";
        $responseText .= $lang->get('callbacks.informacion.features_title', [], $userId) . "\n";
        
        $features = $lang->get('callbacks.informacion.features', [], $userId);
        foreach ($features as $feature) {
            $responseText .= $feature . "\n";
        }
        
        $responseText .= "\n";
        $responseText .= $lang->get('callbacks.informacion.creation_date', ['date' => date('Y-m-d')], $userId) . "\n";
        $responseText .= $lang->get('callbacks.informacion.current_time', ['time' => date('H:i:s')], $userId);
        
        // Obtener el keyboard desde el KeyboardManager
        $keyboardManager = $bot->getKeyboardManager();
        $keyboard = $keyboardManager->getKeyboard('back_button');
        
        // Editar el mensaje original
        $bot->editMessage($chatId, $messageId, $responseText, $keyboard);
        
        // Responder al callback query sin texto para evitar alertas
        $bot->answerCallbackQuery($callbackQuery['id'], '');
    }
];
