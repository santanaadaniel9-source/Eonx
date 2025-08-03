<?php

/**
 * DatabaseManager para MongoDB REAL
 * Conexión directa a MongoDB sin dependencias problemáticas
 */
class DatabaseManager {
    private $config;
    private $connection;
    private $database;
    private $collection;
    private $available = false;

    public function __construct($config) {
        $this->config = $config;
        $this->connect();
    }

    /**
     * Conecta a MongoDB usando extensión nativa
     */
    private function connect() {
        try {
            // Verificar si la extensión MongoDB está disponible
            if (!extension_loaded('mongodb')) {
                $this->available = false;
                $this->log("❌ Extensión MongoDB no encontrada. Instala: php_mongodb.dll");
                $this->log("⚠️ Bot funcionará sin base de datos (modo limitado)");
                return;
            }

            // Conectar usando Manager nativo
            $this->connection = new MongoDB\Driver\Manager('mongodb://localhost:27017');
            
            // Probar conexión con ping
            $command = new MongoDB\Driver\Command(['ping' => 1]);
            $this->connection->executeCommand('admin', $command);
            
            $this->available = true;
            $this->log("✅ DatabaseManager MongoDB nativo conectado - localhost:27017");
            
        } catch (Exception $e) {
            $this->available = false;
            $this->log("❌ Error conectando a MongoDB: " . $e->getMessage());
            $this->log("💡 Solución: Inicia MongoDB con: mongod --dbpath C:\\data\\db");
            $this->log("⚠️ Bot funcionará sin base de datos (modo limitado)");
        }
    }

    /**
     * Verifica si la base de datos está disponible
     */
    public function isAvailable() {
        return $this->available;
    }

