# PowerShell script to download SQL Server extensions for PHP 8.3
Write-Host "========================================" -ForegroundColor Green
Write-Host " SQL Server Extensions Auto-Installer" -ForegroundColor Green  
Write-Host "========================================" -ForegroundColor Green
Write-Host ""

# Check if running as administrator
$isAdmin = ([Security.Principal.WindowsPrincipal] [Security.Principal.WindowsIdentity]::GetCurrent()).IsInRole([Security.Principal.WindowsBuiltInRole] "Administrator")
if (-not $isAdmin) {
    Write-Host "⚠️  Please run as Administrator for best results" -ForegroundColor Yellow
    Write-Host ""
}

# Variables
$downloadUrl = "https://github.com/Microsoft/msphpsql/releases/download/v5.12.0/Windows-8.3.zip"
$downloadPath = "$env:TEMP\Windows-8.3.zip"
$extractPath = "$env:TEMP\sqlsrv-extract"
$phpExtPath = "C:\xampp\php\ext"
$phpIniPath = "C:\xampp\php\php.ini"

Write-Host "Step 1: Downloading SQL Server drivers..." -ForegroundColor Cyan
try {
    Invoke-WebRequest -Uri $downloadUrl -OutFile $downloadPath -UseBasicParsing
    Write-Host "✅ Download completed" -ForegroundColor Green
} catch {
    Write-Host "❌ Download failed: $($_.Exception.Message)" -ForegroundColor Red
    Write-Host "Please download manually from: $downloadUrl" -ForegroundColor Yellow
    exit 1
}

Write-Host ""
Write-Host "Step 2: Extracting files..." -ForegroundColor Cyan
try {
    if (Test-Path $extractPath) {
        Remove-Item $extractPath -Recurse -Force
    }
    Expand-Archive -Path $downloadPath -DestinationPath $extractPath -Force
    Write-Host "✅ Extraction completed" -ForegroundColor Green
} catch {
    Write-Host "❌ Extraction failed: $($_.Exception.Message)" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "Step 3: Copying extensions to PHP directory..." -ForegroundColor Cyan

# Find the correct DLL files
$sqlsrvFile = Get-ChildItem -Path $extractPath -Recurse -Name "php_sqlsrv_83_ts_x64.dll" | Select-Object -First 1
$pdoSqlsrvFile = Get-ChildItem -Path $extractPath -Recurse -Name "php_pdo_sqlsrv_83_ts_x64.dll" | Select-Object -First 1

if ($sqlsrvFile) {
    $sourceSqlsrv = Join-Path $extractPath $sqlsrvFile
    $destSqlsrv = Join-Path $phpExtPath "php_sqlsrv_83_ts_x64.dll"
    Copy-Item $sourceSqlsrv $destSqlsrv -Force
    Write-Host "✅ Copied php_sqlsrv_83_ts_x64.dll" -ForegroundColor Green
} else {
    Write-Host "❌ php_sqlsrv_83_ts_x64.dll not found in archive" -ForegroundColor Red
}

if ($pdoSqlsrvFile) {
    $sourcePdo = Join-Path $extractPath $pdoSqlsrvFile
    $destPdo = Join-Path $phpExtPath "php_pdo_sqlsrv_83_ts_x64.dll"
    Copy-Item $sourcePdo $destPdo -Force
    Write-Host "✅ Copied php_pdo_sqlsrv_83_ts_x64.dll" -ForegroundColor Green
} else {
    Write-Host "❌ php_pdo_sqlsrv_83_ts_x64.dll not found in archive" -ForegroundColor Red
}

Write-Host ""
Write-Host "Step 4: Updating php.ini..." -ForegroundColor Cyan

# Check if extensions are already in php.ini
$phpIniContent = Get-Content $phpIniPath -ErrorAction SilentlyContinue
$extensionsToAdd = @()

if ($phpIniContent -notcontains "extension=sqlsrv") {
    $extensionsToAdd += "extension=sqlsrv"
}
if ($phpIniContent -notcontains "extension=pdo_sqlsrv") {
    $extensionsToAdd += "extension=pdo_sqlsrv"
}
if ($phpIniContent -notcontains "extension=intl") {
    $extensionsToAdd += "extension=intl"
}
if ($phpIniContent -notcontains "extension=mbstring") {
    $extensionsToAdd += "extension=mbstring"
}

if ($extensionsToAdd.Count -gt 0) {
    Add-Content $phpIniPath "`n; SQL Server Extensions added by installer"
    foreach ($ext in $extensionsToAdd) {
        Add-Content $phpIniPath $ext
        Write-Host "✅ Added: $ext" -ForegroundColor Green
    }
} else {
    Write-Host "ℹ️  Extensions already configured in php.ini" -ForegroundColor Blue
}

Write-Host ""
Write-Host "Step 5: Cleanup..." -ForegroundColor Cyan
Remove-Item $downloadPath -Force -ErrorAction SilentlyContinue
Remove-Item $extractPath -Recurse -Force -ErrorAction SilentlyContinue
Write-Host "✅ Cleanup completed" -ForegroundColor Green

Write-Host ""
Write-Host "========================================" -ForegroundColor Green
Write-Host "           INSTALLATION COMPLETE" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""
Write-Host "Next steps:" -ForegroundColor Yellow
Write-Host "1. Restart Apache in XAMPP Control Panel" -ForegroundColor White
Write-Host "2. Test the connection:" -ForegroundColor White
Write-Host "   http://localhost:8000/simple-db-api.php" -ForegroundColor Cyan
Write-Host "3. Test the APIs:" -ForegroundColor White
Write-Host "   http://localhost:8000/real-api.php/api/dashboard/stats" -ForegroundColor Cyan
Write-Host ""
Write-Host "Press any key to exit..." -ForegroundColor Gray
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
