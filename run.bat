@echo off
title CatatanDana - Laravel Server
echo ========================================================
echo    Menjalankan Aplikasi Web CatatanDana (Laravel)...
echo    Rekening Koran, Neraca & Dokumen PT Perbulan
echo ========================================================
echo.
echo Server aktif di: http://127.0.0.1:8000
echo Membuka browser default...
echo.

start "" "http://127.0.0.1:8000"

php artisan serve --host=127.0.0.1 --port=8000
pause
