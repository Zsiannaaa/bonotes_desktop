param(
    [string]$HostName = "127.0.0.1",
    [int]$Port = 8765
)

$ErrorActionPreference = "Stop"

$projectRoot = (Resolve-Path (Join-Path $PSScriptRoot "..\..\..")).Path
$publicDir = Join-Path $projectRoot "public"
$runtimeDir = Join-Path (Resolve-Path (Join-Path $PSScriptRoot "..")).Path "runtime"
$pidFile = Join-Path $runtimeDir "php-server.pid"

if (-not (Test-Path $runtimeDir)) {
    New-Item -ItemType Directory -Path $runtimeDir | Out-Null
}

if (Test-Path $pidFile) {
    $existingPid = (Get-Content $pidFile -ErrorAction SilentlyContinue | Select-Object -First 1)
    if ($existingPid) {
        $proc = Get-Process -Id $existingPid -ErrorAction SilentlyContinue
        if ($proc) {
            Write-Host "Backend already running (PID: $existingPid)"
            exit 0
        }
    }
    Remove-Item $pidFile -Force -ErrorAction SilentlyContinue
}

$phpCmd = Get-Command php -ErrorAction SilentlyContinue
if (-not $phpCmd) {
    throw "PHP CLI not found in PATH. Add PHP to PATH before running Tauri desktop."
}

$argList = @("-S", "$HostName`:$Port", "-t", $publicDir)
$proc = Start-Process -FilePath $phpCmd.Source -ArgumentList $argList -PassThru -WindowStyle Hidden
$proc.Id | Set-Content $pidFile

$healthUrl = "http://$HostName`:$Port/api/health"
$maxAttempts = 50
$ready = $false

for ($i = 0; $i -lt $maxAttempts; $i++) {
    Start-Sleep -Milliseconds 200
    try {
        $resp = Invoke-WebRequest -UseBasicParsing -Uri $healthUrl -TimeoutSec 2
        if ($resp.StatusCode -eq 200) {
            $ready = $true
            break
        }
    } catch {
        # keep waiting
    }
}

if (-not $ready) {
    Write-Host "Backend failed health check at $healthUrl"
    try {
        Stop-Process -Id $proc.Id -Force -ErrorAction SilentlyContinue
    } catch {}
    Remove-Item $pidFile -Force -ErrorAction SilentlyContinue
    exit 1
}

Write-Host "Backend ready at http://$HostName`:$Port"
exit 0
