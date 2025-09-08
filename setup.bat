@echo off
echo Configurando la aplicación Cortos Evaluation...

echo.
echo 1. Instalando dependencias de Composer...
call composer install

echo.
echo 2. Configurando variables de entorno...
if not exist .env (
    copy .env.example .env
    echo Archivo .env creado. Por favor configura tu base de datos.
)

echo.
echo 3. Generando clave de aplicación...
C:\laragon\bin\php\php-8.3.16-Win32-vs16-x64\php.exe artisan key:generate

echo.
echo 4. Ejecutando migraciones...
C:\laragon\bin\php\php-8.3.16-Win32-vs16-x64\php.exe artisan migrate

echo.
echo 5. Ejecutando seeders...
C:\laragon\bin\php\php-8.3.16-Win32-vs16-x64\php.exe artisan db:seed

echo.
echo 6. Limpiando cache...
C:\laragon\bin\php\php-8.3.16-Win32-vs16-x64\php.exe artisan config:clear
C:\laragon\bin\php\php-8.3.16-Win32-vs16-x64\php.exe artisan cache:clear
C:\laragon\bin\php\php-8.3.16-Win32-vs16-x64\php.exe artisan view:clear

echo.
echo ¡Configuración completada!
echo.
echo Credenciales de prueba:
echo Admin: admin@example.com / password123
echo Curador 1: curator1@example.com / password123
echo Curador 2: curator2@example.com / password123
echo Curador 3: curator3@example.com / password123
echo.
echo Para iniciar el servidor: C:\laragon\bin\php\php-8.3.16-Win32-vs16-x64\php.exe artisan serve

pause
