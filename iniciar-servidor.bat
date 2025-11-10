@echo off
echo ========================================
echo    INICIANDO SERVIDOR LARAVEL ALSIMTEX
echo ========================================
echo.
echo Servidor corriendo en: http://127.0.0.1:8000
echo.
echo Presiona Ctrl+C para detener el servidor
echo ========================================
echo.

cd /d "C:\xampp\htdocs\Web_Alsimtex\laravel-alsimtex"
C:\xampp\php\php.exe artisan serve

pause
