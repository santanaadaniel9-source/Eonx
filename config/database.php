<?php

return [
    // Configuración de MongoDB (Local)
    'mongodb' => [
        'connection_string' => 'mongodb://localhost:27017/',
        'database_name' => 'eonx_bot',
        'collections' => [
            'users' => 'users',
            'bans' => 'bans',
            'memberships' => 'memberships',
            'logs' => 'logs'
        ]
    ],
    
    // Configuración de roles
    'roles' => [
        'owner' => [
            'level' => 100,
            'permissions' => ['*'], // Todos los permisos
            'description' => 'Propietario del bot'
        ],
        'admin' => [
            'level' => 90,
            'permissions' => [
                'user.ban', 'user.unban', 'user.promote', 'user.demote',
                'bot.restart', 'bot.stats', 'commands.*'
            ],
            'description' => 'Administrador del bot'
        ],
        'dev' => [
            'level' => 80,
            'permissions' => [
                'bot.debug', 'bot.logs', 'commands.dev', 'user.info'
            ],
            'description' => 'Desarrollador'
        ],
        'mod' => [
            'level' => 70,
            'permissions' => [
                'user.warn', 'user.mute', 'user.info', 'commands.mod'
            ],
            'description' => 'Moderador'
        ],
        'hunter' => [
            'level' => 60,
            'permissions' => [
                'commands.hunt', 'commands.check', 'user.info'
            ],
            'description' => 'Hunter - Acceso a herramientas especiales'
        ],
        'free' => [
            'level' => 10,
            'permissions' => [
                'commands.basic', 'commands.help'
            ],
            'description' => 'Usuario gratuito'
        ]
    ],
    
    // Configuración de membresías/planes
    'memberships' => [
        'free' => [
            'name' => 'Plan Gratuito',
            'price' => 0,
            'duration_days' => 0, // Ilimitado
            'features' => [
                'basic_commands' => true,
                'daily_limit' => 10,
                'support' => false
            ]
        ],
        'premium' => [
            'name' => 'Plan Premium',
            'price' => 9.99,
            'duration_days' => 30,
            'features' => [
                'all_commands' => true,
                'daily_limit' => 1000,
                'support' => true,
                'priority' => true
            ]
        ],
        'vip' => [
            'name' => 'Plan VIP',
            'price' => 19.99,
            'duration_days' => 30,
            'features' => [
                'all_commands' => true,
                'daily_limit' => -1, // Ilimitado
                'support' => true,
                'priority' => true,
                'exclusive_features' => true
            ]
        ]
    ],
    
    // Configuración de sistema de ban
    'ban_system' => [
        'default_ban_duration' => 86400, // 24 horas en segundos
        'max_warnings' => 3,
        'ban_reasons' => [
            'spam' => 'Envío de spam',
            'abuse' => 'Abuso del sistema',
            'violation' => 'Violación de términos',
            'flood' => 'Flood de comandos',
            'other' => 'Otros motivos'
        ]
    ]
];
