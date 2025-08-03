<?php

return [
    'callback_data' => 'charge_next',
    'description' => 'Muestra la página 2 de Charge Gateways',
    'execute' => function($bot, $callbackQuery) {
        $chatId = $callbackQuery['message']['chat']['id'];
        $messageId = $callbackQuery['message']['message_id'];
        $userId = $callbackQuery['from']['id'];
        $username = $callbackQuery['from']['username'] ?? $callbackQuery['from']['first_name'];
        
        // Construir el mensaje usando texto en español
        $responseText = "<b>[ϟ] Eonx Chk gateways online | Charge Gateways  [P: 2 | 7]</b>\n";
        $responseText .= "━━━━━━━━━━━━\n";
        
        // Gateways página 2 de Charge (datos de ejemplo en español)
        $gateways = [
            [
                'name' => 'Stripe Charge',
                'format' => '$str card|month|year|cvv',
                'amount' => '$5',
                'condition' => 'ON! ✅',
                'comment' => 'Gateway API Online!',
                'type' => 'Premium-Plan'
            ],
            [
                'name' => 'Square Charge',
                'format' => '$sq card|month|year|cvv',
                'amount' => '$8',
                'condition' => 'ON! ✅',
                'comment' => 'Gateway API Online!',
                'type' => 'VIP-Plan'
            ],
            [
                'name' => 'Authorize.Net',
                'format' => '$auth card|month|year|cvv',
                'amount' => '$15',
                'condition' => 'ON! ✅',
                'comment' => 'Gateway API Online!',
                'type' => 'Premium-Plan'
            ],
            [
                'name' => 'Worldpay',
                'format' => '$wp card|month|year|cvv',
                'amount' => '$10',
                'condition' => 'Mant! ⚠️',
                'comment' => 'Sin comentarios agregados!',
                'type' => 'VIP-Plan'
            ]
        ];
        
        foreach ($gateways as $gateway) {
            $responseText .= "<b>[ϟ] Nombre:</b> " . $gateway['name'] . "\n";
            $responseText .= "<b>[ϟ] Formato:</b> <code>" . $gateway['format'] . "</code> | <b>[ϟ] Cantidad:</b> <code>" . $gateway['amount'] . "</code>\n";
            $responseText .= "<b>[ϟ] Condición:</b> " . $gateway['condition'] . " | <b>[ϟ] Comentario:</b> " . $gateway['comment'] . "\n";
            $responseText .= "<b>[ϟ] Tipo:</b> " . $gateway['type'] . "\n\n";
        }
        
        $responseText .= "━━━━━━━━━━━━";
        
        // Obtener el keyboard desde el KeyboardManager
        $keyboardManager = $bot->getKeyboardManager();
        $keyboard = $keyboardManager->getKeyboard('charge_navigation_page2');
        
        // Editar el mensaje original
        $bot->editMessage($chatId, $messageId, $responseText, $keyboard);
        
        // Responder al callback query sin texto para evitar alertas
        $bot->answerCallbackQuery($callbackQuery['id'], '');
    }
];
