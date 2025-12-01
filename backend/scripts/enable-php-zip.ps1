# enable-php-zip.ps1
# Detects CLI php.ini, backs it up, enables zip extension, and verifies.
# Run this from Laragon Terminal (PowerShell) or an elevated PowerShell
# Usage: powershell -ExecutionPolicy Bypass -File .\enable-php-zip.ps1

Write-Host "Detecting PHP CLI ini file..." -ForegroundColor Cyan
$phpIniLine = & php --ini 2>$null | Select-String 'Loaded Configuration File'
if (-not $phpIniLine) {
    Write-Error "Cannot detect PHP CLI ini. Make sure you run this in Laragon Terminal (PowerShell) where 'php' is available. Run 'php --ini' and paste the output here if unsure."
    exit 1
}

$iniPath = $phpIniLine.ToString().Split(':',2)[1].Trim()
Write-Host "Loaded Configuration File: $iniPath" -ForegroundColor Green

# Backup
$backup = "$iniPath.bak"
Copy-Item -Path $iniPath -Destination $backup -Force
Write-Host "Backup created: $backup" -ForegroundColor Yellow

# Read and replace commented extension lines
$raw = Get-Content $iniPath -Raw
# Attempt to uncomment common zip lines: php_zip.dll or zip
$new = $raw -replace '^[ \t]*;[ \t]*extension[ \t]*=[ \t]*php_zip\.dll','extension=php_zip.dll' -replace '^[ \t]*;[ \t]*extension[ \t]*=[ \t]*zip','extension=zip'

if ($new -eq $raw) {
    Write-Host "No obvious commented 'zip' extension lines found to uncomment. I'll add 'extension=php_zip.dll' if it's not present." -ForegroundColor Yellow
    if ($raw -notmatch "extension\s*=\s*php_zip\.dll" -and $raw -notmatch "extension\s*=\s*zip") {
        # append at end
        $new = $raw + "`r`n; Added by enable-php-zip.ps1`r`nextension=php_zip.dll`r`n"
        Write-Host "Appended 'extension=php_zip.dll' to the ini." -ForegroundColor Yellow
    }
}

Set-Content -Path $iniPath -Value $new -Force
Write-Host "Updated ini file written." -ForegroundColor Green

# Get extension_dir from PHP itself
Write-Host "Checking PHP extension_dir and presence of php_zip.dll..." -ForegroundColor Cyan
$extensionDir = & php -r "echo ini_get('extension_dir');" 2>$null
if (-not $extensionDir) { Write-Warning "Could not read extension_dir via php -r. You may want to open the ini file and confirm 'extension_dir' setting." }
else { Write-Host "extension_dir: $extensionDir" -ForegroundColor Green }

$zipDll = Join-Path $extensionDir 'php_zip.dll'
if (Test-Path $zipDll) { Write-Host "Found: $zipDll" -ForegroundColor Green }
else { Write-Warning "php_zip.dll not found at $zipDll. If missing, reinstall/replace PHP distribution in Laragon or download the matching build." }

# Show loaded modules to verify
Write-Host "Reloading PHP modules (php -m)..." -ForegroundColor Cyan
Start-Sleep -Seconds 1
$modules = & php -m 2>$null
if ($LASTEXITCODE -ne 0) {
    Write-Warning "'php -m' failed. You may need to restart Laragon or your terminal session to pick up php.ini changes."
    Write-Host "Run 'php --ini' and 'php -m' after restarting terminal." -ForegroundColor Yellow
    exit 1
}

if ($modules -match 'zip') {
    Write-Host "Success: 'zip' extension is enabled." -ForegroundColor Green
} else {
    Write-Warning "'zip' extension not listed in php -m. If you see php_zip.dll present but extension not loaded, try restarting Laragon and run this script again."
}

Write-Host "Done. If 'zip' is enabled, re-run: `composer install` in the backend folder." -ForegroundColor Cyan
Write-Host "Command suggestion:" -ForegroundColor Cyan
Write-Host "cd C:\\laragon\\www\\AKPLL\\backend" -ForegroundColor White
Write-Host "composer install" -ForegroundColor White

Write-Host "If you still see problems, paste the output of: `php --ini` and `php -m` here and I'll help further." -ForegroundColor Magenta
