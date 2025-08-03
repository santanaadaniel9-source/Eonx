<?php

return [
    'callback_data' => 'auth_page7',
    'description' => 'Muestra la página 7 de Auth Gateways',
    'execute' => function($bot, $callbackQuery) {
        $chatId = $callbackQuery['message']['chat']['id'];
        $messageId = $callbackQuery['message']['message_id'];
        $username = $callbackQuery['from']['username'] ?? $callbackQuery['from']['first_name'];
        
        // Leer textos directamente del JSON
        $langData = json_decode(file_get_contents('lang/es.json'), true);
        $authData = $langData['callbacks']['gates_auth'];
        
        // Construir el mensaje usando textos del JSON
        $responseText = str_replace(['{page}', '{total}'], ['7', '7'], $authData['title']) . "\n";
        $responseText .= $authData['separator'] . "\n";
        
        // Agregar cada gateway de la página 7
        foreach ($authData['gateways']['page_7'] as $gateway) {
            $responseText .= "<b>[ϟ] Name:</b> " . $gateway['name'] . "\n";
            $responseText .= "<b>[ϟ] Format:</b> <code>" . $gateway['format'] . "</code>\n";
            $responseText .= "<b>[ϟ] Condition:</b> " . $gateway['condition'] . " | <b>[ϟ] Comment:</b> " . $gateway['comment'] . "\n";
            $responseText .= "<b>[ϟ] Type:</b> " . $gateway['type'] . "\n\n";
        }
        
        $responseText .= $authData['separator'];
        
        // Obtener el keyboard desde el KeyboardManager
        $keyboardManager = $bot->getKeyboardManager();
        $keyboard = $keyboardManager->getKeyboard('auth_page7');
        
        // Editar el mensaje original
        $bot->editMessage($chatId, $messageId, $responseText, $keyboard);
        
        // Responder al callback query sin texto para evitar alertas
        $bot->answerCallbackQuery($callbackQuery['id'], '');
    }
];
