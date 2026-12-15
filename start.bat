@echo off
chcp 65001 >nul
cd /d "%~dp0"
where php >nul 2>nul || (echo PHP not found & pause & exit /b 1)
php start.php
pause
