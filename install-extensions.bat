@echo off
echo ========================================
echo  SQL Server Extensions Installation
echo ========================================
echo.

echo Step 1: Checking current PHP configuration...
php --version
echo.

echo Step 2: Checking current extensions...
php -m | findstr -i "sqlsrv pdo_sqlsrv intl mbstring"
echo.

echo Step 3: Download instructions...
echo Please download the following:
echo.
echo 1. Microsoft Drivers for PHP for SQL Server
echo    URL: https://github.com/Microsoft/msphpsql/releases/tag/v5.12.0
echo    File: Windows-8.3.zip
echo.
echo 2. After downloading, extract and copy these files to C:\xampp\php\ext\:
echo    - php_sqlsrv_83_ts_x64.dll
echo    - php_pdo_sqlsrv_83_ts_x64.dll
echo.

echo Step 4: Checking if files exist...
if exist "C:\xampp\php\ext\php_sqlsrv_83_ts_x64.dll" (
    echo ✓ php_sqlsrv_83_ts_x64.dll found
) else (
    echo ✗ php_sqlsrv_83_ts_x64.dll NOT found
)

if exist "C:\xampp\php\ext\php_pdo_sqlsrv_83_ts_x64.dll" (
    echo ✓ php_pdo_sqlsrv_83_ts_x64.dll found
) else (
    echo ✗ php_pdo_sqlsrv_83_ts_x64.dll NOT found
)
echo.

echo Step 5: Updating php.ini...
echo Current php.ini location: C:\xampp\php\php.ini
echo.

echo Adding extensions to php.ini...
echo extension=sqlsrv >> C:\xampp\php\php.ini
echo extension=pdo_sqlsrv >> C:\xampp\php\php.ini
echo extension=intl >> C:\xampp\php\php.ini
echo extension=mbstring >> C:\xampp\php\php.ini

echo.
echo Step 6: Extensions added to php.ini
echo Please restart Apache in XAMPP Control Panel
echo.

echo Step 7: After restart, test with:
echo http://localhost:8000/simple-db-api.php
echo.

pause
