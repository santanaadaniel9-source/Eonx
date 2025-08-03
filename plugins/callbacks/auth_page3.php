<?php

return [
    'callback_data' => 'auth_page3',
    'description' => 'Muestra la tercera página de Auth Gateways',
    'execute' => function($bot, $callbackQuery) {
        $chatId = $callbackQuery['message']['chat']['id'];
        $messageId = $callbackQuery['message']['message_id'];
        $username = $callbackQuery['from']['username'] ?? $callbackQuery['from']['first_name'];
        
        // Leer textos directamente del JSON
        $langData = json_decode(file_get_contents('lang/es.json'), true);
        
        // Construir el mensaje usando textos del JSON
        $responseText = "<b>[ϟ] Onyx gateways online | Auth Gateways  [P: 3 | 7]</b>\n";
        $responseText .= "━━━━━━━━━━━━\n";
        
        // Gateways página 3
        $gateways = $langData['callbacks']['gates_auth']['gateways']['page_3'];
        
        foreach ($gateways as $gateway) {
            $responseText .= "<b>[ϟ] Name:</b> " . $gateway['name'] . "\n";
            $responseText .= "<b>[ϟ] Format:</b> <code>" . $gateway['format'] . "</code>\n";
            $responseText .= "<b>[ϟ] Condition:</b> " . $gateway['condition'] . " | <b>[ϟ] Comment:</b> " . $gateway['comment'] . "\n";
            $responseText .= "<b>[ϟ] Type:</b> " . $gateway['type'] . "\n\n";
        }
        
        $responseText .= "━━━━━━━━━━━━";
        
        // Obtener el keyboard desde el KeyboardManager
        $keyboardManager = $bot->getKeyboardManager();
        $keyboard = $keyboardManager->getKeyboard('auth_navigation_page3');
        
        // Editar el mensaje original
        $bot->editMessage($chatId, $messageId, $responseText, $keyboard);
        
        // Responder al callback query sin texto para evitar alertas
        $bot->answerCallbackQuery($callbackQuery['id'], '');
    }
];
