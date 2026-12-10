@echo off
cd /d "%~dp0"
php artisan optimize:clear || goto gagal
php artisan migrate --force || goto gagal
php artisan db:seed --class=CourseSeeder --force || goto gagal
if not exist public\storage php artisan storage:link || goto gagal
echo SELESAI. Buka http://kursusku-laravel.test
pause
exit /b
:gagal
echo GAGAL. Screenshot pesan error di atas.
pause
