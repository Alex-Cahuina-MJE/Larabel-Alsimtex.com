@echo off
echo ========================================
echo   COMPILANDO FRONTEND PARA PRODUCCION
echo ========================================
echo.

echo [1/3] Compilando frontend Vue.js...
call npm run build

echo.
echo [2/3] Copiando archivos a public...
xcopy dist\* public\ /E /I /Y

echo.
echo [3/3] Limpiando archivos temporales...
rd /S /Q dist

echo.
echo ========================================
echo   LISTO PARA WORDPRESS
echo ========================================
echo.
echo TODO esta en: laravel-alsimtex/
echo Solo sube esta carpeta a tu hosting PHP/WordPress
echo.
echo Apunta tu dominio a: laravel-alsimtex/public/
echo.
pause
