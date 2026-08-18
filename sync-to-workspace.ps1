# PowerShell Sync Script: Copy all WebFoundry files to C:\Users\Gyan\WebFoundary
$source = "C:\Users\AI\WebFoundary"
$dest = "C:\Users\Gyan\WebFoundary"

Write-Host "Syncing Foundry OnePage from $source to $dest..." -ForegroundColor Cyan

if (!(Test-Path $dest)) {
    New-Item -ItemType Directory -Path $dest -Force | Out-Null
}

Copy-Item -Path "$source\*" -Destination $dest -Recurse -Force
Write-Host "Sync complete! All files copied successfully to $dest." -ForegroundColor Green
