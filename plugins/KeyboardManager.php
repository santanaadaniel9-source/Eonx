<?php

class KeyboardManager {
    private $bot;
    private $keyboards = [];
    private $config;
    private $language;

    public function __construct($bot) {
        $this->bot = $bot;
        $this->config = $bot->getConfig();
        $this->language = $this->config['language']['default'] ?? 'es';
        $this->loadKeyboards();
    }

    /**
     * Carga todos los keyboards desde el archivo JSON
     */
    private function loadKeyboards() {
        $keyboardFile = "keyboards/{$this->language}.json";
        
        if (file_exists($keyboardFile)) {
            try {
                $jsonContent = file_get_contents($keyboardFile);
                $this->keyboards = json_decode($jsonContent, true);
                
                if ($this->keyboards === null) {
                    $this->bot->log("Error: El archivo JSON de keyboards no es válido");
                    $this->keyboards = [];
                } else {
                    $this->bot->log("Keyboards cargados desde JSON: " . count($this->keyboards) . " keyboards disponibles");
                }
            } catch (Exception $e) {
                $this->bot->log("Error cargando keyboards desde JSON: " . $e->getMessage());
                $this->keyboards = [];
            }
        } else {
            $this->bot->log("Archivo de keyboards no encontrado: $keyboardFile");
            $this->keyboards = [];
        }
    }

    /**
     * Obtiene un keyboard específico
     */
    public function getKeyboard($keyboardName, $data = []) {
        if (!isset($this->keyboards[$keyboardName])) {
            $this->bot->log("Keyboard no encontrado: $keyboardName");
            return null;
        }

        $keyboard = $this->keyboards[$keyboardName];
        
        // Procesar variables en los botones si hay datos
        if (!empty($data)) {
            $keyboard = $this->processKeyboardVariables($keyboard, $data);
        }

        return $keyboard;
    }

    /**
     * Procesa variables en los textos de los botones
     */
    private function processKeyboardVariables($keyboard, $data) {
        if (isset($keyboard['inline_keyboard'])) {
            foreach ($keyboard['inline_keyboard'] as &$row) {
                foreach ($row as &$button) {
                    if (isset($button['text'])) {
                        // Reemplazar variables en el texto del botón
                        foreach ($data as $key => $value) {
                            $button['text'] = str_replace('{' . $key . '}', $value, $button['text']);
                        }
                    }
                }
            }
        }
        
        return $keyboard;
    }

    /**
     * Obtiene la lista de keyboards disponibles
     */
    public function getAvailableKeyboards() {
        return array_keys($this->keyboards);
    }

    /**
     * Obtiene información de un keyboard específico
     */
    public function getKeyboardInfo($keyboardName) {
        return $this->keyboards[$keyboardName] ?? null;
    }

    /**
     * Recarga los keyboards desde el archivo JSON
     */
    public function reloadKeyboards() {
        $this->loadKeyboards();
    }
}
