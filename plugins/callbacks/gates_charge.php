<?php

return [
    'callback_data' => 'gates_charge',
    'description' => 'Muestra los gateways de Charge disponibles',
    'execute' => function($bot, $callbackQuery) {
        $chatId = $callbackQuery['message']['chat']['id'];
        $messageId = $callbackQuery['message']['message_id'];
        $username = $callbackQuery['from']['username'] ?? $callbackQuery['from']['first_name'];
        
        // Construir el mensaje usando el formato de la imagen
        $responseText = "<b>[ϟ] Onyx gateways online | Charge Gateways  [P: 1 | 7]</b>\n";
        $responseText .= "━━━━━━━━━━━━\n";
        
        // Gateways página 1 de Charge
        $gateways = [
            [
                'name' => 'Payflow',
                'format' => '$co card|month|year|cvv',
                'amount' => '$12',
                'condition' => 'ON! ✅',
                'comment' => 'Online API Gate!',
                'type' => 'VIP-Plan'
            ],
            [
                'name' => 'Recurly',
                'format' => '$god card|month|year|cvv',
                'amount' => '$9',
                'condition' => 'ON! ✅',
                'comment' => 'Online API Gate!',
                'type' => 'VIP-Plan'
            ],
            [
                'name' => 'Adyen AVS',
                'format' => '$jp card|month|year|cvv',
                'amount' => '$1',
                'condition' => 'ON! ✅',
                'comment' => 'Online API Gate!',
                'type' => 'VIP-Plan'
            ],
            [
                'name' => 'PayPal',
                'format' => '$pp card|month|year|cvv',
                'amount' => '$0.01',
                'condition' => 'ON! ✅',
                'comment' => 'Online API Gate!',
                'type' => 'VIP-Plan'
            ],
            [
                'name' => 'Shopify B3',
                'format' => '$suv card|month|year|cvv',
                'amount' => '$12',
                'condition' => 'ON! ✅',
                'comment' => 'Online API Gate!',
                'type' => 'VIP-Plan'
            ],
            [
                'name' => 'Braintree',
                'format' => '$b3 card|month|year|cvv',
                'amount' => '$12',
                'condition' => 'ON! ✅',
                'comment' => 'Online API Gate!',
                'type' => 'VIP-Plan'
            ]
        ];
        
        foreach ($gateways as $gateway) {
            $responseText .= "<b>[ϟ] Name:</b> " . $gateway['name'] . "\n";
            $responseText .= "<b>[ϟ] Format:</b> <code>" . $gateway['format'] . "</code> | <b>[ϟ] Amount:</b> <code>" . $gateway['amount'] . "</code>\n";
            $responseText .= "<b>[ϟ] Condition:</b> " . $gateway['condition'] . " | <b>[ϟ] Comment:</b> " . $gateway['comment'] . "\n";
            $responseText .= "<b>[ϟ] Type:</b> " . $gateway['type'] . "\n\n";
        }
        
        $responseText .= "━━━━━━━━━━━━";
        
        // Obtener el keyboard desde el KeyboardManager
        $keyboardManager = $bot->getKeyboardManager();
        $keyboard = $keyboardManager->getKeyboard('charge_navigation');
        
        // Si no existe el keyboard charge_navigation, usar uno básico
        if (!$keyboard) {
            $keyboard = [
                'inline_keyboard' => [
                    [
                        ['text' => 'Next', 'callback_data' => 'charge_next']
                    ],
                    [
                        ['text' => 'Back', 'callback_data' => 'gateways']
                    ],
                    [
                        ['text' => 'Home', 'callback_data' => 'back_to_start']
                    ]
                ]
            ];
        }
        
        // Editar el mensaje original
        $bot->editMessage($chatId, $messageId, $responseText, $keyboard);
        
        // Responder al callback query sin texto para evitar alertas
        $bot->answerCallbackQuery($callbackQuery['id'], '');
    }
];
