@echo off
echo Running Laravel migrations...

REM Try to find PHP in common Laragon locations
set PHP_PATH=""

if exist "C:\laragon\bin\php\php-8.3.12-Win32-vs16-x64\php.exe" (
    set PHP_PATH="C:\laragon\bin\php\php-8.3.12-Win32-vs16-x64\php.exe"
) else if exist "C:\laragon\bin\php\php-8.2.19-Win32-vs16-x64\php.exe" (
    set PHP_PATH="C:\laragon\bin\php\php-8.2.19-Win32-vs16-x64\php.exe"
) else if exist "C:\laragon\bin\php\php-8.1.30-Win32-vs16-x64\php.exe" (
    set PHP_PATH="C:\laragon\bin\php\php-8.1.30-Win32-vs16-x64\php.exe"
) else if exist "C:\laragon\bin\php\php-8.0.30-Win32-vs16-x64\php.exe" (
    set PHP_PATH="C:\laragon\bin\php\php-8.0.30-Win32-vs16-x64\php.exe"
) else (
    echo PHP not found in common Laragon locations
    echo Please check your Laragon installation
    pause
    exit /b 1
)

echo Using PHP: %PHP_PATH%
echo.

echo Running migrations...
%PHP_PATH% artisan migrate

echo.
echo Migration completed!
pause
