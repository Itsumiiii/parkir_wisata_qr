@echo off
SET PATH=C:\laragon\bin\php\php-8.3.16-Win32-vs16-x64;C:\laragon\bin\composer;%PATH%

echo Installing Composer dependencies...
composer install

echo Generating application key...
php artisan key:generate

echo Creating storage link...
php artisan storage:link

echo Running migrations and seeders...
php artisan migrate:fresh --seed

echo Backend setup complete!
pause
