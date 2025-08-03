<?php

return [
    'command' => 'ban',
    'description' => 'Banea a un usuario del bot (Solo administradores)',
    'usage' => '/ban [ID/@USERNAME] [DÍAS] - Días opcional para ban temporal',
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
        
        // Determinar el usuario objetivo, días y razón
        $targetUserId = null;
        $targetUsername = null;
        $days = 0;
        $reason = '';
        
        // Verificar si es respuesta a un mensaje
        if (isset($message['reply_to_message'])) {
            $targetUserId = $message['reply_to_message']['from']['id'];
            $targetUsername = $message['reply_to_message']['from']['username'] ?? $message['reply_to_message']['from']['first_name'];
            
            // Parsear argumentos del comando
            $text = $message['text'] ?? '';
            $parts = explode(' ', trim($text));
            
            // /ban (permanente)
            // /ban [DÍAS] (temporal)
            // /ban [DÍAS] [RAZÓN] (temporal con razón)
            // /ban [RAZÓN] (permanente con razón)
            
            if (count($parts) >= 2) {
                if (is_numeric($parts[1])) {
                    $days = intval($parts[1]);
                    // Si hay más partes después de los días, es la razón
                    if (count($parts) > 2) {
                        $reason = implode(' ', array_slice($parts, 2));
                    }
                } else {
                    // Si no es numérico, todo desde el índice 1 es la razón
                    $reason = implode(' ', array_slice($parts, 1));
                }
            }
        } else {
            // Parsear argumentos del comando tradicional
            $text = $message['text'] ?? '';
            $parts = explode(' ', trim($text));
            
            if (count($parts) < 2) {
                $bot->sendMessage($chatId, "❌ Uso incorrecto.\n\n📝 <b>Formato:</b>\n<code>/ban [ID/@USERNAME]</code> - Ban permanente\n<code>/ban [ID/@USERNAME] [DÍAS]</code> - Suspensión temporal\n<code>/ban [ID/@USERNAME] [DÍAS] [RAZÓN]</code> - Con razón personalizada\n📝 <b>O responde a un mensaje con:</b>\n<code>/ban</code> - Ban permanente\n<code>/ban [DÍAS]</code> - Suspensión temporal\n<code>/ban [RAZÓN]</code> - Ban permanente con razón\n\n💡 <b>Ejemplos:</b>\n<code>/ban 1489189</code>\n<code>/ban @usuario 7</code>\n<code>/ban @usuario 3 Spam en el chat</code>", null, $messageId);
                return;
            }
            
            $targetIdentifier = $parts[1];
            
            // Determinar si el segundo parámetro es días o razón
            if (isset($parts[2])) {
                if (is_numeric($parts[2])) {
                    $days = intval($parts[2]);
                    // Si hay más partes después de los días, es la razón
                    if (count($parts) > 3) {
                        $reason = implode(' ', array_slice($parts, 3));
                    }
                } else {
                    // Si no es numérico, todo desde el índice 2 es la razón
                    $reason = implode(' ', array_slice($parts, 2));
                }
            }
            
            // Buscar usuario objetivo (por ID o username)
            $targetUser = $db->findUser($targetIdentifier);
            
            if (!$targetUser) {
                $bot->sendMessage($chatId, "❌ Usuario no encontrado. Asegúrate de que el usuario esté registrado en el bot.\n\n💡 Puedes usar:\n• ID: <code>1489189</code>\n• Username: <code>@usuario</code> o <code>usuario</code>", null, $messageId);
                return;
            }
            
            $targetUserId = $targetUser['user_id'];
            $targetUsername = $targetUser['username'] ?? $targetUser['first_name'] ?? "ID: $targetUserId";
        }
        
        if ($days < 0) {
            $bot->sendMessage($chatId, "❌ El número de días debe ser 0 (permanente) o mayor.", null, $messageId);
            return;
        }
        
        // Razones por defecto si no se especifica
        if (empty($reason)) {
            if ($days > 0) {
                $defaultReasons = [
                    'Comportamiento inapropiado',
                    'Spam en el chat',
                    'Violación de reglas',
                    'Uso indebido del bot',
                    'Actividad sospechosa'
                ];
                $reason = $defaultReasons[array_rand($defaultReasons)];
            } else {
                $defaultReasons = [
                    'Violación grave de reglas',
                    'Comportamiento tóxico',
                    'Spam persistente',
                    'Uso malicioso del bot',
                    'Actividad prohibida'
                ];
                $reason = $defaultReasons[array_rand($defaultReasons)];
            }
        }
        
        // Verificar que no se banee al owner
        $ownerId = $config['owner']['user_id'] ?? 0;
        if ($targetUserId === $ownerId) {
            $bot->sendMessage($chatId, "❌ No se puede banear al propietario del bot.", null, $messageId);
            return;
        }
        
        // Calcular duración del ban
        $duration = null;
        $banType = "permanente";
        if ($days > 0) {
            $duration = $days * 24 * 60 * 60; // días * horas * minutos * segundos
            $banType = "$days días";
        }
        
        // Reiniciar datos del usuario antes de banearlo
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
        
        // Actualizar datos del usuario
        $db->updateUserData($targetUserId, $resetData);
        
        // Banear usuario
        $success = $db->banUser($targetUserId, $reason, $duration, $userId);
        
        if ($success) {
            $targetUsername = $targetUser['username'] ?? $targetUser['first_name'] ?? "ID: $targetUserId";
            
            if ($days > 0) {
                // Suspensión temporal
                $expirationText = date('Y-m-d H:i:s', time() + $duration);
                $responseText = "⏸️ <b>Usuario suspendido exitosamente</b>\n\n";
                $responseText .= "👤 <b>Usuario:</b> @$targetUsername\n";
                $responseText .= "🆔 <b>ID:</b> <code>$targetUserId</code>\n";
                $responseText .= "⏰ <b>Tipo:</b> <code>Suspensión temporal</code>\n";
                $responseText .= "📅 <b>Duración:</b> <code>$days días</code>\n";
                $responseText .= "🕐 <b>Expira:</b> <code>$expirationText</code>\n";
                $responseText .= "📝 <b>Motivo:</b> <code>$reason</code>\n\n";
                $responseText .= "🔧 <b>Suspendido por:</b> @$username";
            } else {
                // Baneo permanente
                $responseText = "🔨 <b>Usuario baneado exitosamente</b>\n\n";
                $responseText .= "👤 <b>Usuario:</b> @$targetUsername\n";
                $responseText .= "🆔 <b>ID:</b> <code>$targetUserId</code>\n";
                $responseText .= "⏰ <b>Tipo:</b> <code>Baneo permanente</code>\n";
                $responseText .= "📅 <b>Duración:</b> <code>Permanente</code>\n";
                $responseText .= "🕐 <b>Expira:</b> <code>Nunca</code>\n";
                $responseText .= "📝 <b>Motivo:</b> <code>$reason</code>\n\n";
                $responseText .= "🔧 <b>Baneado por:</b> @$username";
            }
            
            $bot->sendMessage($chatId, $responseText, null, $messageId);
        } else {
            $bot->sendMessage($chatId, "❌ Error al banear al usuario. Inténtalo de nuevo.", null, $messageId);
        }
    }
];
