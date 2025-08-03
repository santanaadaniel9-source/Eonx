<?php

return [
    'callback_data' => 'xcloud',
    'description' => 'Información sobre xCloud',
    'execute' => function($bot, $callbackQuery) {
        $chatId = $callbackQuery['message']['chat']['id'];
        $messageId = $callbackQuery['message']['message_id'];
        $userId = $callbackQuery['from']['id'];
        $username = $callbackQuery['from']['username'] ?? $callbackQuery['from']['first_name'];
        
        // Obtener el gestor de idiomas
        $lang = $bot->getLanguageManager();
        
        // Construir el mensaje usando textos del JSON con idioma del usuario
        $responseText = $lang->get('callbacks.xcloud.title', [], $userId) . "\n\n";
        $responseText .= $lang->get('callbacks.xcloud.description', [], $userId) . "\n\n";
        $responseText .= $lang->get('callbacks.xcloud.services_title', [], $userId) . "\n";
        
        $services = $lang->get('callbacks.xcloud.services', [], $userId);
        foreach ($services as $service) {
            $responseText .= $service . "\n";
        }
        
        $responseText .= "\n";
        $responseText .= $lang->get('callbacks.xcloud.capacity', [], $userId) . "\n";
        $responseText .= $lang->get('callbacks.xcloud.security', [], $userId) . "\n";
        $responseText .= $lang->get('callbacks.xcloud.status', [], $userId);
        
        // Obtener el keyboard desde el KeyboardManager
        $keyboardManager = $bot->getKeyboardManager();
        $keyboard = $keyboardManager->getKeyboard('back_button');
        
        // Editar el mensaje original
        $bot->editMessage($chatId, $messageId, $responseText, $keyboard);
        
        // Responder al callback query sin texto para evitar alertas
        $bot->answerCallbackQuery($callbackQuery['id'], '');
    }
];
