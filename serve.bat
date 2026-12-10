@echo off
echo Iniciando Misión Yeny Yucra en http://localhost:8000
start "" http://localhost:8000
php -S localhost:8000 -t public public/router.php
pause
