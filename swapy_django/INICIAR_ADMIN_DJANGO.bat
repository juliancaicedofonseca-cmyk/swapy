@echo off
title Swapy - Panel Admin (Django)
cd /d "C:\xampp\htdocs\swapy\swapy\swapy_django"

echo ==========================================
echo   SWAPY - Panel de administracion (Django)
echo ==========================================
echo.

REM Verifica que MySQL (XAMPP) este encendido
"C:\xampp\mysql\bin\mysqladmin.exe" -uroot ping >nul 2>&1
if errorlevel 1 (
    echo [!] MySQL esta apagado. Abre XAMPP y dale Start a Apache y MySQL.
    echo     Luego vuelve a abrir este archivo.
    echo.
    pause
    exit /b
)

echo Preparando la base de datos...
".\venv\Scripts\python.exe" manage.py migrate >nul 2>&1

echo.
echo Panel listo en: http://127.0.0.1:8000/panel/
echo Inicia sesion como admin desde tu pagina de Swapy.
echo.
echo  NO CIERRES ESTA VENTANA mientras uses el panel de admin.
echo  (Para apagarlo, cierra esta ventana.)
echo.

".\venv\Scripts\python.exe" manage.py runserver 127.0.0.1:8000

pause
