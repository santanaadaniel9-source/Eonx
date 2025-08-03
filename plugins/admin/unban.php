<?php

return [
    'command' => 'unban',
    'description' => 'Desbanea a un usuario del bot (Solo administradores)',
    'usage' => '/unban [ID/@USERNAME]',
    'permission' => 'admin.ban',
    'execute' => function($bot, $message) {
        $chatId = $message['chat']['id'];
        $messageId = $message['message_id'];
        $userId = $message['from']['id'];
        $username = $message['from']['username'] ?? $message['from']['first_name'];
        $config = $bot->getConfig();
        
        // Obtener el gestor de idiomas
        $lang = $bot->getLanguageManager();
        
        // Verificar permisos de administrador
        $db = $bot->getDatabaseManager();
        if (!$db || !$db->isAvailable()) {
            $bot->sendMessage($chatId, "❌ Base de datos no disponible.", null, $messageId);
            return;
        }
        
        // Verificar si el usuario tiene permisos de admin
        $adminRoles = ['owner', 'dev', 'hunter'];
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
            // Parsear argumentos del comando tradicional
            $text = $message['text'] ?? '';
            $parts = explode(' ', trim($text));
            
            if (count($parts) < 2) {
                $bot->sendMessage($chatId, "❌ Uso incorrecto.\n\n📝 <b>Formato:</b> <code>/unban [ID/@USERNAME]</code>\n📝 <b>O responde a un mensaje con:</b> <code>/unban</code>\n\n💡 <b>Ejemplos:</b>\n<code>/unban 1489189</code>\n<code>/unban @usuario</code>", null, $messageId);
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
        
        // Obtener datos del usuario objetivo
        $targetUser = $db->getUser($targetUserId);
        if (!$targetUser) {
            $bot->sendMessage($chatId, "❌ Usuario no encontrado en la base de datos.", null, $messageId);
            return;
        }
        
        // Verificar si el usuario está baneado y obtener información del ban
        if (!$db->isUserBanned($targetUserId)) {
            $bot->sendMessage($chatId, "❌ El usuario no está baneado.", null, $messageId);
            return;
        }
        
        // Obtener información del ban antes de desbanearlo
        $banInfo = $targetUser['ban_info'] ?? null;
        if (is_object($banInfo)) {
            $banInfo = (array) $banInfo;
        }
        
        $wasTemporary = false;
        $timeRemaining = "";
        
        if ($banInfo && isset($banInfo['expires_at']) && $banInfo['expires_at']) {
            $wasTemporary = true;
            $expiresAt = strtotime($banInfo['expires_at']);
            $currentTime = time();
            
            if ($expiresAt > $currentTime) {
                $remainingSeconds = $expiresAt - $currentTime;
                $days = floor($remainingSeconds / 86400);
                $hours = floor(($remainingSeconds % 86400) / 3600);
                $minutes = floor(($remainingSeconds % 3600) / 60);
                
                if ($days > 0) {
                    $timeRemaining = "$days días, $hours horas, $minutes minutos";
                } elseif ($hours > 0) {
                    $timeRemaining = "$hours horas, $minutes minutos";
                } else {
                    $timeRemaining = "$minutes minutos";
                }
            }
        }
        
        // Desbanear usuario
        $success = $db->unbanUser($targetUserId);
        
        if ($success) {
            $targetUsername = $targetUser['username'] ?? $targetUser['first_name'] ?? "ID: $targetUserId";
            
            if ($wasTemporary) {
                $responseText = "✅ <b>Suspensión removida exitosamente</b>\n\n";
                $responseText .= "👤 <b>Usuario:</b> @$targetUsername\n";
                $responseText .= "🆔 <b>ID:</b> <code>$targetUserId</code>\n";
                $responseText .= "⏰ <b>Tipo anterior:</b> <code>Suspensión temporal</code>\n";
                if ($timeRemaining) {
                    $responseText .= "🕐 <b>Tiempo restante:</b> <code>$timeRemaining</code>\n";
                }
                $responseText .= "🔓 <b>Estado:</b> <code>Suspensión removida</code>\n\n";
                $responseText .= "🔧 <b>Removido por:</b> @$username";
            } else {
                $responseText = "✅ <b>Usuario desbaneado exitosamente</b>\n\n";
                $responseText .= "👤 <b>Usuario:</b> @$targetUsername\n";
                $responseText .= "🆔 <b>ID:</b> <code>$targetUserId</code>\n";
                $responseText .= "⏰ <b>Tipo anterior:</b> <code>Baneo permanente</code>\n";
                $responseText .= "🔓 <b>Estado:</b> <code>Desbaneado</code>\n\n";
                $responseText .= "🔧 <b>Desbaneado por:</b> @$username";
            }
            
            $bot->sendMessage($chatId, $responseText, null, $messageId);
        } else {
            $bot->sendMessage($chatId, "❌ Error al desbanear al usuario. Inténtalo de nuevo.", null, $messageId);
        }
    }
];
