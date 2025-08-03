<?php

class CallbackManager {
    private $bot;
    private $callbacks = [];
    private $config;

    public function __construct($bot) {
        $this->bot = $bot;
        $this->config = $bot->getConfig();
        $this->loadCallbacks();
    }

    /**
     * Carga todos los callbacks disponibles
     */
    private function loadCallbacks() {
        $callbackDirs = ['plugins/callbacks'];
        
        foreach ($callbackDirs as $dir) {
            if (is_dir($dir)) {
                $this->loadCallbacksFromDirectory($dir);
            }
        }
        
        $this->bot->log("Callbacks cargados: " . count($this->callbacks) . " callbacks disponibles");
    }

    /**
     * Carga callbacks desde un directorio específico
     */
    private function loadCallbacksFromDirectory($directory) {
        $files = glob($directory . '/*.php');
        
        foreach ($files as $file) {
            try {
                $callback = include $file;
                
                if (is_array($callback) && isset($callback['callback_data'])) {
                    $callbackData = $callback['callback_data'];
                    $this->callbacks[$callbackData] = $callback;
                    $this->bot->log("Callback cargado: $callbackData");
                }
            } catch (Exception $e) {
                $this->bot->log("Error cargando callback $file: " . $e->getMessage());
            }
        }
    }

    /**
     * Ejecuta un callback específico
     */
    public function executeCallback($callbackData, $callbackQuery) {
        if (!isset($this->callbacks[$callbackData])) {
            // Responder al callback query sin texto para evitar alertas, incluso si no existe
            $this->bot->answerCallbackQuery($callbackQuery['id'], '');
            return false;
        }

        $callback = $this->callbacks[$callbackData];
        
        try {
            // Verificar si el callback tiene una función de ejecución
            if (isset($callback['execute']) && is_callable($callback['execute'])) {
                $callback['execute']($this->bot, $callbackQuery);
                return true;
            } else {
                $this->bot->log("Error: El callback $callbackData no tiene función de ejecución válida");
                // Responder al callback query sin texto para evitar alertas
                $this->bot->answerCallbackQuery($callbackQuery['id'], '');
                return false;
            }
        } catch (Exception $e) {
            $this->bot->log("Error ejecutando callback $callbackData: " . $e->getMessage());
            // Responder al callback query sin texto para evitar alertas
            $this->bot->answerCallbackQuery($callbackQuery['id'], '');
            return false;
        }
    }

    /**
     * Obtiene la lista de callbacks disponibles
     */
    public function getAvailableCallbacks() {
        return array_keys($this->callbacks);
    }

    /**
     * Obtiene información de un callback específico
     */
    public function getCallbackInfo($callbackData) {
        return $this->callbacks[$callbackData] ?? null;
    }
}
