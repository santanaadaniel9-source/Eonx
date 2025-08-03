<?php

return [
    'callback_data' => 'cerrar',
    'description' => 'Cierra el mensaje del bot',
    'execute' => function($bot, $callbackQuery) {
        $chatId = $callbackQuery['message']['chat']['id'];
        $messageId = $callbackQuery['message']['message_id'];
        $userId = $callbackQuery['from']['id'];
        $username = $callbackQuery['from']['username'] ?? $callbackQuery['from']['first_name'];
        
        // Eliminar el mensaje
        $bot->deleteMessage($chatId, $messageId);
        
        // Responder al callback query sin texto para evitar alertas
        $bot->answerCallbackQuery($callbackQuery['id'], '');
    }
];