    /**
     * Registra un nuevo usuario
     */
    public function registerUser($userId, $username = null, $firstName = null, $lastName = null) {
        if (!$this->isAvailable()) {
            return false; // Modo limitado sin DB
        }

        try {
            // Verificar si es el owner
            $isOwner = ($userId == ($this->config['owner']['user_id'] ?? 0));
            $role = $isOwner ? 'owner' : ($this->config['database']['default_role'] ?? 'free');
            $membership = $isOwner ? 'vip' : ($this->config['database']['default_membership'] ?? 'free');

            $userData = [
                '_id' => new MongoDB\BSON\ObjectId(),
                'user_id' => $userId,
                'username' => $username,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'role' => $role,
                'membership' => $membership,
                'lang' => 'es', // Idioma predeterminado
                'permissions' => $this->getPermissionsForRole($role),
                'daily_usage' => [
                    'date' => date('Y-m-d'),
                    'count' => 0,
                    'limit' => $this->getDailyLimit($membership)
                ],
                'banned' => false,
                'ban_info' => null,
                'created_at' => new MongoDB\BSON\UTCDateTime(),
                'updated_at' => new MongoDB\BSON\UTCDateTime()
            ];

            // Usar upsert para actualizar si existe o crear si no existe
            $bulk = new MongoDB\Driver\BulkWrite();
            $bulk->update(
                ['user_id' => $userId],
                ['$set' => $userData],
                ['upsert' => true]
            );

            $result = $this->connection->executeBulkWrite('telegram_bot.users', $bulk);
            $success = $result->getUpsertedCount() > 0 || $result->getModifiedCount() > 0;
            
            if ($success) {
                $this->log("✅ Usuario registrado: $userId ($username) - Rol: $role");
            }
            
            return $success;

        } catch (Exception $e) {
            $this->log("❌ Error registrando usuario: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene información de un usuario por ID
     */
    public function getUser($userId) {
        if (!$this->isAvailable()) {
            return null; // Modo limitado sin DB
        }

        try {
            $query = new MongoDB\Driver\Query(['user_id' => $userId]);
            $cursor = $this->connection->executeQuery('telegram_bot.users', $query);
            
            foreach ($cursor as $document) {
                // Convertir MongoDB document a array
                $userData = (array) $document;
                
                // Convertir fechas MongoDB a strings
                if (isset($userData['created_at']) && $userData['created_at'] instanceof MongoDB\BSON\UTCDateTime) {
                    $userData['created_at'] = $userData['created_at']->toDateTime()->format('Y-m-d H:i:s');
                }
                if (isset($userData['updated_at']) && $userData['updated_at'] instanceof MongoDB\BSON\UTCDateTime) {
                    $userData['updated_at'] = $userData['updated_at']->toDateTime()->format('Y-m-d H:i:s');
                }
                
                return $userData;
            }
            
            return null;

        } catch (Exception $e) {
            $this->log("❌ Error obteniendo usuario: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Obtiene información de un usuario por username
     */
    public function getUserByUsername($username) {
        if (!$this->isAvailable()) {
            return null; // Modo limitado sin DB
        }

        try {
            // Remover @ si está presente
            $username = ltrim($username, '@');
            
            $query = new MongoDB\Driver\Query(['username' => $username]);
            $cursor = $this->connection->executeQuery('telegram_bot.users', $query);
            
            foreach ($cursor as $document) {
                // Convertir MongoDB document a array
                $userData = (array) $document;
                
                // Convertir fechas MongoDB a strings
                if (isset($userData['created_at']) && $userData['created_at'] instanceof MongoDB\BSON\UTCDateTime) {
                    $userData['created_at'] = $userData['created_at']->toDateTime()->format('Y-m-d H:i:s');
                }
                if (isset($userData['updated_at']) && $userData['updated_at'] instanceof MongoDB\BSON\UTCDateTime) {
                    $userData['updated_at'] = $userData['updated_at']->toDateTime()->format('Y-m-d H:i:s');
                }
                
                return $userData;
            }
            
            return null;

        } catch (Exception $e) {
            $this->log("❌ Error obteniendo usuario por username: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Busca un usuario por ID o username
     */
    public function findUser($identifier) {
        if (!$this->isAvailable()) {
            return null; // Modo limitado sin DB
        }

        // Si es numérico, buscar por ID
        if (is_numeric($identifier)) {
            return $this->getUser(intval($identifier));
        }
        
        // Si no es numérico, buscar por username
        return $this->getUserByUsername($identifier);
    }

    /**
     * Verifica si un usuario está baneado
     */
    public function isUserBanned($userId) {
        if (!$this->isAvailable()) return false;

        try {
            $user = $this->getUser($userId);
            if (!$user || !$user['banned']) {
                return false;
            }

            // Convertir ban_info a array si es un objeto
            $banInfo = $user['ban_info'] ?? null;
            if (is_object($banInfo)) {
                $banInfo = (array) $banInfo;
            }

            // Verificar si el ban ha expirado
            if ($banInfo && isset($banInfo['expires_at'])) {
                $expiresAt = strtotime($banInfo['expires_at']);
                if ($expiresAt && time() > $expiresAt) {
                    // Ban expirado, desbanear automáticamente
                    $this->unbanUser($userId);
                    return false;
                }
            }

            return true;

        } catch (Exception $e) {
            $this->log("❌ Error verificando ban de usuario: " . $e->getMessage());
            return false; // En caso de error, asumir que no está baneado
        }
    }

    /**
     * Banea a un usuario
     */
    public function banUser($userId, $reason = 'other', $duration = null, $bannedBy = null) {
        if (!$this->isAvailable()) {
            return false; // Modo limitado sin DB
        }

        try {
            $expiresAt = null;
            if ($duration) {
                $expiresAt = date('Y-m-d H:i:s', time() + $duration);
            }

            // Obtener información del admin que banea
            $adminInfo = null;
            if ($bannedBy) {
                $adminUser = $this->getUser($bannedBy);
                if ($adminUser) {
                    $adminInfo = [
                        'user_id' => $bannedBy,
                        'username' => $adminUser['username'] ?? null,
                        'first_name' => $adminUser['first_name'] ?? null
                    ];
                }
            }

            $bulk = new MongoDB\Driver\BulkWrite();
            $bulk->update(
                ['user_id' => $userId],
                [
                    '$set' => [
                        'banned' => true,
                        'ban_info' => [
                            'reason' => $reason,
                            'banned_by' => $bannedBy,
                            'banned_by_info' => $adminInfo,
                            'banned_at' => date('Y-m-d H:i:s'),
                            'expires_at' => $expiresAt
                        ],
                        'updated_at' => new MongoDB\BSON\UTCDateTime()
                    ]
                ]
            );

            $result = $this->connection->executeBulkWrite('telegram_bot.users', $bulk);
            return $result->getModifiedCount() > 0;

        } catch (Exception $e) {
            $this->log("❌ Error baneando usuario: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Desbanea a un usuario
     */
    public function unbanUser($userId) {
        if (!$this->isAvailable()) {
            return false; // Modo limitado sin DB
        }

        try {
            $bulk = new MongoDB\Driver\BulkWrite();
            $bulk->update(
                ['user_id' => $userId],
                [
                    '$set' => [
                        'banned' => false,
                        'updated_at' => new MongoDB\BSON\UTCDateTime()
                    ],
                    '$unset' => [
                        'ban_info' => ''
                    ]
                ]
            );

            $result = $this->connection->executeBulkWrite('telegram_bot.users', $bulk);
            return $result->getModifiedCount() > 0;

        } catch (Exception $e) {
            $this->log("❌ Error desbaneando usuario: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Establece el rol de un usuario
     */
    public function setUserRole($userId, $role) {
        if (!$this->isAvailable()) {
            return false; // Modo limitado sin DB
        }

        try {
            $bulk = new MongoDB\Driver\BulkWrite();
            $bulk->update(
                ['user_id' => $userId],
                [
                    '$set' => [
                        'role' => $role,
                        'permissions' => $this->getPermissionsForRole($role),
                        'updated_at' => new MongoDB\BSON\UTCDateTime()
                    ]
                ]
            );

            $result = $this->connection->executeBulkWrite('telegram_bot.users', $bulk);
            return $result->getModifiedCount() > 0;

        } catch (Exception $e) {
            $this->log("❌ Error estableciendo rol: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Verifica si un usuario tiene un permiso específico
     */
    public function hasPermission($userId, $permission) {
        if (!$this->isAvailable()) return false;

        $user = $this->getUser($userId);
        if (!$user) {
            return false;
        }

        // El owner siempre tiene todos los permisos
        if ($userId == ($this->config['owner']['user_id'] ?? 0)) {
            return true;
        }

        $permissions = $user['permissions'] ?? [];
        
        // Verificar permiso exacto
        if (in_array($permission, $permissions)) {
            return true;
        }

        // Verificar wildcards
        return $this->matchesWildcard($permission, $permissions);
    }

    /**
     * Incrementa el uso diario de un usuario
     */
    public function incrementDailyUsage($userId) {
        if (!$this->isAvailable()) {
            return false; // Modo limitado sin DB
        }

        try {
            $today = date('Y-m-d');
            $user = $this->getUser($userId);
            
            if (!$user) return false;

            // Convertir daily_usage a array si es un objeto
            $dailyUsage = $user['daily_usage'] ?? [];
            if (is_object($dailyUsage)) {
                $dailyUsage = (array) $dailyUsage;
            }

            // Resetear contador si es un nuevo día
            if (!isset($dailyUsage['date']) || $dailyUsage['date'] !== $today) {
                $dailyUsage = [
                    'date' => $today,
                    'count' => 0,
                    'limit' => $this->getDailyLimit($user['membership'] ?? 'free')
                ];
            }

            $dailyUsage['count']++;

            $bulk = new MongoDB\Driver\BulkWrite();
            $bulk->update(
                ['user_id' => $userId],
                [
                    '$set' => [
                        'daily_usage' => $dailyUsage,
                        'updated_at' => new MongoDB\BSON\UTCDateTime()
                    ]
                ]
            );

            $result = $this->connection->executeBulkWrite('telegram_bot.users', $bulk);
            return $result->getModifiedCount() > 0;

        } catch (Exception $e) {
            $this->log("❌ Error incrementando uso diario: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Verifica si un usuario ha excedido su límite diario
     */
    public function hasExceededDailyLimit($userId) {
        if (!$this->isAvailable()) return false;

        $user = $this->getUser($userId);
        if (!$user) {
            return false;
        }

        // El owner no tiene límites
        if ($userId == ($this->config['owner']['user_id'] ?? 0)) {
            return false;
        }

        // Convertir daily_usage a array si es un objeto
        $dailyUsage = $user['daily_usage'] ?? [];
        if (is_object($dailyUsage)) {
            $dailyUsage = (array) $dailyUsage;
        }
        
        $today = date('Y-m-d');

        // Si no hay datos de hoy, no ha excedido el límite
        if (!isset($dailyUsage['date']) || $dailyUsage['date'] !== $today) {
            return false;
        }

        $count = $dailyUsage['count'] ?? 0;
        $limit = $dailyUsage['limit'] ?? 10;

        return $count >= $limit;
    }

    /**
     * Establece la membresía de un usuario con fecha de expiración
     */
    public function setUserMembership($userId, $membership, $expirationTime = null) {
        if (!$this->isAvailable()) {
            return false; // Modo limitado sin DB
        }

        try {
            $updateData = [
                'membership' => $membership,
                'updated_at' => new MongoDB\BSON\UTCDateTime()
            ];

            if ($expirationTime) {
                $updateData['membership_expires_at'] = $expirationTime;
            } else {
                // Si no hay tiempo de expiración, remover el campo
                $updateData['membership_expires_at'] = null;
            }

            $bulk = new MongoDB\Driver\BulkWrite();
            $bulk->update(
                ['user_id' => $userId],
                ['$set' => $updateData]
            );

            $result = $this->connection->executeBulkWrite('telegram_bot.users', $bulk);
            $success = $result->getModifiedCount() > 0;
            
            if ($success) {
                $this->log("✅ Membresía actualizada: Usuario $userId -> $membership" . 
                          ($expirationTime ? " (expira: " . date('Y-m-d H:i:s', $expirationTime) . ")" : ""));
            }
            
            return $success;

        } catch (Exception $e) {
            $this->log("❌ Error estableciendo membresía: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Verifica y actualiza membresías expiradas
     */
    public function checkExpiredMemberships() {
        if (!$this->isAvailable()) {
            return 0; // Modo limitado sin DB
        }

        try {
            $currentTime = time();
            
            // Buscar usuarios con membresías expiradas
            $query = new MongoDB\Driver\Query([
                'membership' => ['$ne' => 'free'],
                'membership_expires_at' => ['$lte' => $currentTime]
            ]);
            
            $cursor = $this->connection->executeQuery('telegram_bot.users', $query);
            $expiredUsers = [];
            
            foreach ($cursor as $document) {
                $expiredUsers[] = (array) $document;
            }

            // Actualizar usuarios expirados a free
            if (!empty($expiredUsers)) {
                $bulk = new MongoDB\Driver\BulkWrite();
                
                foreach ($expiredUsers as $user) {
                    $bulk->update(
                        ['user_id' => $user['user_id']],
                        [
                            '$set' => [
                                'membership' => 'free',
                                'updated_at' => new MongoDB\BSON\UTCDateTime()
                            ],
                            '$unset' => [
                                'membership_expires_at' => ''
                            ]
                        ]
                    );
                }

                $result = $this->connection->executeBulkWrite('telegram_bot.users', $bulk);
                $updatedCount = $result->getModifiedCount();
                
                if ($updatedCount > 0) {
                    $this->log("⏰ Membresías expiradas actualizadas: $updatedCount usuarios -> free");
                }
                
                return $updatedCount;
            }
            
            return 0;

        } catch (Exception $e) {
            $this->log("❌ Error verificando membresías expiradas: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Obtiene el tiempo restante de membresía de un usuario
     */
    public function getMembershipTimeRemaining($userId) {
        if (!$this->isAvailable()) {
            return null;
        }

        $user = $this->getUser($userId);
        if (!$user || $user['membership'] === 'free') {
            return null;
        }

        $expiresAt = $user['membership_expires_at'] ?? null;
        if (!$expiresAt) {
            return null; // Membresía permanente
        }

        $currentTime = time();
        $timeRemaining = $expiresAt - $currentTime;

        if ($timeRemaining <= 0) {
            // Membresía expirada, actualizar automáticamente
            $this->setUserMembership($userId, 'free');
            return null;
        }

        return $timeRemaining;
    }

    /**
     * Formatea el tiempo restante en formato legible
     */
    public function formatTimeRemaining($seconds) {
        if ($seconds <= 0) {
            return "Expirado";
        }

        $days = floor($seconds / 86400);
        $hours = floor(($seconds % 86400) / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $secs = $seconds % 60;

        return "{$days} días {$hours} horas {$minutes} minutos {$secs} segundos";
    }

    /**
     * Actualiza múltiples campos de un usuario
     */
    public function updateUserData($userId, $updateData) {
        if (!$this->isAvailable()) {
            return false; // Modo limitado sin DB
        }

        try {
            $bulk = new MongoDB\Driver\BulkWrite();
            $bulk->update(
                ['user_id' => $userId],
                ['$set' => array_merge($updateData, [
                    'updated_at' => new MongoDB\BSON\UTCDateTime()
                ])]
            );

            $result = $this->connection->executeBulkWrite('telegram_bot.users', $bulk);
            return $result->getModifiedCount() > 0;

        } catch (Exception $e) {
            $this->log("❌ Error actualizando datos de usuario: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene estadísticas generales
     */
    public function getStats() {
        if (!$this->isAvailable()) {
            return [
                'total_users' => 0,
                'banned_users' => 0,
                'active_users' => 0,
                'roles' => [],
                'memberships' => []
            ]; // Modo limitado sin DB
        }

        try {
            $pipeline = [
                [
                    '$group' => [
                        '_id' => null,
                        'total_users' => ['$sum' => 1],
                        'banned_users' => [
                            '$sum' => [
                                '$cond' => [['$eq' => ['$banned', true]], 1, 0]
                            ]
                        ],
                        'roles' => ['$push' => '$role'],
                        'memberships' => ['$push' => '$membership']
                    ]
                ]
            ];

            $command = new MongoDB\Driver\Command([
                'aggregate' => 'users',
                'pipeline' => $pipeline,
                'cursor' => new stdClass()
            ]);

            $cursor = $this->connection->executeCommand('telegram_bot', $command);
            $result = $cursor->toArray();
            
            if (empty($result)) {
                return [
                    'total_users' => 0,
                    'banned_users' => 0,
                    'active_users' => 0,
                    'roles' => [],
                    'memberships' => []
                ];
            }

            $stats = (array) $result[0];
            
            // Contar roles y membresías
            $roleCounts = array_count_values($stats['roles']);
            $membershipCounts = array_count_values($stats['memberships']);

            return [
                'total_users' => $stats['total_users'],
                'banned_users' => $stats['banned_users'],
                'active_users' => $stats['total_users'] - $stats['banned_users'],
                'roles' => $roleCounts,
                'memberships' => $membershipCounts
            ];

        } catch (Exception $e) {
            $this->log("❌ Error obteniendo estadísticas: " . $e->getMessage());
            return [
                'total_users' => 0,
                'banned_users' => 0,
                'active_users' => 0,
                'roles' => [],
                'memberships' => []
            ];
        }
    }

    // Métodos privados

    private function getPermissionsForRole($role) {
        $rolePermissions = [
            'owner' => ['*'],
            'admin' => ['commands.*', 'admin.*'],
            'seller' => ['commands.*', 'admin.pay'],
            'dev' => ['commands.*', 'dev.*', 'admin.pay', 'admin.ban'],
            'hunter' => ['commands.basic', 'commands.help', 'commands.hunt', 'admin.pay', 'admin.ban'],
            'mod' => ['commands.*', 'mod.*'],
            'free' => ['commands.basic', 'commands.help']
        ];

        return $rolePermissions[$role] ?? $rolePermissions['free'];
    }

    private function getDailyLimit($membership) {
        $limits = [
            'free' => 10,
            'premium' => 1000,
            'vip' => 999999
        ];

        return $limits[$membership] ?? $limits['free'];
    }

    private function matchesWildcard($permission, $permissions) {
        foreach ($permissions as $perm) {
            if (strpos($perm, '*') !== false) {
                $pattern = str_replace('*', '.*', $perm);
                if (preg_match('/^' . $pattern . '$/', $permission)) {
                    return true;
                }
            }
        }
        return false;
    }

    private function log($message) {
        $timestamp = date('Y-m-d H:i:s');
        echo "[$timestamp] $message\n";
    }
}
