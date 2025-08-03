<?php

return [
    'command' => 'register',
    'description' => 'Registrarse en la base de datos del bot',
    'usage' => '/register',
    'permission' => 'public', // Comando público, no requiere permisos
    'execute' => function($bot, $message) {
        $chatId = $message['chat']['id'];
        $messageId = $message['message_id'];
        $userId = $message['from']['id'];
        $username = $message['from']['username'] ?? null;
        $firstName = $message['from']['first_name'] ?? null;
        $lastName = $message['from']['last_name'] ?? null;
        
        // Obtener el gestor de base de datos
        $db = $bot->getDatabaseManager();
        
        if (!$db || !$db->isAvailable()) {
            $bot->sendMessage($chatId, "❌ <b>Base de datos no disponible</b>\n\nEl sistema de registro no está disponible en este momento.", null, $messageId);
            return;
        }
        
        // Verificar si el usuario ya está registrado
        $existingUser = $db->getUser($userId);
        if ($existingUser) {
            $role = $existingUser['role'];
            $membership = $existingUser['membership'];
            $registeredDate = $existingUser['created_at']; // Ya es un string en formato Y-m-d H:i:s
            
            $responseText = "ℹ️ <b>Ya estás registrado</b>\n\n";
            $responseText .= "👤 <b>Usuario:</b> @" . ($username ?: 'Sin username') . "\n";
            $responseText .= "🎭 <b>Rol:</b> $role\n";
            $responseText .= "💎 <b>Membresía:</b> $membership\n";
            $responseText .= "📅 <b>Registrado:</b> $registeredDate\n\n";
            $responseText .= "✅ Puedes usar todos los comandos disponibles para tu rol.";
            
            $bot->sendMessage($chatId, $responseText, null, $messageId);
            return;
        }
        
        // Registrar nuevo usuario
        $result = $db->registerUser($userId, $username, $firstName, $lastName);
        
        if ($result) {
            // Obtener el usuario recién registrado
            $user = $db->getUser($userId);
            $role = $user['role'];
            $membership = $user['membership'];
            
            $responseText = "🎉 <b>¡Registro Exitoso!</b>\n\n";
            $responseText .= "👤 <b>Usuario:</b> @" . ($username ?: 'Sin username') . "\n";
            $responseText .= "🎭 <b>Rol asignado:</b> $role\n";
            $responseText .= "💎 <b>Membresía:</b> $membership\n\n";
            
            if ($role === 'owner') {
                $responseText .= "👑 <b>¡Bienvenido Owner!</b>\n";
                $responseText .= "Tienes acceso completo a todas las funciones del bot.\n\n";
            } else {
                $responseText .= "🆓 <b>Cuenta gratuita creada</b>\n";
                $responseText .= "• Límite diario: 10 comandos\n";
                $responseText .= "• Acceso a comandos básicos\n\n";
            }
            
            $responseText .= "✅ <b>¡Ya puedes usar todos los comandos disponibles!</b>\n";
            $responseText .= "Usa /help para ver la lista de comandos.";
            
            $bot->sendMessage($chatId, $responseText, null, $messageId);
        } else {
            $bot->sendMessage($chatId, "❌ <b>Error en el registro</b>\n\nNo se pudo completar tu registro. Inténtalo de nuevo más tarde.", null, $messageId);
        }
    }
];
