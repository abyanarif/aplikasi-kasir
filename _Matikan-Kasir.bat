@echo off
title Matikan Kasir ATK
echo Menghentikan server kasir...
taskkill /f /im php.exe
echo Server kasir berhasil dihentikan.
timeout /t 2 /nobreak >nul
exit
