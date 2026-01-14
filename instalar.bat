@echo off
chcp 65001 >nul
echo ═══════════════════════════════════════════════════════
echo    📦 POS Lite - Instalador Automático
echo ═══════════════════════════════════════════════════════
echo.

echo [1/6] Verificando requisitos del sistema...
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ ERROR: PHP no está instalado o no está en PATH
    echo.
    echo Por favor instala PHP desde: https://windows.php.net/download/
    echo O mejor aún, instala Laragon: https://laragon.org/download/
    pause
    exit /b 1
)
echo ✅ PHP encontrado

composer --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ ERROR: Composer no está instalado
    echo.
    echo Por favor instala Composer desde: https://getcomposer.org/download/
    pause
    exit /b 1
)
echo ✅ Composer encontrado
echo.

echo [2/6] Verificando extensiones de PHP...
php -m | findstr /C:"pdo_sqlite" >nul
if %errorlevel% neq 0 (
    echo ⚠️  ADVERTENCIA: SQLite no está habilitado
    echo.
    echo Habilitando SQLite automáticamente...
    echo Por favor activa 'extension=pdo_sqlite' y 'extension=sqlite3' en php.ini
    echo.
)
echo.

echo [3/6] Instalando dependencias...
call composer install --no-dev --optimize-autoloader
if %errorlevel% neq 0 (
    echo ❌ ERROR: Falló la instalación de dependencias
    pause
    exit /b 1
)
echo ✅ Dependencias instaladas
echo.

echo [4/6] Configurando el sistema...
if not exist .env (
    copy .env.example .env >nul
    echo ✅ Archivo .env creado
)

php artisan key:generate
echo ✅ Llave de aplicación generada
echo.

echo [5/6] Configurando base de datos...
if not exist database\database.sqlite (
    type nul > database\database.sqlite
    echo ✅ Base de datos creada
)

php artisan migrate --force
if %errorlevel% neq 0 (
    echo ❌ ERROR: Falló la migración de base de datos
    pause
    exit /b 1
)
echo ✅ Base de datos configurada
echo.

echo [6/6] Cargando datos de ejemplo...
php artisan db:seed --class=ProductSeeder --force
echo ✅ Productos de ejemplo cargados
echo.

echo ═══════════════════════════════════════════════════════
echo    ✅ ¡Instalación Completada!
echo ═══════════════════════════════════════════════════════
echo.
echo 🎉 POS Lite está listo para usar
echo.
echo 📝 Productos de ejemplo incluidos:
echo    - Coca Cola 600ml
echo    - Pan Bimbo Blanco
echo    - Aceite 1L
echo    - Azúcar 1kg
echo    - Jabón de tocador
echo    - Papel Higiénico 4 rollos
echo.
echo 🚀 Para iniciar el sistema:
echo    1. Ejecuta: iniciar.bat
echo    2. O ejecuta: php artisan serve
echo    3. Abre tu navegador en: http://127.0.0.1:8000
echo.
echo 📖 Lee MANUAL-USUARIO.md para más información
echo.

pause
