@echo off
title CHODOCU - START SERVER
cd /d "%~dp0"

echo ==========================================
echo         CHODOCU - KHOI DONG WEBSITE
echo ==========================================

if not exist "public\build\manifest.json" (
    echo Dang build Vite...
    call npm.cmd run build

    if errorlevel 1 (
        echo Build Vite that bai!
        pause
        exit /b 1
    )
)

echo.
echo Dang khoi dong Chat Realtime...
start "ChoDoCu - Reverb" cmd /k "php artisan reverb:start --host=127.0.0.1 --port=8080"

echo.
echo Dang khoi dong Laravel...
start "ChoDoCu - Laravel" cmd /k "php artisan serve --host=127.0.0.1 --port=8000"

timeout /t 3 /nobreak >nul

echo.
echo Dang mo website...
start "" "http://127.0.0.1:8000"

exit