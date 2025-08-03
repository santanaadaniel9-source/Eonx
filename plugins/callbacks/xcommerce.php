<?php

return [
    'callback_data' => 'xcommerce',
    'description' => 'Información sobre xCommerce',
    'execute' => function($bot, $callbackQuery) {
        $chatId = $callbackQuery['message']['chat']['id'];
        $messageId = $callbackQuery['message']['message_id'];
        $userId = $callbackQuery['from']['id'];
        $username = $callbackQuery['from']['username'] ?? $callbackQuery['from']['first_name'];
        
        // Obtener el gestor de idiomas
        $lang = $bot->getLanguageManager();
        
        // Construir el mensaje usando textos del JSON con idioma del usuario
        $responseText = $lang->get('callbacks.xcommerce.title', [], $userId) . "\n\n";
        $responseText .= $lang->get('callbacks.xcommerce.description', [], $userId) . "\n\n";
        $responseText .= $lang->get('callbacks.xcommerce.features_title', [], $userId) . "\n";
        
        $features = $lang->get('callbacks.xcommerce.features', [], $userId);
        foreach ($features as $feature) {
            $responseText .= $feature . "\n";
        }
        
        $responseText .= "\n";
        $responseText .= $lang->get('callbacks.xcommerce.commission', [], $userId) . "\n";
        $responseText .= $lang->get('callbacks.xcommerce.security', [], $userId) . "\n";
        $responseText .= $lang->get('callbacks.xcommerce.status', [], $userId);
        
        // Obtener el keyboard desde el KeyboardManager
        $keyboardManager = $bot->getKeyboardManager();
        $keyboard = $keyboardManager->getKeyboard('back_button');
        
        // Editar el mensaje original
        $bot->editMessage($chatId, $messageId, $responseText, $keyboard);
        
        // Responder al callback query sin texto para evitar alertas
        $bot->answerCallbackQuery($callbackQuery['id'], '');
    }
];
