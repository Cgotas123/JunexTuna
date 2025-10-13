@echo off
echo ========================================
echo JunexTuna Payroll Enhancement Setup
echo ========================================

echo.
echo [1/6] Installing DomPDF for PDF generation...
composer require barryvdh/laravel-dompdf

echo.
echo [2/6] Running database migrations...
php artisan migrate --force

echo.
echo [3/6] Seeding overtime rules...
php artisan db:seed --class=OvertimeRulesSeeder --force

echo.
echo [4/6] Seeding tax tables...
php artisan db:seed --class=TaxTablesSeeder --force

echo.
echo [5/6] Publishing DomPDF configuration...
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"

echo.
echo [6/6] Clearing application cache...
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

echo.
echo ========================================
echo Setup Complete!
echo ========================================
echo.
echo Enhanced payroll features are now available:
echo - Bonuses/Allowances Management
echo - Holiday Classification with Multipliers
echo - Advanced Overtime Rules
echo - Configurable Tax Tables by Year
echo - PDF Payslip Generation
echo.
echo Access the admin panel to configure:
echo - Overtime Rules: /admin/overtime-rules
echo - Tax Tables: /admin/tax-tables
echo - Holiday Management: /admin/holidays
echo.
echo Documentation: PAYROLL_ENHANCEMENTS.md
echo.
pause
