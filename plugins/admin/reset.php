<?php

return [
    'command' => 'reset',
    'description' => 'Reinicia los datos de un usuario (membresía, rol, plan, etc.) (Solo administradores)',
    'usage' => '/reset [ID/@USERNAME] - Reiniciar datos de usuario o responder mensaje',
    'permission' => 'admin.reset',
    'execute' => function($bot, $message) {
        $chatId = $message['chat']['id'];
        $messageId = $message['message_id'];
        $userId = $message['from']['id'];
        $username = $message['from']['username'] ?? $message['from']['first_name'];
        $config = $bot->getConfig();
        
        // Verificar permisos de administrador
        $db = $bot->getDatabaseManager();
        if (!$db || !$db->isAvailable()) {
            $bot->sendMessage($chatId, "❌ Base de datos no disponible.", null, $messageId);
            return;
        }
        
        // Verificar si el usuario tiene permisos de admin
        $adminRoles = ['owner', 'dev', 'admin'];
        $userData = $db->getUser($userId);
        $userRole = $userData['role'] ?? 'user';
        
        if (!in_array($userRole, $adminRoles)) {
            $bot->sendMessage($chatId, "❌ No tienes permisos para usar este comando.", null, $messageId);
            return;
        }
        
        // Determinar el usuario objetivo
        $targetUserId = null;
        $targetUsername = null;
        
        // Verificar si es respuesta a un mensaje
        if (isset($message['reply_to_message'])) {
            $targetUserId = $message['reply_to_message']['from']['id'];
            $targetUsername = $message['reply_to_message']['from']['username'] ?? $message['reply_to_message']['from']['first_name'];
        } else {
            // Parsear argumentos del comando
            $text = $message['text'] ?? '';
            $parts = explode(' ', trim($text));
            
            if (count($parts) < 2) {
                $bot->sendMessage($chatId, "❌ Uso incorrecto.\n\n📝 <b>Formato:</b> <code>/reset [ID/@USERNAME]</code>\n\n💡 <b>Ejemplo:</b> <code>/reset 1489189</code>\n💡 <b>O responde a un mensaje con:</b> <code>/reset</code>", null, $messageId);
                return;
            }
            
            $targetIdentifier = $parts[1];
            
            // Buscar usuario objetivo (por ID o username)
            $targetUser = $db->findUser($targetIdentifier);
            
            if (!$targetUser) {
                $bot->sendMessage($chatId, "❌ Usuario no encontrado. Asegúrate de que el usuario esté registrado en el bot.\n\n💡 Puedes usar:\n• ID: <code>1489189</code>\n• Username: <code>@usuario</code> o <code>usuario</code>", null, $messageId);
                return;
            }
            
            $targetUserId = $targetUser['user_id'];
            $targetUsername = $targetUser['username'] ?? $targetUser['first_name'] ?? "ID: $targetUserId";
        }
        
        // Verificar que no sea el owner
        if ($targetUserId == $config['owner']['user_id']) {
            $bot->sendMessage($chatId, "❌ No puedes reiniciar los datos del propietario del bot.", null, $messageId);
            return;
        }
        
        // Obtener datos actuales del usuario
        $currentUserData = $db->getUser($targetUserId);
        if (!$currentUserData) {
            $bot->sendMessage($chatId, "❌ Usuario no encontrado en la base de datos.", null, $messageId);
            return;
        }
        
        // Reiniciar datos del usuario
        $resetData = [
            'membership' => 'free',
            'role' => 'free',
            'membership_expires_at' => null,
            'credits' => 0,
            'spam' => 95,
            'p2p_rank' => 'Cobre Básico',
            'p2p_transactions' => 0,
            'extra_percentage' => 28,
            'daily_usage' => 0,
            'last_usage_date' => null
        ];
        
        // Actualizar usuario en la base de datos
        $success = $db->updateUserData($targetUserId, $resetData);
        
        if ($success) {
            $responseText = "🔄 <b>Datos de usuario reiniciados exitosamente</b>\n\n";
            $responseText .= "👤 <b>Usuario:</b> @$targetUsername\n";
            $responseText .= "🆔 <b>ID:</b> <code>$targetUserId</code>\n\n";
            $responseText .= "📊 <b>Datos reiniciados:</b>\n";
            $responseText .= "• <b>Membresía:</b> <code>free</code>\n";
            $responseText .= "• <b>Rol:</b> <code>free</code>\n";
            $responseText .= "• <b>Plan:</b> <code>Sin plan</code>\n";
            $responseText .= "• <b>Créditos:</b> <code>0</code>\n";
            $responseText .= "• <b>Spam:</b> <code>95</code>\n";
            $responseText .= "• <b>Rango P2P:</b> <code>Cobre Básico</code>\n";
            $responseText .= "• <b>Transacciones P2P:</b> <code>0</code>\n";
            $responseText .= "• <b>Porcentaje extra:</b> <code>28%</code>\n";
            $responseText .= "• <b>Uso diario:</b> <code>0</code>\n\n";
            $responseText .= "🔧 <b>Reiniciado por:</b> @$username";
            
            $bot->sendMessage($chatId, $responseText, null, $messageId);
        } else {
            $bot->sendMessage($chatId, "❌ Error al reiniciar los datos del usuario. Inténtalo de nuevo.", null, $messageId);
        }
    }
];
