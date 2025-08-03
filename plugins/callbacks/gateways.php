<?php

return [
    'callback_data' => 'gateways',
    'description' => 'Muestra información sobre gateways',
    'execute' => function($bot, $callbackQuery) {
        $chatId = $callbackQuery['message']['chat']['id'];
        $messageId = $callbackQuery['message']['message_id'];
        $userId = $callbackQuery['from']['id'];
        $username = $callbackQuery['from']['username'] ?? $callbackQuery['from']['first_name'];
        
        // Obtener el gestor de idiomas
        $lang = $bot->getLanguageManager();
        
        // Obtener el nombre del bot desde la configuración
        $config = $bot->getConfig();
        $botName = $config['owner']['bot_name'] ?? $config['bot_settings']['name'] ?? 'Onyx';
        
        // Construir el mensaje usando textos del JSON con idioma del usuario
        $responseText = $lang->get('callbacks.gateways.title', ['bot_name' => $botName], $userId) . "\n";
        $responseText .= $lang->get('callbacks.gateways.separator', [], $userId) . "\n";
        $responseText .= $lang->get('callbacks.gateways.gates_cmds', [], $userId) . "\n";
        $responseText .= $lang->get('callbacks.gateways.separator', [], $userId) . "\n";
        $responseText .= $lang->get('callbacks.gateways.gates_info', [], $userId) . "\n";
        $responseText .= $lang->get('callbacks.gateways.separator', [], $userId) . "\n";
        $responseText .= $lang->get('callbacks.gateways.select_message', [], $userId);
        
        // Obtener el keyboard específico de gateways desde el KeyboardManager
        $keyboardManager = $bot->getKeyboardManager();
        $keyboard = $keyboardManager->getKeyboard('gateways_menu');
        
        // Editar el mensaje original
        $bot->editMessage($chatId, $messageId, $responseText, $keyboard);
        
        // Responder al callback query sin texto para evitar alertas
        $bot->answerCallbackQuery($callbackQuery['id'], '');
    }
];
