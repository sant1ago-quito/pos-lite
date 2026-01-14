@echo off
chcp 65001 >nul
echo ═══════════════════════════════════════════════════════
echo    🏪 POS Lite - Iniciando Sistema
echo ═══════════════════════════════════════════════════════
echo.
echo 🚀 Iniciando servidor...
echo.
echo 📍 El sistema estará disponible en:
echo    👉 http://127.0.0.1:8000
echo.
echo ⚠️  Para detener el servidor presiona Ctrl+C
echo.
echo ═══════════════════════════════════════════════════════
echo.

start http://127.0.0.1:8000

php artisan serve
