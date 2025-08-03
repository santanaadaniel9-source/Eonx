<?php

return [
    // Token del bot de Telegram (obtenlo de @BotFather)
    'telegram_token' => '8470498160:AAHdFXMNVeH5yKxfB1_IQ9DoVF6fXrfa5SQ',
    
    // URL base de la API de Telegram
    'telegram_api_url' => 'https://api.telegram.org/bot',
    
    // Configuración del bot
    'bot_settings' => [
        'name' => 'Eonx Chk',
        'version' => '1.0.0',
        'debug' => true,
    ],
    
    // Configuración de polling
    'polling' => [
        'timeout' => 30,
        'limit' => 100,
        'offset' => 0,
    ],
    
    // Comandos habilitados
    'enabled_commands' => [
        'register',
        'start',
        'help',
        'example',
        'me',
        'pay',
        'ban',
        'unban',
        'br',
        'info',
        'reset',
    ],
    
    // Configuración del propietario
    'owner' => [
        'user_id' => 8154373378,
        'username' => 'vNoxz19',
        'bot_name' => 'Eonx Chk'
    ],
    
    // Configuración de base de datos
    'database' => [
        'enabled' => true, // Habilitado para MongoDB local
        'auto_register' => false, // Registro manual con /register
        'default_role' => 'free',
        'default_membership' => 'free'
    ],
    
    // Prefijos de comandos permitidos
    'command_prefixes' => ['/', '.', '!', '#', '$', '%', '&', '*'],
    
    // Configuración de idioma
    'language' => [
        'default' => 'es',
        'available' => ['es'],
    ],
];
