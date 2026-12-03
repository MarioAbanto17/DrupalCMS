@echo off
chcp 65001 >nul
setlocal enabledelayedexpansion

echo ============================================================================
echo   NewsCMS UNSM (Drupal 11) - Instalador Automatico para Windows + XAMPP
echo ============================================================================
echo.

REM Ir a la raiz del repositorio
cd /d "%~dp0\.."

REM 1. Verificar PHP >= 8.3
where php >nul 2>&1
if errorlevel 1 (
  if exist "C:\xampp\php\php.exe" (
    set "PATH=C:\xampp\php;%PATH%"
  ) else (
    echo [ERROR] No se encontro php.exe en PATH ni en C:\xampp\php.
    echo         Instala XAMPP o Laragon con PHP 8.3 o superior y vuelve a intentar.
    pause
    exit /b 1
  )
)

for /f "delims=" %%v in ('php -r "echo version_compare(PHP_VERSION, '8.3.0', '>=') ? 'OK' : PHP_VERSION;"') do set "PHP_CHECK=%%v"
if not "%PHP_CHECK%"=="OK" (
  echo [ERROR] Se detecto PHP %PHP_CHECK%, pero Drupal 11.4 requiere PHP 8.3 o superior.
  echo         Actualiza XAMPP/Laragon a PHP 8.3/8.4 y MariaDB 10.6+ (consulta README.md).
  pause
  exit /b 1
)
echo [OK] PHP compatible detectado.

REM 2. Verificar Composer
where composer >nul 2>&1
if errorlevel 1 (
  echo [ERROR] Composer no esta instalado o no esta en el PATH.
  echo         Descargalo desde: https://getcomposer.org/download/
  pause
  exit /b 1
)
echo [OK] Composer detectado.

REM 3. Instalar dependencias de Drupal 11
echo.
echo [1/4] Instalando Drupal 11 y modulos con Composer...
call composer install --no-interaction
if errorlevel 1 (
  echo [ERROR] Fallo 'composer install'. Verifica que las extensiones gd, zip y pdo_mysql esten activas en php.ini.
  pause
  exit /b 1
)

REM 4. Configurar settings.php y settings.xampp.php (ignorados por Git)
echo.
echo [2/4] Configurando archivos locales de XAMPP...
if not exist "web\sites\default\files\sync" mkdir "web\sites\default\files\sync"

if not exist "web\sites\default\settings.xampp.php" (
  copy /y "web\sites\default\settings.xampp.example.php" "web\sites\default\settings.xampp.php" >nul
  echo [OK] Creado web\sites\default\settings.xampp.php
) else (
  echo [INFO] Ya existe web\sites\default\settings.xampp.php ^(se conserva tu configuracion^).
)

if not exist "web\sites\default\settings.php" (
  copy /y "web\sites\default\default.settings.php" "web\sites\default\settings.php" >nul
  echo.>> "web\sites\default\settings.php"
  echo // Inclusion automatica de configuracion local para Windows + XAMPP.>> "web\sites\default\settings.php"
  echo if ^(getenv^('IS_DDEV_PROJECT'^) != 'true' ^&^& file_exists^(__DIR__ . '/settings.xampp.php'^)^) {>> "web\sites\default\settings.php"
  echo   include __DIR__ . '/settings.xampp.php';>> "web\sites\default\settings.php"
  echo }>> "web\sites\default\settings.php"
  echo [OK] Creado web\sites\default\settings.php con soporte XAMPP.
) else (
  findstr /c:"settings.xampp.php" "web\sites\default\settings.php" >nul
  if errorlevel 1 (
    echo.>> "web\sites\default\settings.php"
    echo // Inclusion automatica de configuracion local para Windows + XAMPP.>> "web\sites\default\settings.php"
    echo if ^(getenv^('IS_DDEV_PROJECT'^) != 'true' ^&^& file_exists^(__DIR__ . '/settings.xampp.php'^)^) {>> "web\sites\default\settings.php"
    echo   include __DIR__ . '/settings.xampp.php';>> "web\sites\default\settings.php"
    echo }>> "web\sites\default\settings.php"
    echo [OK] Enlazado settings.xampp.php dentro de settings.php.
  )
)

REM 5. Crear BD e importar db\newscms_drupal.sql
echo.
echo [3/4] Creando base de datos 'newscms_drupal' e importando respaldo...
set "MYSQL_BIN="
where mysql >nul 2>&1
if not errorlevel 1 set "MYSQL_BIN=mysql"
if "%MYSQL_BIN%"=="" if exist "C:\xampp\mysql\bin\mysql.exe" set "MYSQL_BIN=C:\xampp\mysql\bin\mysql.exe"

if "%MYSQL_BIN%"=="" (
  echo [AVISO] No se encontro mysql.exe automaticamente.
  echo         Importa manualmente db\newscms_drupal.sql desde phpMyAdmin en la BD 'newscms_drupal'.
) else (
  "%MYSQL_BIN%" -h 127.0.0.1 -u root -e "CREATE DATABASE IF NOT EXISTS newscms_drupal CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
  if errorlevel 1 (
    echo [AVISO] No se pudo conectar a MySQL de XAMPP. Asegurate de iniciar MySQL en el panel de XAMPP
    echo         y luego importa db\newscms_drupal.sql en phpMyAdmin ^(BD: newscms_drupal^).
  ) else (
    "%MYSQL_BIN%" -h 127.0.0.1 -u root newscms_drupal < "db\newscms_drupal.sql"
    if errorlevel 1 (
      echo [AVISO] Hubo un error al importar db\newscms_drupal.sql. Prueba importarlo por phpMyAdmin.
    ) else (
      echo [OK] Base de datos 'newscms_drupal' importada correctamente.
    )
  )
)

REM 6. Limpiar cache de Drupal
echo.
echo [4/4] Reconstruyendo cache de Drupal...
if exist "vendor\bin\drush.bat" (
  call vendor\bin\drush.bat cr
) else (
  call php vendor\drush\drush\drush.php cr
)

echo.
echo ============================================================================
echo   Instalacion finalizada!
echo   - Si clonaste en C:\xampp\htdocs\DrupalCMS:
echo       http://localhost/DrupalCMS/web/
echo   - Si configuraste el VirtualHost ^(docs\xampp-vhost.conf^):
echo       http://newscms.local/
echo   - Usuarios de prueba:
echo       editor   / Editor2026!
echo       redactor / Redactor2026!
echo       admin    ^(genera enlace con: vendor\bin\drush uli^)
echo ============================================================================
pause
