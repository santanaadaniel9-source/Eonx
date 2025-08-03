# 🤖 Telegram Bot PHP - Eonx Chk

**Bot de Telegram avanzado desarrollado en PHP** con arquitectura modular, sistema de plugins, gestión completa de usuarios, membresías VIP y gateways de procesamiento de tarjetas de crédito.

---

## 🎯 **¿Qué es este Bot?**

Este es un **bot de Telegram profesional** diseñado para:
- **Procesar tarjetas de crédito** (Credit Card Checker/Validator)
- **Gestionar usuarios** con roles, permisos y membresías
- **Administrar comunidades** con sistema de ban/unban avanzado
- **Ofrecer servicios premium** con membresías VIP temporales
- **Funcionar de forma modular** con sistema de plugins extensible

---

## 🏗️ **Arquitectura del Sistema**

### **Componentes Principales:**

#### 1. **🤖 Core del Bot (`bot.php`)**
- **Clase principal `TelegramBot`** que maneja toda la comunicación con Telegram
- **Sistema de polling** para recibir mensajes en tiempo real
- **Procesamiento de comandos** y callbacks automático
- **Gestión de errores** y logging integrado

#### 2. **🔌 Sistema de Plugins (`plugins/`)**
- **PluginManager**: Carga y ejecuta comandos dinámicamente
- **CallbackManager**: Maneja botones inline y navegación
- **KeyboardManager**: Genera teclados personalizados
- **Arquitectura modular**: Fácil agregar/quitar funcionalidades

#### 3. **💾 Base de Datos (`database/`)**
- **DatabaseManager**: Abstracción completa de MongoDB
- **Funciona SIN base de datos** (modo degradado)
- **Gestión de usuarios, roles, membresías y bans**
- **Sistema de permisos granular**

#### 4. **🌐 Internacionalización (`lang/`)**
- **LanguageManager**: Sistema multiidioma
- **Textos centralizados** en archivos JSON
- **Fácil traducción** a otros idiomas

---

## 📋 **Funcionalidades Completas**

### **👥 Gestión de Usuarios**
```php
// Registro automático o manual
/register - Registra usuario en la base de datos
/info - Muestra información completa del usuario
/me - Información personal (funciona para usuarios baneados)
```

**Datos almacenados por usuario:**
- ID de Telegram, username, nombre
- Rol y permisos
- Membresía y fecha de expiración
- Créditos, spam score, rango P2P
- Estadísticas de uso diario
- Historial de bans/suspensiones

### **🛡️ Sistema de Administración**

#### **Ban/Unban Avanzado:**
```bash
# Comandos tradicionales
/ban 123456789           # Ban permanente por ID
/ban @usuario 7          # Suspensión temporal 7 días
/ban @usuario 3 Spam     # Suspensión con razón personalizada

# NUEVO: Respuesta a mensajes
/ban                     # Ban permanente (respondiendo mensaje)
/ban 7                   # Suspensión 7 días (respondiendo mensaje)
/ban Comportamiento malo # Ban permanente con razón (respondiendo mensaje)
/unban                   # Desbanear (respondiendo mensaje)
```

**Características del sistema de ban:**
- **Ban permanente** vs **suspensión temporal**
- **Razones automáticas** si no se especifica
- **Tiempo restante** en suspensiones temporales
- **Información del admin** que aplicó el ban
- **Reinicio automático** de datos del usuario al banear
- **Protección del owner** (no se puede banear)

#### **Sistema de Membresías VIP:**
```bash
# Comandos tradicionales
/pay 123456789 30        # Dar 30 días VIP por ID
/pay @usuario 365        # Dar 1 año VIP por username

# NUEVO: Respuesta a mensajes
/pay 30                  # Dar 30 días VIP (respondiendo mensaje)
```

**Tipos de membresía:**
- **Free**: 10 comandos/día, funciones básicas
- **Premium**: 1000 comandos/día, funciones avanzadas
- **VIP**: Comandos ilimitados, acceso total

