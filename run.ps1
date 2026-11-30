Write-Host "========================================================" -ForegroundColor Cyan
Write-Host "   Menjalankan Aplikasi Web CatatanDana (Laravel)...    " -ForegroundColor Green
Write-Host "   Rekening Koran, Neraca & Dokumen PT Perbulan        " -ForegroundColor Yellow
Write-Host "========================================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Server aktif di: http://127.0.0.1:8000" -ForegroundColor White
Write-Host "Membuka browser..." -ForegroundColor Gray
Write-Host ""

Start-Process "http://127.0.0.1:8000"
php artisan serve --host=127.0.0.1 --port=8000
