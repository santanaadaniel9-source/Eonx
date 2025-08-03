<?php

return [
    'command' => 'me',
    'description' => 'Muestra información del usuario y datos de la base de datos',
    'usage' => '/me [ID/@USERNAME] - Buscar info de otro usuario o responder mensaje',
    'permission' => 'commands.basic',
    'execute' => function($bot, $message) {
        $chatId = $message['chat']['id'];
        $messageId = $message['message_id'];
        $requesterId = $message['from']['id'];
        $requesterUsername = $message['from']['username'] ?? $message['from']['first_name'];
        $config = $bot->getConfig();
        
        // Obtener el gestor de idiomas
        $lang = $bot->getLanguageManager();
        
        // Obtener el bot name desde la configuración
        $botName = $config['bot_settings']['name'] ?? 'Eonx Chk';
        
        // Obtener el keyboard con los botones y pasar el bot_name
        $keyboardManager = $bot->getKeyboardManager();
        $keyboard = $keyboardManager->getKeyboard('info_buttons', ['bot_name' => $botName]);
        
        // Determinar el usuario objetivo
        $targetUserId = $requesterId;
        $targetUsername = $requesterUsername;
        
        // Verificar si es respuesta a un mensaje
        if (isset($message['reply_to_message'])) {
            $targetUserId = $message['reply_to_message']['from']['id'];
            $targetUsername = $message['reply_to_message']['from']['username'] ?? $message['reply_to_message']['from']['first_name'];
        } else {
            // Verificar si se especificó un usuario en el comando
            $text = $message['text'] ?? '';
            $parts = explode(' ', trim($text));
            
            if (count($parts) >= 2) {
                $targetIdentifier = $parts[1];
                
                // Buscar usuario en la base de datos
                $db = $bot->getDatabaseManager();
                if ($db && $db->isAvailable()) {
                    $targetUser = $db->findUser($targetIdentifier);
                    if ($targetUser) {
                        $targetUserId = $targetUser['user_id'];
                        $targetUsername = $targetUser['username'] ?? $targetUser['first_name'] ?? "ID: {$targetUser['user_id']}";
                    } else {
                        $bot->sendMessage($chatId, "❌ Usuario no encontrado. Asegúrate de que el usuario esté registrado en el bot.\n\n💡 Puedes usar:\n• ID: <code>1489189</code>\n• Username: <code>@usuario</code> o <code>usuario</code>", null, $messageId);
                        return;
                    }
                } else {
                    $bot->sendMessage($chatId, "❌ Base de datos no disponible para buscar usuarios.", null, $messageId);
                    return;
                }
            }
        }
        
        // 1. Enviar mensaje de carga con botones
        $db = $bot->getDatabaseManager();
        $loadingMessage = $lang->get('commands.info.loading_message', [], $requesterId);
        $sentMessage = $bot->sendMessage($chatId, $loadingMessage, $keyboard, $messageId);
        
        // 2. Esperar 2 segundos
        sleep(2);
        
        // 3. Obtener datos del usuario objetivo desde la base de datos
        $userData = null;
        
        if ($db && $db->isAvailable()) {
            $userData = $db->getUser($targetUserId);
            // Verificar membresías expiradas automáticamente
            $db->checkExpiredMemberships();
        }
        
        // Datos por defecto si no hay base de datos o usuario no encontrado
        $membership = $userData['membership'] ?? 'free';
        $spam = $userData['spam'] ?? 95;
        $banStatus = ($userData && $db && $db->isUserBanned($targetUserId)) ? 'BANNED' : 'No BAN';
        $credits = $userData['credits'] ?? 0;
        $p2pRank = $userData['p2p_rank'] ?? 'Cobre Básico';
        $p2pTransactions = $userData['p2p_transactions'] ?? 0;
        $extraPercentage = $userData['extra_percentage'] ?? 28;
        
        // Calcular tiempo restante de membresía
        $membershipPlan = 'No plan contrated';
        if ($db && $db->isAvailable()) {
            $timeRemaining = $db->getMembershipTimeRemaining($targetUserId);
            if ($timeRemaining !== null) {
                $membershipPlan = $db->formatTimeRemaining($timeRemaining);
            } elseif ($membership === 'vip') {
                $membershipPlan = 'VIP Permanente';
            }
        }
        
        // Obtener el bot username desde la configuración
        $botUsername = $config['owner']['username'] ?? 'vNoxz19';
        
        // 4. Construir el mensaje final usando textos del JSON
        $responseText = $lang->get('commands.info.title', ['bot_name' => $botName], $requesterId) . "\n";
        $responseText .= $lang->get('commands.info.separator', [], $requesterId) . "\n";
        
        // User Info
        $responseText .= $lang->get('commands.info.user_info_title', [], $requesterId) . "\n";
        $responseText .= $lang->get('commands.info.username', ['username' => $targetUsername], $requesterId) . "\n";
        $responseText .= $lang->get('commands.info.user_id', ['userId' => $targetUserId], $requesterId) . "\n";
        $responseText .= $lang->get('commands.info.separator', [], $requesterId) . "\n";
        
        // DB Info
        $responseText .= $lang->get('commands.info.db_info_title', [], $requesterId) . "\n";
        $responseText .= $lang->get('commands.info.condition', [
            'role' => $membership,
            'spam' => $spam
        ], $requesterId) . "\n";
        $responseText .= $lang->get('commands.info.expiration_plan', ['plan' => $membershipPlan], $requesterId) . "\n";
        $responseText .= $lang->get('commands.info.bans_credits', [
            'ban_status' => $banStatus,
            'credits' => $credits
        ], $requesterId) . "\n";
        $responseText .= $lang->get('commands.info.p2p_rank', ['rank' => $p2pRank], $requesterId) . "\n";
        $responseText .= $lang->get('commands.info.p2p_transactions', ['transactions' => $p2pTransactions], $requesterId) . "\n";
        $responseText .= $lang->get('commands.info.extra_percentage', ['percentage' => $extraPercentage], $requesterId) . "\n";
        $responseText .= $lang->get('commands.info.separator', [], $requesterId) . "\n";
        
        // Bot by
        $responseText .= $lang->get('commands.info.bot_by', ['bot_username' => "@$botUsername"], $requesterId);
        
        // 5. Editar el mensaje de carga con la información final
        if ($sentMessage && isset($sentMessage['result']['message_id'])) {
            $bot->editMessage($chatId, $sentMessage['result']['message_id'], $responseText, $keyboard);
        } else {
            // Si no se pudo editar, enviar un nuevo mensaje
            $bot->sendMessage($chatId, $responseText, $keyboard, $messageId);
        }
    }
];