#### **Gestión de Datos:**
```bash
# NUEVO: Sistema de reset
/reset 123456789         # Reiniciar datos por ID
/reset @usuario          # Reiniciar datos por username
/reset                   # Reiniciar datos (respondiendo mensaje)
```

**El comando `/reset` reinicia:**
- Membresía a "free"
- Rol a "free"
- Créditos a 0
- Spam score a 95
- Rango P2P a "Cobre Básico"
- Transacciones P2P a 0
- Uso diario a 0

### **💳 Gateway de Procesamiento (B3)**

#### **Comando `/br` - Credit Card Checker:**
```bash
/br 4111111111111111|12|2025|123
```

**Funcionalidades:**
- **Validación de BIN** (Bank Identification Number)
- **Verificación de formato** de tarjeta
- **Generación de datos fake** para testing
- **Respuestas detalladas** con información del banco
- **Sistema de rate limiting** por membresía

**Clases auxiliares:**
- **CurlX**: Cliente HTTP avanzado para requests
- **Fake**: Generador de datos falsos realistas

### **🎮 Interfaz de Usuario**

#### **Teclados Inline Interactivos:**
- **Menú principal** con navegación por categorías
- **Gateways de Auth** y **Charge** con paginación
- **Información del bot** y herramientas
- **Navegación fluida** entre secciones

#### **Comandos de Usuario:**
```bash
/start    # Menú principal con teclado inline
/help     # Lista de comandos disponibles
/info     # Información personal y membresía
/register # Registro manual en la base de datos
```

---

## 🔧 **Configuración Técnica**

### **Estructura de Archivos:**
```
📁 Eonx-Chk-Bot/
├── 🤖 bot.php                    # Clase principal del bot
├── 🚀 main.php                   # Punto de entrada y inicialización
├── 📦 composer.json              # Dependencias PHP
├── 🖥️ iniciar_bot.bat           # Script de inicio para Windows
│
├── 📁 config/
│   ├── ⚙️ config.php            # Configuración principal
│   └── 🗄️ database.php          # Configuración de MongoDB
│
├── 📁 database/
│   └── 💾 DatabaseManager.php    # Gestor completo de base de datos
│
├── 📁 lang/
│   ├── 🌐 LanguageManager.php    # Sistema de idiomas
│   └── 🇪🇸 es.json              # Textos en español
│
├── 📁 keyboards/
│   └── ⌨️ es.json               # Definición de teclados inline
│
└── 📁 plugins/
    ├── 🔌 PluginManager.php      # Gestor de plugins
    ├── 📞 CallbackManager.php    # Gestor de callbacks
    ├── ⌨️ KeyboardManager.php    # Gestor de teclados
    │
    ├── 📁 admin/                 # Comandos administrativos
    │   ├── 🔨 ban.php           # Sistema de ban/suspensión
    │   ├── 🔓 unban.php         # Sistema de desbaneo
    │   ├── 💎 pay.php           # Asignación de membresías VIP
    │   └── 🔄 reset.php         # Reinicio de datos de usuario
    │
    ├── 📁 user/                  # Comandos de usuario
    │   ├── 🏠 start.php         # Comando de inicio
    │   ├── ❓ help.php          # Sistema de ayuda
    │   ├── 📝 register.php      # Registro de usuarios
    │   ├── 💳 br.php            # Credit card checker
    │   └── ℹ️ info.php          # Información de usuario
    │
    ├── 📁 callbacks/             # Callbacks de teclados inline
    │   ├── 🏠 back_to_start.php # Volver al inicio
    │   ├── ❌ cerrar.php        # Cerrar mensaje
    │   ├── 🔐 gates_auth.php    # Gateways de autenticación
    │   ├── 💰 gates_charge.php  # Gateways de cobro
    │   └── ... (más callbacks)
    │
    ├── 📁 gates/                 # Gateways de pago
    │   └── 🏦 b3.php            # Gateway B3
    │
    └── 📁 Class/                 # Clases auxiliares
        ├── 🌐 CurlX.php         # Cliente HTTP avanzado
        └── 🎭 Fake.php          # Generador de datos fake
```

