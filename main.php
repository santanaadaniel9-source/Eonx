<?php

/**
 * Bot de Telegram en PHP
 * Archivo principal para ejecutar el bot localmente
 * 
 * Uso: php main.php
 */

// Mostrar errores para debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Verificar que PHP tenga cURL habilitado
if (!extension_loaded('curl')) {
    die("❌ Error: La extensión cURL no está habilitada en PHP.\n");
}

echo "🤖 Iniciando Bot de Telegram PHP...\n";
echo "=====================================\n";

// Cargar configuración
if (!file_exists('config/config.php')) {
    die("❌ Error: No se encontró el archivo config/config.php\n");
}

$config = require 'config/config.php';

// Verificar que el token esté configurado
if ($config['telegram_token'] === 'TU_TOKEN_AQUI') {
    echo "⚠️  ADVERTENCIA: Necesitas configurar tu token de Telegram\n";
    echo "📝 Pasos para obtener el token:\n";
    echo "   1. Habla con @BotFather en Telegram\n";
    echo "   2. Usa el comando /newbot\n";
    echo "   3. Sigue las instrucciones\n";
    echo "   4. Copia el token en config/config.php\n";
    echo "   5. Ejecuta nuevamente: php main.php\n\n";
    die("❌ Token no configurado. Configura el token y vuelve a ejecutar.\n");
}

// Cargar la clase del bot
if (!file_exists('bot.php')) {
    die("❌ Error: No se encontró el archivo bot.php\n");
}

require_once 'bot.php';

try {
    // Crear instancia del bot
    $bot = new TelegramBot($config);
    
    echo "✅ Bot configurado correctamente\n";
    echo "🔧 Configuración cargada\n";
    echo "📡 Token: " . substr($config['telegram_token'], 0, 10) . "...\n";
    echo "🎯 Nombre: " . $config['bot_settings']['name'] . "\n";
    echo "📦 Versión: " . $config['bot_settings']['version'] . "\n";
    echo "=====================================\n";
    
    // Verificar conexión con Telegram
    echo "🔍 Verificando conexión con Telegram...\n";
    $me = $bot->apiRequest('getMe');
    
    if ($me && $me['ok']) {
        $botInfo = $me['result'];
        echo "✅ Conexión exitosa!\n";
        echo "🤖 Bot: @" . $botInfo['username'] . " (" . $botInfo['first_name'] . ")\n";
        echo "🆔 ID: " . $botInfo['id'] . "\n";
        echo "=====================================\n";
    } else {
        die("❌ Error: No se pudo conectar con Telegram. Verifica tu token.\n");
    }
    
    // Iniciar el bot con polling
    echo "🚀 Iniciando polling...\n";
    echo "💡 El bot está escuchando mensajes\n";
    echo "⏹️  Presiona Ctrl+C para detener\n";
    echo "=====================================\n\n";
    
    $bot->startPolling();
    
} catch (Exception $e) {
    echo "❌ Error fatal: " . $e->getMessage() . "\n";
    echo "📍 Archivo: " . $e->getFile() . "\n";
    echo "📍 Línea: " . $e->getLine() . "\n";
    
    if ($config['bot_settings']['debug']) {
        echo "\n🐛 Stack trace:\n";
        echo $e->getTraceAsString() . "\n";
    }
    
    exit(1);
}
