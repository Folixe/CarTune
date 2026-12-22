@echo off
setlocal
cd /d "%~dp0"

set "PORT=8000"
set "RULE=CarTune dev server (port %PORT%, LAN only)"

rem --- Buka firewall untuk jaringan lokal (butuh "Run as administrator", cukup sekali) ---
netsh advfirewall firewall show rule name="%RULE%" >nul 2>&1
if errorlevel 1 (
    net session >nul 2>&1
    if errorlevel 1 (
        echo [!] Aturan firewall belum ada. Klik kanan serve-hp.bat lalu pilih "Run as administrator" sekali saja.
        echo     Tanpa itu HP tidak bisa membuka web ini.
        echo.
    ) else (
        netsh advfirewall firewall add rule name="%RULE%" dir=in action=allow protocol=TCP localport=%PORT% remoteip=localsubnet profile=any >nul
        echo [OK] Firewall dibuka untuk port %PORT% ^(hanya perangkat di Wi-Fi yang sama^).
    )
)

rem --- Cari IP laptop: utamakan Mobile Hotspot Windows (192.168.137.1), lalu Wi-Fi ---
for /f "usebackq delims=" %%i in (`powershell -NoProfile -Command "$ips = Get-NetIPAddress -AddressFamily IPv4 -ErrorAction SilentlyContinue; $hs = $ips | Where-Object { $_.IPAddress -eq '192.168.137.1' }; if ($hs) { '192.168.137.1' } else { ($ips | Where-Object { $_.InterfaceAlias -like 'Wi-Fi*' -and $_.IPAddress -notlike '169.254*' } | Select-Object -First 1).IPAddress }"`) do set "LAN_IP=%%i"
if not defined LAN_IP (
    echo [X] Tidak menemukan IP Wi-Fi. Pastikan laptop tersambung ke Wi-Fi.
    pause
    exit /b 1
)

rem --- Pastikan aset siap ---
if not exist "public\storage" php artisan storage:link --no-interaction
if not exist "public\build\manifest.json" call npm run build
if exist "public\hot" del "public\hot"

rem --- APP_URL ikut IP Wi-Fi supaya foto produk (storage) bisa tampil di HP ---
set "APP_URL=http://%LAN_IP%:%PORT%"

echo.
echo ==============================================
echo   Buka di HP (Wi-Fi yang sama):
echo   http://%LAN_IP%:%PORT%
echo ==============================================
echo   Tekan Ctrl+C untuk berhenti.
echo.

cd public
php -S 0.0.0.0:%PORT% ..\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php