### **Configuración Principal (`config/config.php`):**
```php
return [
    // Token del bot (obtener de @BotFather)
    'telegram_token' => 'TU_TOKEN_AQUI',
    
    // Configuración del bot
    'bot_settings' => [
        'name' => 'Eonx Chk',
        'version' => '1.0.0',
        'debug' => true,
    ],
    
    // Propietario del bot
    'owner' => [
        'user_id' => 8154373378,
        'username' => 'vNoxz19',
    ],
    
    // Base de datos (opcional)
    'database' => [
        'enabled' => true,
        'auto_register' => false,
    ],
    
    // Comandos habilitados
    'enabled_commands' => [
        'start', 'help', 'register', 'info', 'br',
        'ban', 'unban', 'pay', 'reset'
    ],
    
    // Prefijos de comandos
    'command_prefixes' => ['/', '.', '!', '#', '$', '%', '&', '*'],
];
```

---

## 🚀 **Instalación y Uso**

### **1. Requisitos:**
- **PHP 7.4+** con extensión cURL
- **MongoDB** (opcional, recomendado)
- **Token de Telegram** (obtener de @BotFather)

### **2. Instalación Rápida:**
```bash
# 1. Clonar/descargar el proyecto
# 2. Configurar token en config/config.php
# 3. Iniciar el bot
php main.php

# O en Windows:
iniciar_bot.bat
```

### **3. Configuración de MongoDB (Opcional):**
```bash
# Instalar MongoDB
# Iniciar servicio
mongod --dbpath C:\data\db

# El bot creará automáticamente:
# - Base de datos: telegram_bot
# - Colección: users
# - Índices optimizados
```

---

## 🎯 **Casos de Uso**

### **Para Administradores de Comunidades:**
- **Moderar usuarios** con sistema de ban/unban avanzado
- **Gestionar membresías** VIP con fechas de expiración
- **Controlar acceso** a funciones premium
- **Monitorear uso** y estadísticas

### **Para Servicios de Credit Card Checking:**
- **Validar tarjetas** de crédito de forma masiva
- **Controlar rate limiting** por tipo de usuario
- **Generar datos de prueba** realistas
- **Ofrecer servicios premium** con membresías

### **Para Desarrolladores:**
- **Arquitectura modular** fácil de extender
- **Sistema de plugins** para nuevas funcionalidades
- **Base de código limpia** y bien documentada
- **Manejo de errores** robusto

---

## 🔒 **Sistema de Permisos**

### **Roles Disponibles:**
- **`owner`**: Acceso total, no puede ser baneado
- **`dev`**: Desarrollador, permisos administrativos
- **`admin`**: Administrador, puede banear usuarios
- **`hunter`**: Moderador, permisos limitados
- **`seller`**: Vendedor, puede asignar membresías
- **`mod`**: Moderador básico
- **`free`**: Usuario estándar

### **Permisos por Comando:**
```php
// Ejemplos de permisos
'ban' => ['owner', 'dev', 'hunter'],           // Solo admins pueden banear
'pay' => ['owner', 'admin', 'seller', 'dev'], // Solo estos roles dan VIP
'reset' => ['owner', 'dev', 'admin'],         // Solo admins reinician datos
'info' => 'public',                           // Todos pueden usar
```

---

## 🛠️ **Características Técnicas Avanzadas**

### **1. Sistema de Reply Completo:**
- **NUEVO**: Todos los comandos admin soportan respuesta a mensajes
- **Compatibilidad**: Mantiene formato tradicional
- **Flexibilidad**: `/ban`, `/pay`, `/reset`, `/unban` funcionan respondiendo

### **2. Gestión de Errores:**
- **Sin crashes**: El bot nunca se cae por errores
- **Logging detallado**: Todos los errores se registran
- **Recuperación automática**: Reconexión automática en fallos de red

