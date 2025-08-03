<?php

return [
    'callback_data' => 'auth_page4',
    'description' => 'Muestra la cuarta página de Auth Gateways',
    'execute' => function($bot, $callbackQuery) {
        $chatId = $callbackQuery['message']['chat']['id'];
        $messageId = $callbackQuery['message']['message_id'];
        $username = $callbackQuery['from']['username'] ?? $callbackQuery['from']['first_name'];
        
        // Leer textos directamente del JSON
        $langData = json_decode(file_get_contents('lang/es.json'), true);
        
        // Construir el mensaje usando textos del JSON
        $responseText = "<b>[ϟ] Onyx gateways online | Auth Gateways  [P: 4 | 7]</b>\n";
        $responseText .= "━━━━━━━━━━━━\n";
        
        // Gateways página 4
        $gateways = $langData['callbacks']['gates_auth']['gateways']['page_4'];
        
        foreach ($gateways as $gateway) {
            $responseText .= "<b>[ϟ] Name:</b> " . $gateway['name'] . "\n";
            $responseText .= "<b>[ϟ] Format:</b> <code>" . $gateway['format'] . "</code>";
            
            // Para el primer gateway, agregar el comentario especial en la misma línea
            if ($gateway['name'] === 'Bradescard Balance Check (Ccs)') {
                $responseText .= " | <b>[ϟ] " . $gateway['comment'] . "</b>\n";
            } else {
                $responseText .= "\n";
            }
            
            $responseText .= "<b>[ϟ] Condition:</b> " . $gateway['condition'] . " | <b>[ϟ] Comment:</b> " . $gateway['comment'] . "\n";
            $responseText .= "<b>[ϟ] Type:</b> " . $gateway['type'] . "\n\n";
        }
        
        $responseText .= "━━━━━━━━━━━━";
        
        // Obtener el keyboard desde el KeyboardManager
        $keyboardManager = $bot->getKeyboardManager();
        $keyboard = $keyboardManager->getKeyboard('auth_navigation_page4');
        
        // Editar el mensaje original
        $bot->editMessage($chatId, $messageId, $responseText, $keyboard);
        
        // Responder al callback query sin texto para evitar alertas
        $bot->answerCallbackQuery($callbackQuery['id'], '');
    }
];
