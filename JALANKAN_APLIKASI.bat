@echo off
title Cinepolis Bioskop — Server Lokal Laravel 12
cd /d "%~dp0"

echo ==============================================================
echo   CINEPOLIS INDONESIA — APLIKASI TIKET BIOSKOP (LARAVEL 12)
echo ==============================================================
echo.

set "PHP_BIN=php"
where php >nul 2>nul
if errorlevel 1 (
    if exist "C:\xampp\php\php.exe" (
        set "PHP_BIN=C:\xampp\php\php.exe"
    ) else (
        echo [ERROR] PHP tidak ditemukan! Pastikan XAMPP atau Laragon sudah terinstall.
        pause
        exit /b 1
    )
)

echo Menggunakan PHP: %PHP_BIN%
"%PHP_BIN%" -v | findstr /B "PHP"
"%PHP_BIN%" -r "exit(version_compare(PHP_VERSION, '8.2.0', '>=') ? 0 : 1);"
if errorlevel 1 (
    echo.
    echo [ERROR] Versi PHP XAMPP Anda masih di bawah PHP 8.2!
    echo Laravel 12 membutuhkan PHP minimal versi 8.2.
    echo Solusi:
    echo   1. Install XAMPP versi terbaru (PHP 8.2+) atau Laragon, ATAU
    echo   2. Langsung akses versi Online di: https://cinepolis-bioskop.vercel.app
    echo.
    pause
    exit /b 1
)

echo.
echo Pastikan MySQL di XAMPP Control Panel sudah berstatus RUNNING (hijau),
echo dan file database project_pajriah.sql sudah di-Import di phpMyAdmin.
echo.
echo Membuka browser ke http://127.0.0.1:8000 ...
start "" http://127.0.0.1:8000
"%PHP_BIN%" artisan serve --host=127.0.0.1 --port=8000
pause