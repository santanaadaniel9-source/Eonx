<?php

class PluginManager {
    private $bot;
    private $commands = [];
    private $config;

    public function __construct($bot) {
        $this->bot = $bot;
        $this->config = $bot->getConfig();
        $this->loadPlugins();
    }

    /**
     * Carga todos los plugins disponibles
     */
    private function loadPlugins() {
        $pluginDirs = ['plugins/user', 'plugins/admin'];
        
        foreach ($pluginDirs as $dir) {
            if (is_dir($dir)) {
                $this->loadPluginsFromDirectory($dir);
            }
        }
        
        $this->bot->log("Plugins cargados: " . count($this->commands) . " comandos disponibles");
    }

    /**
     * Carga plugins desde un directorio específico
     */
    private function loadPluginsFromDirectory($directory) {
        $files = glob($directory . '/*.php');
        
        foreach ($files as $file) {
            try {
                $plugin = include $file;
                
                if (is_array($plugin) && isset($plugin['command'])) {
                    $commandName = $plugin['command'];
                    
                    // Verificar si el comando está habilitado en la configuración
                    if (in_array($commandName, $this->config['enabled_commands'])) {
                        $this->commands[$commandName] = $plugin;
                        $this->bot->log("Plugin cargado: /$commandName");
                    }
                }
            } catch (Exception $e) {
                $this->bot->log("Error cargando plugin $file: " . $e->getMessage());
            }
        }
    }

    /**
     * Ejecuta un comando específico
     */
    public function executeCommand($commandName, $message) {
        $chatId = $message['chat']['id'];
        $userId = $message['from']['id'];
        $username = $message['from']['username'] ?? null;
        $firstName = $message['from']['first_name'] ?? null;
        $lastName = $message['from']['last_name'] ?? null;
        
        // PRIMERO: Verificar si el comando existe
        if (!isset($this->commands[$commandName])) {
            // No responder nada si el comando no existe
            return false;
        }

        $command = $this->commands[$commandName];
        
        // SEGUNDO: Verificar base de datos y registro de usuario (solo para comandos existentes)
        $db = $this->bot->getDatabaseManager();
        if ($db && $db->isAvailable()) {
            // Si no es el comando register, verificar que el usuario esté registrado
            if ($commandName !== 'register') {
                $user = $db->getUser($userId);
                if (!$user) {
                    $notRegisteredMessage = "🚫 <b>No estás registrado</b>\n\n";
                    $notRegisteredMessage .= "Para poder usar los comandos del bot, primero debes registrarte.\n\n";
                    $notRegisteredMessage .= "✅ Usa <code>/register</code> para registrarte en la base de datos.";
                    
                    $this->bot->sendMessage($chatId, $notRegisteredMessage, null, $message['message_id']);
                    return false;
                }
                
                // Verificar si el usuario está baneado
                if ($db->isUserBanned($userId)) {
                    // Obtener información detallada del ban
                    $userInfo = $db->getUser($userId);
                    $banInfo = $userInfo['ban_info'] ?? null;
                    
                    // Convertir a array si es objeto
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
                        $banMessage = "⏸️ <b>Usuario Suspendido</b>\n\n";
                        $banMessage .= "📝 <b>Motivo:</b> " . ($banInfo['reason'] ?? 'No especificado') . "\n";
                        $banMessage .= "⏰ <b>Tipo:</b> Suspensión temporal\n";
                        if ($timeRemaining) {
                            $banMessage .= "🕐 <b>Tiempo restante:</b> $timeRemaining\n";
                        }
                        $banMessage .= "📅 <b>Expira:</b> " . date('Y-m-d H:i:s', $expiresAt) . "\n";
                        $banMessage .= "👮 <b>Suspendido por:</b> $adminInfo\n";
                    } else {
                        $banMessage = "🚫 <b>Usuario Baneado</b>\n\n";
                        $banMessage .= "📝 <b>Motivo:</b> " . ($banInfo['reason'] ?? 'No especificado') . "\n";
                        $banMessage .= "⏰ <b>Duración:</b> Permanente\n";
                        $banMessage .= "👮 <b>Baneado por:</b> $adminInfo\n";
                    }
                    
                    $banMessage .= "\n📞 Contacta a un administrador si crees que esto es un error.";
                    
                    $this->bot->sendMessage($chatId, $banMessage, null, $message['message_id']);
                    return false;
                }
                
                // Verificar límite diario
                if ($db->hasExceededDailyLimit($userId)) {
                    $membership = $user['membership'] ?? 'free';
                    
                    $limitMessage = "⚠️ <b>Límite Diario Alcanzado</b>\n\n";
                    $limitMessage .= "Has alcanzado tu límite diario de comandos para el plan <b>$membership</b>.\n\n";
                    $limitMessage .= "💎 Considera actualizar tu membresía para obtener más comandos diarios.";
                    
                    $this->bot->sendMessage($chatId, $limitMessage, null, $message['message_id']);
                    return false;
                }
                
                // Incrementar uso diario
                $db->incrementDailyUsage($userId);
            }
            
            // Verificar permisos
            $requiredPermission = $command['permission'] ?? 'commands.basic';
            // Los comandos públicos no requieren verificación de permisos
            if ($requiredPermission !== 'public' && !$db->hasPermission($userId, $requiredPermission)) {
                $this->bot->sendMessage($chatId, "❌ No tienes permisos para ejecutar este comando.", null, $message['message_id']);
                return false;
            }
        }
        
        try {
            // Verificar si el comando tiene una función de ejecución
            if (isset($command['execute']) && is_callable($command['execute'])) {
                $command['execute']($this->bot, $message);
                return true;
            } else {
                $this->bot->log("Error: El comando /$commandName no tiene función de ejecución válida");
                return false;
            }
        } catch (Exception $e) {
            $this->bot->log("Error ejecutando comando /$commandName: " . $e->getMessage());
            // No enviar mensaje de error al usuario, solo loggear
            return false;
        }
    }

    /**
     * Obtiene la lista de comandos disponibles
     */
    public function getAvailableCommands() {
        return array_keys($this->commands);
    }

    /**
     * Obtiene información de un comando específico
     */
    public function getCommandInfo($commandName) {
        return $this->commands[$commandName] ?? null;
    }

    /**
     * Genera texto de ayuda con todos los comandos
     */
    public function generateHelpText() {
        $helpText = "🤖 <b>Comandos disponibles:</b>\n\n";
        
        foreach ($this->commands as $commandName => $command) {
            $description = $command['description'] ?? 'Sin descripción';
            $helpText .= "/$commandName - $description\n";
        }
        
        return $helpText;
    }
}
