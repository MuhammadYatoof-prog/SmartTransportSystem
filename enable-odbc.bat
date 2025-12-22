@echo off
echo Enabling ODBC extension in php.ini...

REM Create backup
copy C:\xampp\php\php.ini C:\xampp\php\php.ini.backup

REM Enable ODBC extension by replacing ;extension=odbc with extension=odbc
powershell -Command "(Get-Content 'C:\xampp\php\php.ini') -replace ';extension=odbc', 'extension=odbc' | Set-Content 'C:\xampp\php\php.ini'"

echo ODBC extension enabled!
echo Please restart Apache in XAMPP Control Panel
echo.
echo Then test with: php -f public/quick-test.php
pause
