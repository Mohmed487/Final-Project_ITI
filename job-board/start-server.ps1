# Job Board Laravel Server Startup Script
Write-Host "==== Starting Job Board Server ====" -ForegroundColor Green

# Set working directory
Set-Location "D:\WorkStation\ITI_Final\job-board"

# Check if XAMPP is running
Write-Host "Checking XAMPP services..." -ForegroundColor Yellow
$xamppPath = "C:\xampp\xampp-control.exe"

# Clear Laravel cache
Write-Host "Clearing Laravel cache..." -ForegroundColor Yellow
try {
    & "C:\xampp\php\php.exe" artisan config:clear
    & "C:\xampp\php\php.exe" artisan cache:clear
    & "C:\xampp\php\php.exe" artisan route:clear
    & "C:\xampp\php\php.exe" artisan view:clear
    Write-Host "Cache cleared successfully!" -ForegroundColor Green
} catch {
    Write-Host "Warning: Could not clear cache" -ForegroundColor Yellow
}

# Start Laravel server
Write-Host "Starting Laravel development server..." -ForegroundColor Green
Write-Host "Server will be available at: http://127.0.0.1:8000" -ForegroundColor Cyan
Write-Host "Press Ctrl+C to stop the server" -ForegroundColor Yellow

& "C:\xampp\php\php.exe" artisan serve --host=127.0.0.1 --port=8000
