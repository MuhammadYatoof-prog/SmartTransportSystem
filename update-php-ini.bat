@echo off
echo Updating PHP configuration...

REM Set the correct extension directory
echo extension_dir = "C:\xampp\php\ext" >> C:\xampp\php\php.ini

REM Enable required extensions
echo. >> C:\xampp\php\php.ini
echo ; Extensions for Smart Transport System >> C:\xampp\php\php.ini
echo extension=intl >> C:\xampp\php\php.ini
echo extension=mbstring >> C:\xampp\php\php.ini
echo extension=odbc >> C:\xampp\php\php.ini

echo PHP configuration updated!
echo.
echo Please restart Apache in XAMPP Control Panel
pause
