<?php

class LanguageManager {
    private $currentLanguage = 'es';
    private $translations = [];
    private $fallbackLanguage = 'es';
    private $bot;

    public function __construct($bot = null, $language = 'es') {
        $this->bot = $bot;
        $this->currentLanguage = $language;
        $this->loadLanguage($language);
    }

    /**
     * Carga un archivo de idioma
     */
    private function loadLanguage($language) {
        $languageFile = __DIR__ . "/{$language}.json";
        
        if (file_exists($languageFile)) {
            $content = file_get_contents($languageFile);
            $this->translations = json_decode($content, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception("Error al cargar el archivo de idioma: " . json_last_error_msg());
            }
        } else {
            throw new Exception("Archivo de idioma no encontrado: {$languageFile}");
        }
    }

    /**
     * Obtiene una traducción usando notación de puntos
     * Ejemplo: get('commands.start.title', [], $userId)
     */
    public function get($key, $replacements = [], $userId = null) {
        // Si se proporciona userId, intentar obtener su idioma preferido
        if ($userId && $this->bot) {
            $db = $this->bot->getDatabaseManager();
            if ($db && $db->isAvailable()) {
                try {
                    $user = $db->getUser($userId);
                    if ($user && isset($user['lang']) && $user['lang'] !== $this->currentLanguage) {
                        $this->setLanguage($user['lang']);
                    }
                } catch (Exception $e) {
                    // Si hay error, usar idioma por defecto
                }
            }
        }

        $keys = explode('.', $key);
        $value = $this->translations;

        // Navegar por la estructura anidada
        foreach ($keys as $k) {
            if (isset($value[$k])) {
                $value = $value[$k];
            } else {
                // Si no se encuentra la clave, devolver la clave original
                return $key;
            }
        }

        // Si es un array, convertir a string
        if (is_array($value)) {
            $value = implode("\n", $value);
        }

        // Reemplazar placeholders
        if (!empty($replacements)) {
            foreach ($replacements as $placeholder => $replacement) {
                $value = str_replace('{' . $placeholder . '}', $replacement, $value);
            }
        }

        return $value;
    }

    /**
     * Obtiene múltiples traducciones de una sección
     */
    public function getSection($section) {
        $keys = explode('.', $section);
        $value = $this->translations;

        foreach ($keys as $key) {
            if (isset($value[$key])) {
                $value = $value[$key];
            } else {
                return [];
            }
        }

        return is_array($value) ? $value : [];
    }

    /**
     * Cambia el idioma actual
     */
    public function setLanguage($language) {
        if ($language !== $this->currentLanguage) {
            $this->currentLanguage = $language;
            $this->loadLanguage($language);
        }
    }

    /**
     * Obtiene el idioma actual
     */
    public function getCurrentLanguage() {
        return $this->currentLanguage;
    }

    /**
     * Verifica si existe una clave de traducción
     */
    public function has($key) {
        $keys = explode('.', $key);
        $value = $this->translations;

        foreach ($keys as $k) {
            if (isset($value[$k])) {
                $value = $value[$k];
            } else {
                return false;
            }
        }

        return true;
    }

    /**
     * Obtiene todas las traducciones cargadas
     */
    public function getAll() {
        return $this->translations;
    }

    /**
     * Actualiza el idioma de un usuario en la base de datos
     */
    public function setUserLanguage($userId, $language) {
        if (!$this->bot) return false;
        
        $db = $this->bot->getDatabaseManager();
        if (!$db || !$db->isAvailable()) return false;

        try {
            $bulk = new MongoDB\Driver\BulkWrite();
            $bulk->update(
                ['user_id' => $userId],
                [
                    '$set' => [
                        'lang' => $language,
                        'updated_at' => new MongoDB\BSON\UTCDateTime()
                    ]
                ]
            );

            $result = $db->connection->executeBulkWrite('telegram_bot.users', $bulk);
            return $result->getModifiedCount() > 0;
        } catch (Exception $e) {
            return false;
        }
    }
}
