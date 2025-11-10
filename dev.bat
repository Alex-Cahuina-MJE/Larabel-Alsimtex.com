@echo off
echo ========================================
echo   ALSIMTEX - MODO DESARROLLO
echo ========================================
echo.

echo Instalando dependencias si es necesario...
if not exist "node_modules\" (
    echo Instalando dependencias npm...
    call npm install
)

echo.
echo ========================================
echo   INICIANDO SERVIDORES
echo ========================================
echo.

echo [1/2] Iniciando Backend Laravel...
start "Laravel API" cmd /k "C:\xampp\php\php.exe artisan serve --port=8000"

timeout /t 2 /nobreak >nul

echo [2/2] Iniciando Frontend Vue.js (Vite)...
start "Vue.js Frontend" cmd /k "npm run dev"

echo.
echo ========================================
echo   SERVIDORES INICIADOS
echo ========================================
echo.
echo Backend API:  http://localhost:8000/api
echo Frontend:     http://localhost:5173
echo.
echo Presiona cualquier tecla para cerrar...
pause >nul
