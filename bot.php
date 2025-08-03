<?php

// Cargar autoloader de Composer para MongoDB
if (file_exists('vendor/autoload.php')) {
    require_once 'vendor/autoload.php';
}

class TelegramBot {
    private $token;
    private $apiUrl;
    private $config;
    private $pluginManager;
    private $callbackManager;
    private $keyboardManager;
    private $languageManager;
    private $databaseManager;
    private $lastUpdateId = 0;

    public function __construct($config) {
        $this->config = $config;
        $this->token = $config['telegram_token'];
        $this->apiUrl = $config['telegram_api_url'] . $this->token . '/';
        
        // Limpiar webhooks para evitar conflictos con polling
        $this->deleteWebhook();
        
        // Cargar el gestor de base de datos
        if ($config['database']['enabled']) {
            require_once 'database/DatabaseManager.php';
            $this->databaseManager = new DatabaseManager($config);
        }
        
        // Cargar el gestor de idiomas
        require_once 'lang/LanguageManager.php';
        $this->languageManager = new LanguageManager($this);
        
        // Cargar el gestor de plugins
        require_once 'plugins/PluginManager.php';
        $this->pluginManager = new PluginManager($this);
        
        // Cargar el gestor de callbacks
        require_once 'plugins/CallbackManager.php';
        $this->callbackManager = new CallbackManager($this);
        
        // Cargar el gestor de keyboards
        require_once 'plugins/KeyboardManager.php';
        $this->keyboardManager = new KeyboardManager($this);
    }

    /**
     * Envía una petición a la API de Telegram
     */
    public function apiRequest($method, $parameters = []) {
        $url = $this->apiUrl . $method;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $parameters);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode !== 200) {
            // No mostrar errores para deleteWebhook ya que es normal que falle si no hay webhook
            if ($method !== 'deleteWebhook') {
                // Para error 409 (Conflict), mostrar mensaje más específico
                if ($httpCode === 409) {
                    $this->log("Conflicto detectado (HTTP 409) - posible instancia duplicada del bot");
                } else {
                    $this->log("Error en API request: HTTP $httpCode para método $method");
                }
            }
            return false;
        }
        
        return json_decode($response, true);
    }

    /**
     * Envía un mensaje
     */
    public function sendMessage($chatId, $text, $replyMarkup = null, $replyToMessageId = null) {
        $parameters = [
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML'
        ];
        
        if ($replyMarkup) {
            $parameters['reply_markup'] = json_encode($replyMarkup);
        }
        
        if ($replyToMessageId) {
            $parameters['reply_to_message_id'] = $replyToMessageId;
        }
        
        return $this->apiRequest('sendMessage', $parameters);
    }

    /**
     * Obtiene actualizaciones usando polling
     */
    public function getUpdates() {
        $parameters = [
            'offset' => $this->lastUpdateId + 1,
            'limit' => $this->config['polling']['limit'],
            'timeout' => $this->config['polling']['timeout']
        ];
        
        return $this->apiRequest('getUpdates', $parameters);
    }

    /**
     * Procesa las actualizaciones recibidas
     */
    public function processUpdates($updates) {
        if (!$updates || !isset($updates['result'])) {
            return;
        }

        foreach ($updates['result'] as $update) {
            $this->lastUpdateId = $update['update_id'];
            
            if (isset($update['message'])) {
                $this->processMessage($update['message']);
            } elseif (isset($update['callback_query'])) {
                $this->processCallbackQuery($update['callback_query']);
            }
        }
    }

    /**
     * Procesa un mensaje individual
     */
    private function processMessage($message) {
        $chatId = $message['chat']['id'];
        $text = $message['text'] ?? '';
        $userId = $message['from']['id'];
        $username = $message['from']['username'] ?? 'Sin username';

        // Verificar si es un comando con cualquier prefijo permitido
        $commandPrefixes = $this->config['command_prefixes'];
        $isCommand = false;
        $command = '';
        
        foreach ($commandPrefixes as $prefix) {
            if (strpos($text, $prefix) === 0) {
                $isCommand = true;
                $command = explode(' ', $text)[0];
                $command = str_replace($prefix, '', $command);
                break;
            }
        }

        if ($isCommand && !empty($command)) {
            // Ejecutar el comando a través del plugin manager
            $this->pluginManager->executeCommand($command, $message);
        }
        // Si no es un comando o es texto normal, no responder nada
    }

    /**
     * Inicia el bot con polling
     */
    public function startPolling() {
        $this->log("Bot iniciado - Escuchando mensajes...");
        
        while (true) {
            try {
                $updates = $this->getUpdates();
                $this->processUpdates($updates);
                
                // Pequeña pausa para no sobrecargar la API
                usleep(100000); // 0.1 segundos
                
            } catch (Exception $e) {
                $this->log("Error: " . $e->getMessage());
                sleep(5); // Esperar 5 segundos antes de reintentar
            }
        }
    }

    /**
     * Función de logging simple
     */
    public function log($message) {
        $timestamp = date('Y-m-d H:i:s');
        echo "[$timestamp] $message\n";
    }

    /**
     * Obtiene la configuración
     */
    public function getConfig() {
        return $this->config;
    }

    /**
     * Obtiene el gestor de idiomas
     */
    public function getLanguageManager() {
        return $this->languageManager;
    }

    /**
     * Obtiene el gestor de keyboards
     */
    public function getKeyboardManager() {
        return $this->keyboardManager;
    }

    /**
     * Obtiene el gestor de base de datos
     */
    public function getDatabaseManager() {
        return $this->databaseManager;
    }

    /**
     * Procesa un callback query
     */
    private function processCallbackQuery($callbackQuery) {
        $callbackData = $callbackQuery['data'];
        $username = $callbackQuery['from']['username'] ?? $callbackQuery['from']['first_name'];
        
        // Ejecutar el callback a través del callback manager
        $this->callbackManager->executeCallback($callbackData, $callbackQuery);
    }

    /**
     * Edita un mensaje existente
     */
    public function editMessage($chatId, $messageId, $text, $replyMarkup = null) {
        $parameters = [
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'text' => $text,
            'parse_mode' => 'HTML'
        ];
        
        if ($replyMarkup) {
            $parameters['reply_markup'] = json_encode($replyMarkup);
        }
        
        return $this->apiRequest('editMessageText', $parameters);
    }

    /**
     * Elimina un mensaje
     */
    public function deleteMessage($chatId, $messageId) {
        $parameters = [
            'chat_id' => $chatId,
            'message_id' => $messageId
        ];
        
        return $this->apiRequest('deleteMessage', $parameters);
    }

    /**
     * Responde a un callback query
     */
    public function answerCallbackQuery($callbackQueryId, $text = '') {
        $parameters = [
            'callback_query_id' => $callbackQueryId,
            'text' => $text,
            'show_alert' => false
        ];
        
        return $this->apiRequest('answerCallbackQuery', $parameters);
    }

    /**
     * Elimina webhook para evitar conflictos con polling
     */
    public function deleteWebhook() {
        $parameters = [
            'drop_pending_updates' => true
        ];
        
        $result = $this->apiRequest('deleteWebhook', $parameters);
        if ($result && $result['ok']) {
            $this->log("Webhook eliminado correctamente");
        }
        
        return $result;
    }

    /**
     * Obtiene información del webhook actual
     */
    public function getWebhookInfo() {
        return $this->apiRequest('getWebhookInfo');
    }
}
