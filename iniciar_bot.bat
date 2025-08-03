@echo off
title Eonx Bot - Telegram PHP Bot Launcher
color 0B
cls

REM Configurar codificación UTF-8
chcp 65001 >nul 2>&1

REM Habilitar códigos de escape ANSI en Windows 10/11
for /f "tokens=2 delims=[]" %%x in ('ver') do set winver=%%x
for /f "tokens=2,3,4 delims=. " %%x in ("%winver%") do set /a major=%%x, minor=%%y, build=%%z
if %major% geq 10 (
    reg add HKCU\Console /v VirtualTerminalLevel /t REG_DWORD /d 1 /f >nul 2>&1
)

REM Saltar a la función principal
goto :MAIN

REM Función para mostrar errores en rojo
:show_error
color 0C
echo ❌ ERROR: %~1
color 0B
goto :eof

REM Función para mostrar advertencias en amarillo
:show_warning
color 0E
echo ⚠️  ADVERTENCIA: %~1
color 0B
goto :eof

REM Función para mostrar éxito en verde
:show_success
color 0A
echo ✅ %~1
color 0B
goto :eof

REM Función para mostrar información en azul
:show_info
color 0B
echo ℹ️  %~1
goto :eof

:MAIN
REM Mostrar logo de Eonx Bot
color 0B
echo.
echo ===============================================================================
echo.
echo     ######  ####### ##    ## ##   ##    ######   ####### ########
echo     ##      ##   ## ###   ## ##   ##    ##   ##  ##   ##    ##
echo     ######  ##   ## ## ## ## #######    ######   ##   ##    ##
echo     ##      ##   ## ##   ### ##   ##    ##   ##  ##   ##    ##
echo     ######  ####### ##    ## ##   ##    ######   #######    ##
echo.
color 0A
echo                        TELEGRAM BOT LAUNCHER v5.0
color 0B
echo                         MongoDB Native System
echo                            Auto-Restart System Enabled
echo.
echo ===============================================================================
echo.

REM Verificar si PHP está instalado
call :show_info "🔍 Verificando dependencias..."
php --version >nul 2>&1
if %errorlevel% neq 0 (
    call :show_error "PHP no está instalado o no está en el PATH"
    echo.
    color 0E
    echo 📝 Para instalar PHP:
    echo    1. Descarga PHP desde https://www.php.net/downloads
    echo    2. Extrae los archivos en C:\php
    echo    3. Añade C:\php a las variables de entorno PATH
    echo    4. Reinicia el símbolo del sistema
    color 0B
    echo.
    pause
    exit /b 1
)

REM Verificar si existe main.php
if not exist "main.php" (
    call :show_error "No se encontró main.php"
    call :show_warning "Asegúrate de ejecutar este archivo desde la carpeta del bot"
    echo.
    pause
    exit /b 1
)

REM Verificar si existe la configuración
if not exist "config\config.php" (
    call :show_error "No se encontró config\config.php"
    call :show_warning "Asegúrate de que la configuración esté presente"
    echo.
    pause
    exit /b 1
)

REM Verificar conexión a MongoDB
call :show_info "🔍 Verificando conexión a MongoDB..."
php test_mongodb_native.php >nul 2>&1
if %errorlevel% neq 0 (
    call :show_warning "No se pudo conectar a MongoDB"
    echo.
    color 0E
    echo 📝 Solución:
    echo    1. Crear directorio: mkdir C:\data\db
    echo    2. Iniciar MongoDB: mongod --dbpath C:\data\db
    echo    3. Verificar que MongoDB esté ejecutándose en puerto 27017
    echo    4. Instalar extensión: php_mongodb.dll
    color 0B
    echo.
    call :show_error "MongoDB es requerido para el funcionamiento del bot"
    echo.
    pause
    exit /b 1
) else (
    call :show_success "Conexión a MongoDB exitosa"
)

call :show_success "PHP encontrado y configurado"
call :show_success "Archivos del bot encontrados"
echo.
color 0B
echo 🔄 MODO AUTO-REINICIO ACTIVADO
echo    ⌨️  Presiona CUALQUIER TECLA para reiniciar el bot
echo ========================================================================
echo.

:RESTART_LOOP
color 0A
echo [%date% %time%] 🚀 Iniciando Eonx Bot...
color 0B

REM Eliminar archivo de reinicio si existe
if exist "restart.txt" del "restart.txt" >nul 2>&1

REM Matar procesos PHP duplicados para evitar conflictos HTTP 409
call :show_info "🔍 Verificando procesos PHP duplicados..."
tasklist /fi "imagename eq php.exe" /fi "windowtitle eq main.php*" >nul 2>&1
if %errorlevel%==0 (
    call :show_warning "Cerrando procesos PHP duplicados..."
    taskkill /f /im php.exe /fi "windowtitle eq main.php*" >nul 2>&1
    timeout /t 2 /nobreak >nul
)

REM Ejecutar el bot
php main.php

REM Si el bot se cierra, esperar tecla para reiniciar
echo.
color 0E
echo ⚠️  El bot se ha detenido
color 0B
echo.
echo 🔄 Presiona cualquier tecla para reiniciar...
pause >nul

color 0A
echo [%date% %time%] 🔄 Reiniciando Eonx Bot...
color 0B
echo.
timeout /t 2 /nobreak >nul
goto RESTART_LOOP

:EXIT
echo.
echo ========================================================================
color 0A
echo 🛑 Eonx Bot detenido por el usuario
color 0B
echo                     ¡Gracias por usar Eonx Bot!
echo ========================================================================
echo.
pause
