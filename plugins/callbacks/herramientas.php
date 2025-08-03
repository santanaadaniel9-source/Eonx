<?php

return [
    'callback_data' => 'herramientas',
    'description' => 'Muestra información sobre herramientas',
    'execute' => function($bot, $callbackQuery) {
        $chatId = $callbackQuery['message']['chat']['id'];
        $messageId = $callbackQuery['message']['message_id'];
        $userId = $callbackQuery['from']['id'];
        $username = $callbackQuery['from']['username'] ?? $callbackQuery['from']['first_name'];
        
        // Obtener el gestor de idiomas
        $lang = $bot->getLanguageManager();
        
        // Construir el mensaje usando textos del JSON con idioma del usuario
        $responseText = $lang->get('callbacks.herramientas.title', [], $userId) . "\n\n";
        $responseText .= $lang->get('callbacks.herramientas.description', [], $userId) . "\n\n";
        
        $toolsList = $lang->get('callbacks.herramientas.list', [], $userId);
        foreach ($toolsList as $tool) {
            $responseText .= $tool . "\n";
        }
        
        $responseText .= "\n";
        $responseText .= $lang->get('callbacks.herramientas.status', [], $userId) . "\n";
        $responseText .= $lang->get('callbacks.herramientas.last_update', ['datetime' => date('Y-m-d H:i:s')], $userId);
        
        // Obtener el keyboard desde el KeyboardManager
        $keyboardManager = $bot->getKeyboardManager();
        $keyboard = $keyboardManager->getKeyboard('back_button');
        
        // Editar el mensaje original
        $bot->editMessage($chatId, $messageId, $responseText, $keyboard);
        
        // Responder al callback query sin texto para evitar alertas
        $bot->answerCallbackQuery($callbackQuery['id'], '');
    }
];
