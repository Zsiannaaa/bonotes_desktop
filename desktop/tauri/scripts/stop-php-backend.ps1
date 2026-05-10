$ErrorActionPreference = "SilentlyContinue"

$runtimeDir = Join-Path (Resolve-Path (Join-Path $PSScriptRoot "..")).Path "runtime"
$pidFile = Join-Path $runtimeDir "php-server.pid"

if (-not (Test-Path $pidFile)) {
    Write-Host "No backend PID file found."
    exit 0
}

$pidValue = Get-Content $pidFile | Select-Object -First 1
if ($pidValue) {
    Stop-Process -Id $pidValue -Force
}

Remove-Item $pidFile -Force
Write-Host "Backend stopped."
