<?php

return [
    'callback_data' => 'auth_next',
    'description' => 'Muestra la siguiente página de Auth Gateways',
    'execute' => function($bot, $callbackQuery) {
        $chatId = $callbackQuery['message']['chat']['id'];
        $messageId = $callbackQuery['message']['message_id'];
        $userId = $callbackQuery['from']['id'];
        $username = $callbackQuery['from']['username'] ?? $callbackQuery['from']['first_name'];
        
        // Construir el mensaje usando texto en español
        $responseText = "<b>[ϟ] Eonx Chk gateways online | Auth Gateways  [P: 2 | 7]</b>\n";
        $responseText .= "━━━━━━━━━━━━\n";
        
        // Gateways página 2 de Auth (datos de ejemplo en español)
        $gateways = [
            [
                'name' => 'Stripe Auth',
                'format' => '$str card|month|year|cvv',
                'condition' => 'ON! ✅',
                'comment' => 'Gateway API Online!',
                'type' => 'Premium-Plan'
            ],
            [
                'name' => 'PayPal Auth',
                'format' => '$pp card|month|year|cvv',
                'condition' => 'ON! ✅',
                'comment' => 'Gateway API Online!',
                'type' => 'VIP-Plan'
            ],
            [
                'name' => 'Square Auth',
                'format' => '$sq card|month|year|cvv',
                'condition' => 'ON! ✅',
                'comment' => 'Gateway API Online!',
                'type' => 'Premium-Plan'
            ],
            [
                'name' => 'Braintree Auth',
                'format' => '$bt card|month|year|cvv',
                'condition' => 'Mant! ⚠️',
                'comment' => 'Sin comentarios agregados!',
                'type' => 'VIP-Plan'
            ]
        ];
        
        foreach ($gateways as $gateway) {
            $responseText .= "<b>[ϟ] Nombre:</b> " . $gateway['name'] . "\n";
            $responseText .= "<b>[ϟ] Formato:</b> <code>" . $gateway['format'] . "</code>\n";
            $responseText .= "<b>[ϟ] Condición:</b> " . $gateway['condition'] . " | <b>[ϟ] Comentario:</b> " . $gateway['comment'] . "\n";
            $responseText .= "<b>[ϟ] Tipo:</b> " . $gateway['type'] . "\n\n";
        }
        
        $responseText .= "━━━━━━━━━━━━";
        
        // Obtener el keyboard desde el KeyboardManager
        $keyboardManager = $bot->getKeyboardManager();
        $keyboard = $keyboardManager->getKeyboard('auth_navigation_page2');
        
        // Editar el mensaje original
        $bot->editMessage($chatId, $messageId, $responseText, $keyboard);
        
        // Responder al callback query sin texto para evitar alertas
        $bot->answerCallbackQuery($callbackQuery['id'], '');
    }
];
