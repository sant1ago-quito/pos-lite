@echo off
chcp 65001 >nul
echo ═══════════════════════════════════════════════════════
echo    💾 POS Lite - Crear Backup
echo ═══════════════════════════════════════════════════════
echo.

REM Crear carpeta de backups si no existe
if not exist "backups" mkdir backups

REM Obtener fecha y hora actual
for /f "tokens=2 delims==" %%I in ('wmic os get localdatetime /value') do set datetime=%%I
set date=%datetime:~0,8%
set time=%datetime:~8,6%
set backup_name=backup-%date%-%time%.sqlite

REM Copiar base de datos
echo 📦 Creando backup...
copy database\database.sqlite backups\%backup_name% >nul

if %errorlevel% equ 0 (
    echo ✅ Backup creado exitosamente
    echo.
    echo 📁 Ubicación: backups\%backup_name%
    echo 📊 Tamaño: 
    dir backups\%backup_name% | find "%backup_name%"
    echo.
    echo 💡 Consejo: Guarda también este archivo en USB o Drive
) else (
    echo ❌ Error al crear backup
)

echo.
pause