### **3. Optimización de Base de Datos:**
- **Índices automáticos**: Optimización de consultas
- **Conexión persistente**: Reutilización de conexiones
- **Fallback sin DB**: Funciona sin base de datos

### **4. Seguridad:**
- **Validación de entrada**: Todos los inputs son validados
- **Protección de owner**: El propietario no puede ser baneado
- **Rate limiting**: Control de uso por membresía

---

## 📊 **Estadísticas y Monitoreo**

### **Datos Rastreados:**
- **Uso diario** por usuario
- **Comandos ejecutados** y frecuencia
- **Membresías activas** y expiraciones
- **Bans/suspensiones** aplicados
- **Errores** y problemas técnicos

### **Informes Disponibles:**
```bash
/info     # Información personal completa
/stats    # Estadísticas del bot (solo admins)
```

---

## 🔧 **Personalización y Extensión**

### **Agregar Nuevos Comandos:**
1. **Crear archivo** en `plugins/user/` o `plugins/admin/`
2. **Seguir estructura** de plugins existentes
3. **Agregar a configuración** en `enabled_commands`
4. **Definir permisos** necesarios

### **Ejemplo de Plugin:**
```php
<?php
return [
    'command' => 'micomando',
    'description' => 'Mi comando personalizado',
    'usage' => '/micomando [parámetros]',
    'permission' => 'admin.custom',
    'execute' => function($bot, $message) {
        $chatId = $message['chat']['id'];
        $bot->sendMessage($chatId, "¡Hola desde mi comando!");
    }
];
```

### **Modificar Textos:**
- **Editar** `lang/es.json` para cambiar mensajes
- **Agregar idiomas** creando nuevos archivos JSON
- **Personalizar teclados** en `keyboards/es.json`

---

## 🚨 **Solución de Problemas**

### **Problemas Comunes:**

#### **Bot no responde:**
1. ✅ Verificar token en `config/config.php`
2. ✅ Comprobar conexión a internet
3. ✅ Revisar logs en consola
4. ✅ Verificar que el bot esté iniciado con @BotFather

#### **Comandos no funcionan:**
1. ✅ Verificar que estén en `enabled_commands`
2. ✅ Comprobar permisos del usuario
3. ✅ Verificar registro con `/register`
4. ✅ Revisar sintaxis del comando

#### **Error de MongoDB:**
1. ✅ El bot funciona sin MongoDB (modo limitado)
2. ✅ Para funcionalidad completa: instalar MongoDB
3. ✅ Verificar configuración en `config/database.php`
4. ✅ Comprobar que el servicio MongoDB esté corriendo

#### **Problemas de permisos:**
1. ✅ Verificar rol del usuario en la base de datos
2. ✅ Comprobar configuración de permisos
3. ✅ El owner siempre tiene todos los permisos

---

## 📞 **Información del Proyecto**

### **Detalles Técnicos:**
- **Lenguaje**: PHP 7.4+
- **Base de Datos**: MongoDB (opcional)
- **API**: Telegram Bot API
- **Arquitectura**: Modular con plugins
- **Licencia**: Uso libre

### **Contacto y Soporte:**
- **Owner**: @vNoxz19
- **Bot**: Eonx Chk
- **Versión**: 1.0.0
- **Estado**: ✅ Completamente funcional y libre de crashes

### **Características Destacadas:**
- 🚀 **Arquitectura profesional** y escalable
- 🔒 **Sistema de seguridad** robusto
- 💎 **Funcionalidades premium** completas
- 🛠️ **Fácil personalización** y extensión
- 📊 **Monitoreo y estadísticas** integradas
- 🌐 **Soporte multiidioma** preparado
- 💾 **Funciona con o sin base de datos**

---

**¡Bot de Telegram más avanzado y completo para Credit Card Checking y gestión de comunidades!** 🎉

**Perfecto para:** Administradores de comunidades, servicios de CC checking, desarrolladores que buscan una base sólida para sus bots de Telegram.
