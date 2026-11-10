@echo off
title SIRCE Cali - Lanzador de Servidores y Aplicación
color 0B
echo =====================================================================
echo  SISTEMA INTEGRADO DE RADICACIÓN, RUTEO Y CALIDAD (SIRCE CALI)
echo  Proyecto de Desarrollo de Software II - Universidad del Valle
echo =====================================================================
echo.

echo [1/3] Verificando e iniciando el motor de base de datos MySQL / MariaDB...
tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I /N "mysqld.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo    - MySQL ya se encuentra en ejecucion.
) else (
    start "" /D "C:\xampp" /B "C:\xampp\mysql\bin\mysqld.exe" --defaults-file=mysql\bin\my.ini --standalone
    echo    - Servidor MySQL iniciado en puerto 3306.
)

echo.
echo [2/3] Verificando e iniciando servidor web Apache (XAMPP)...
tasklist /FI "IMAGENAME eq httpd.exe" 2>NUL | find /I /N "httpd.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo    - Servidor Apache ya se encuentra en ejecucion en el puerto 80.
) else (
    start "" /D "C:\xampp" /B "C:\xampp\apache\bin\httpd.exe"
    echo    - Servidor Apache iniciado en puerto 80.
)

echo.
echo [3/3] Abriendo el aplicativo en su navegador web predeterminado...
timeout /t 2 /nobreak >nul
start http://localhost/Encuesta/

echo.
echo =====================================================================
echo  SISTEMA OPERATIVO Y DISPONIBLE EN: http://localhost/Encuesta/
echo  Credenciales de prueba disponibles en pantalla de Login y readme.txt
echo =====================================================================
echo.
pause
