@echo off
title Kasir ATK — Sistem Produksi Lokal (OFFLINE)
color 0A
cd /d "%~dp0"

echo.
echo  ============================================================
echo    MEMULAI SISTEM KASIR ATK — OFFLINE PRODUCTION MODE
echo  ============================================================
echo.

:: ── 1. Multi-threaded PHP CLI server (4 concurrent workers) ──────────────
::    PHP_CLI_SERVER_WORKERS is read by php.exe before forking workers.
::    Must be set BEFORE the `artisan serve` process is created.
set PHP_CLI_SERVER_WORKERS=4

:: ── 2. Laravel production cache warming ──────────────────────────────────
::    Compiles routes, config, and views to PHP opcache-friendly files.
::    This eliminates per-request filesystem I/O and speeds up cold starts.
echo  [1/4] Memuat cache konfigurasi (config:cache)...
"%~dp0php-32bit\php.exe" "%~dp0artisan" config:cache
if errorlevel 1 (
    echo  [PERINGATAN] config:cache gagal — melanjutkan tanpa cache konfigurasi.
)

echo  [2/4] Memuat cache rute (route:cache)...
"%~dp0php-32bit\php.exe" "%~dp0artisan" route:cache
if errorlevel 1 (
    echo  [PERINGATAN] route:cache gagal — melanjutkan tanpa cache rute.
)

echo  [3/4] Memuat cache tampilan (view:cache)...
"%~dp0php-32bit\php.exe" "%~dp0artisan" view:cache
if errorlevel 1 (
    echo  [PERINGATAN] view:cache gagal — melanjutkan tanpa cache tampilan.
)

:: ── 3. Automatic daily database backup ───────────────────────────────────
::    Creates a timestamped copy of database.sqlite in storage/backups/.
::    Old backups (>30 days) are pruned automatically by the command.
echo  [4/4] Membuat backup database otomatis (storage\backups\)...
"%~dp0php-32bit\php.exe" "%~dp0artisan" db:backup-local
if errorlevel 1 (
    echo  [PERINGATAN] Backup database gagal — lanjutkan dengan hati-hati.
)

echo.

:: ── 4. Start multi-threaded PHP development server ───────────────────────
::    /b runs the process detached so this window can close normally.
::    Using 127.0.0.1 binds ONLY to localhost — no external network exposure.
echo  Memulai Web Server PHP (127.0.0.1:8000, %PHP_CLI_SERVER_WORKERS% workers)...
start /b "" "%~dp0php-32bit\php.exe" "%~dp0artisan" serve --host=127.0.0.1 --port=8000

:: ── 5. Wait for server to be ready, then open default browser ────────────
timeout /t 3 /nobreak >nul
echo  Membuka Aplikasi Kasir di browser...
start "" "http://127.0.0.1:8000"

echo.
echo  ============================================================
echo    SERVER AKTIF  ^|  http://127.0.0.1:8000
echo    JANGAN TUTUP JENDELA INI selama kasir beroperasi.
echo    Untuk menghentikan: jalankan _Matikan-Kasir.bat
echo  ============================================================
echo.
