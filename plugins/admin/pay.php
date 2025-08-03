<?php

return [
    'command' => 'pay',
    'description' => 'Asigna membresía VIP a un usuario (Solo administradores)',
    'usage' => '/pay [ID/USERNAME] [DÍAS]',
    'permission' => 'admin.pay',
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
        $adminRoles = ['owner', 'admin', 'seller', 'dev', 'hunter'];
        $userData = $db->getUser($userId);
        $userRole = $userData['role'] ?? 'user';
        
        if (!in_array($userRole, $adminRoles)) {
            $bot->sendMessage($chatId, "❌ No tienes permisos para usar este comando.", null, $messageId);
            return;
        }
        
        // Determinar el usuario objetivo y días
        $targetUserId = null;
        $targetUsername = null;
        $days = 0;
        
        // Verificar si es respuesta a un mensaje
        if (isset($message['reply_to_message'])) {
            $targetUserId = $message['reply_to_message']['from']['id'];
            $targetUsername = $message['reply_to_message']['from']['username'] ?? $message['reply_to_message']['from']['first_name'];
            
            // Parsear días del comando
            $text = $message['text'] ?? '';
            $parts = explode(' ', trim($text));
            
            if (count($parts) < 2) {
                $bot->sendMessage($chatId, "❌ Uso incorrecto.\n\n📝 <b>Formato al responder mensaje:</b> <code>/pay [DÍAS]</code>\n\n💡 <b>Ejemplo:</b> <code>/pay 900</code>", null, $messageId);
                return;
            }
            
            $days = intval($parts[1]);
        } else {
            // Parsear argumentos del comando tradicional
            $text = $message['text'] ?? '';
            $parts = explode(' ', trim($text));
            
            if (count($parts) < 3) {
                $bot->sendMessage($chatId, "❌ Uso incorrecto.\n\n📝 <b>Formato:</b> <code>/pay [ID/USERNAME] [DÍAS]</code>\n📝 <b>O responde a un mensaje con:</b> <code>/pay [DÍAS]</code>\n\n💡 <b>Ejemplos:</b>\n<code>/pay 1489189 900</code>\n<code>/pay @usuario 30</code>", null, $messageId);
                return;
            }
            
            $targetIdentifier = $parts[1];
            $days = intval($parts[2]);
            
            // Buscar usuario objetivo (por ID o username)
            $targetUser = $db->findUser($targetIdentifier);
            
            if (!$targetUser) {
                $bot->sendMessage($chatId, "❌ Usuario no encontrado. Asegúrate de que el usuario esté registrado en el bot.\n\n💡 Puedes usar:\n• ID: <code>1489189</code>\n• Username: <code>@usuario</code> o <code>usuario</code>", null, $messageId);
                return;
            }
            
            $targetUserId = $targetUser['user_id'];
            $targetUsername = $targetUser['username'] ?? $targetUser['first_name'] ?? "ID: $targetUserId";
        }
        
        if ($days <= 0) {
            $bot->sendMessage($chatId, "❌ El número de días debe ser mayor a 0.", null, $messageId);
            return;
        }
        
        // Verificar si el usuario objetivo está baneado/suspendido
        if ($db->isUserBanned($targetUserId)) {
            $targetUserData = $db->getUser($targetUserId);
            $banInfo = $targetUserData['ban_info'] ?? null;
            if (is_object($banInfo)) {
                $banInfo = (array) $banInfo;
            }
            
            $isTemporary = false;
            $timeRemaining = "";
            
            if ($banInfo && isset($banInfo['expires_at']) && $banInfo['expires_at']) {
                $isTemporary = true;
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
            
            // Obtener información del admin que baneó
            $adminInfo = '';
            if (isset($banInfo['banned_by_info']) && $banInfo['banned_by_info']) {
                $adminData = $banInfo['banned_by_info'];
                if (is_object($adminData)) {
                    $adminData = (array) $adminData;
                }
                
                if (isset($adminData['username']) && $adminData['username']) {
                    $adminInfo = "@" . $adminData['username'];
                } elseif (isset($adminData['first_name']) && $adminData['first_name']) {
                    $adminInfo = $adminData['first_name'];
                } else {
                    $adminInfo = "ID: " . ($adminData['user_id'] ?? 'Desconocido');
                }
            } else {
                $adminInfo = "Administrador";
            }

            if ($isTemporary) {
                $banMessage = "❌ <b>No se puede asignar membresía</b>\n\n";
                $banMessage .= "⏸️ <b>Usuario Suspendido</b>\n\n";
                $banMessage .= "📝 <b>Motivo:</b> " . ($banInfo['reason'] ?? 'No especificado') . "\n";
                $banMessage .= "⏰ <b>Tipo:</b> Suspensión temporal\n";
                if ($timeRemaining) {
                    $banMessage .= "🕐 <b>Tiempo restante:</b> $timeRemaining\n";
                }
                $banMessage .= "📅 <b>Expira:</b> " . date('Y-m-d H:i:s', $expiresAt) . "\n";
                $banMessage .= "👮 <b>Suspendido por:</b> $adminInfo\n";
            } else {
                $banMessage = "❌ <b>No se puede asignar membresía</b>\n\n";
                $banMessage .= "🚫 <b>Usuario Baneado</b>\n\n";
                $banMessage .= "📝 <b>Motivo:</b> " . ($banInfo['reason'] ?? 'No especificado') . "\n";
                $banMessage .= "⏰ <b>Duración:</b> Permanente\n";
                $banMessage .= "👮 <b>Baneado por:</b> $adminInfo\n";
            }
            
            $banMessage .= "\n💡 Desbanea al usuario primero con <code>/unban</code> antes de asignar membresía.";
            
            $bot->sendMessage($chatId, $banMessage, null, $messageId);
            return;
        }
        
        // Calcular fecha de expiración
        $currentTime = time();
        $expirationTime = $currentTime + ($days * 24 * 60 * 60); // días * horas * minutos * segundos
        
        // Actualizar membresía del usuario
        $success = $db->setUserMembership($targetUserId, 'vip', $expirationTime);
        
        if ($success) {
            // Obtener datos actualizados del usuario para el username correcto
            $updatedUser = $db->getUser($targetUserId);
            $displayUsername = $updatedUser['username'] ?? $updatedUser['first_name'] ?? $targetUsername;
            $expirationDate = date('Y-m-d H:i:s', $expirationTime);
            
            $responseText = "✅ <b>Membresía VIP asignada exitosamente</b>\n\n";
            $responseText .= "👤 <b>Usuario:</b> @$displayUsername\n";
            $responseText .= "🆔 <b>ID:</b> <code>$targetUserId</code>\n";
            $responseText .= "⭐ <b>Membresía:</b> <code>VIP</code>\n";
            $responseText .= "📅 <b>Días agregados:</b> <code>$days días</code>\n";
            $responseText .= "⏰ <b>Expira:</b> <code>$expirationDate</code>\n\n";
            $responseText .= "🔧 <b>Asignado por:</b> @$username";
            
            $bot->sendMessage($chatId, $responseText, null, $messageId);
        } else {
            $bot->sendMessage($chatId, "❌ Error al asignar la membresía. Inténtalo de nuevo.", null, $messageId);
        }
    }
];
