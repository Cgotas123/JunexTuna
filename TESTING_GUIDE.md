# Payroll Enhancement Testing Guide

## Pre-Testing Setup

### 1. Run Setup Script
```bash
# Execute the setup script
setup-payroll-enhancements.bat
```

### 2. Verify Installation
- Check that DomPDF is installed in `composer.json`
- Verify new database tables exist:
  - `payroll_bonuses`
  - `overtime_rules` 
  - `tax_tables`
  - `holidays` (with new multiplier columns)

### 3. Seed Data Verification
- Navigate to `/admin/overtime-rules` - should show 5 default rules
- Navigate to `/admin/tax-tables` - should show 2024/2025 tax brackets
- Check that holidays table has multiplier columns

## Testing Scenarios

### 1. Basic Payroll Processing with Batch Bonuses

#### Test Steps:
1. Navigate to `/admin/payroll`
2. Select payroll period (e.g., "First Half of October 2025")
3. Set pay date to future date
4. Add batch bonus:
   - Type: "Performance Bonus"
   - Amount: 5000
5. Add batch allowance:
   - Type: "Transportation"
   - Amount: 2000
6. Click "Process Payroll"

#### Expected Results:
- All active employees get payroll records
- Each employee has ₱5,000 performance bonus (taxable)
- Each employee has ₱2,000 transportation allowance (non-taxable)
- Tax calculated on gross + taxable bonuses
- Net salary includes non-taxable allowances

### 2. Holiday Pay with Custom Multipliers

#### Test Steps:
1. Create a holiday at `/admin/holidays/create`:
   - Name: "Test Holiday"
   - Date: Within payroll period
   - Type: "regular"
   - Pay Multiplier: 2.5 (custom)
   - Overtime Multiplier: 3.0 (custom)
2. Create attendance record for employee on holiday date with "present" status
3. Process payroll for period containing holiday

#### Expected Results:
- Holiday pay calculated as: daily_rate × 2.5
- If employee worked overtime on holiday: overtime_rate × 3.0

### 3. Advanced Overtime Rules

#### Test Steps:
1. Create attendance records:
   - Weekday: 8 AM - 7 PM (3 hours overtime)
   - Saturday: 8 AM - 6 PM (10 hours weekend work)
   - Holiday: 8 AM - 8 PM (12 hours holiday work)
2. Process payroll

#### Expected Results:
- Weekday overtime: 3 hours × hourly_rate × 1.25
- Weekend work: First 8 hours × 1.30, remaining 2 hours × 1.69
- Holiday work: 12 hours × holiday_overtime_multiplier

### 4. Individual Bonus Management

#### Test Steps:
1. View payroll details for any processed payroll
2. Add individual bonus:
   - Type: "Commission"
   - Amount: 3000
   - Description: "Sales bonus"
   - Taxable: Yes
3. Add individual allowance:
   - Type: "Meal Allowance"
   - Amount: 1500
   - Taxable: No
4. Remove one bonus

#### Expected Results:
- Payroll totals automatically recalculated
- Tax recalculated based on new taxable income
- Net salary updated correctly
- Bonus appears in detailed breakdown

### 5. PDF Payslip Generation

#### Test Steps:
1. View any payroll record
2. Click "View Payslip" - opens in new tab
3. Click "Download PDF" - downloads file
4. Verify PDF content includes:
   - Employee information
   - Earnings breakdown
   - Deductions breakdown
   - Bonus/allowance details
   - Net pay calculation

#### Expected Results:
- PDF generates without errors
- All monetary values display correctly
- Company branding appears
- File named correctly (payslip-EMP0001-period.pdf)

### 6. Tax Table Configuration

#### Test Steps:
1. Navigate to `/admin/tax-tables`
2. Create new tax bracket for 2025:
   - Min: 100000, Max: 200000
   - Base Tax: 15000, Excess Rate: 0.28
3. Copy 2024 brackets to 2026
4. Process payroll with high-salary employee

#### Expected Results:
- New bracket appears in 2025 list
- 2026 shows copied brackets
- Tax calculation uses new bracket for applicable employees

### 7. Overtime Rules Management

#### Test Steps:
1. Navigate to `/admin/overtime-rules`
2. Create custom rule:
   - Name: "Night Shift Premium"
   - Type: "night_differential"
   - Multiplier: 1.15
   - Min Hours: 4
   - Applies to weekends/holidays: Yes
3. Deactivate existing rule
4. Process payroll with night shift attendance

#### Expected Results:
- New rule appears in active list
- Deactivated rule shows as inactive
- Payroll calculation uses new night differential rate

## Performance Testing

### 1. Large Batch Processing
- Create 100+ active employees
- Process payroll with batch bonuses
- Verify completion time < 30 seconds
- Check memory usage remains reasonable

### 2. PDF Generation Load
- Generate 50+ payslips simultaneously
- Verify no timeout errors
- Check PDF quality remains consistent

## Error Handling Testing

### 1. Invalid Data Entry
- Try negative bonus amounts
- Enter invalid tax rates (>100%)
- Submit empty required fields
- Verify proper validation messages

### 2. Missing Dependencies
- Temporarily remove DomPDF
- Try PDF generation
- Verify graceful error handling

### 3. Database Constraints
- Try duplicate tax brackets for same year/range
- Attempt to delete active overtime rule
- Verify constraint violations handled properly

## Integration Testing

### 1. End-to-End Payroll Flow
1. Create employees with various salaries
2. Set up holidays with custom multipliers
3. Configure overtime rules
4. Create attendance records (normal, overtime, holiday, weekend)
5. Process payroll with batch bonuses
6. Add individual bonuses to some employees
7. Generate PDF payslips
8. Verify all calculations are accurate

### 2. Multi-Period Testing
1. Process payroll for multiple periods
2. Verify no data conflicts between periods
3. Check that bonuses don't carry over incorrectly
4. Ensure tax calculations use correct year tables

## Regression Testing

### 1. Existing Functionality
- Verify basic payroll processing still works
- Check employee management unchanged
- Ensure attendance tracking unaffected
- Confirm user authentication/authorization intact

### 2. Data Integrity
- Process payroll before and after enhancements
- Compare basic salary calculations
- Verify government contributions unchanged
- Check that existing payroll records display correctly

## Browser Compatibility

### Test Browsers:
- Chrome (latest)
- Firefox (latest)
- Edge (latest)
- Safari (if available)

### Test Features:
- Payroll form submission
- PDF download
- Modal dialogs (tax table copy)
- Responsive design on mobile

## Security Testing

### 1. Access Control
- Try accessing admin routes as employee user
- Verify bonus modification restricted to pending payrolls
- Check that only authorized users can download payslips

### 2. Input Validation
- Test SQL injection in form fields
- Try XSS attacks in description fields
- Verify CSRF protection on all forms

## Troubleshooting Common Issues

### Issue: PDF Generation Fails
**Solution:** 
```bash
composer require barryvdh/laravel-dompdf
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

### Issue: Tax Calculation Returns 0
**Check:**
- Tax tables exist for current year
- Tax brackets don't have gaps
- Employee income falls within defined brackets

### Issue: Overtime Not Calculating
**Check:**
- Overtime rules are active
- Attendance has clock_out time
- Min hours requirement met
- Rule applies to correct day type (weekend/holiday)

### Issue: Bonus Not Appearing in Payslip
**Check:**
- Bonus marked as taxable/non-taxable correctly
- Payroll status allows modifications
- Bonus amount > 0

## Performance Benchmarks

### Acceptable Performance:
- Payroll processing: < 2 seconds per employee
- PDF generation: < 5 seconds per payslip
- Page load times: < 3 seconds
- Database queries: < 100ms average

### Memory Usage:
- Payroll processing: < 128MB for 100 employees
- PDF generation: < 64MB per payslip
- Normal operations: < 32MB

## Sign-off Checklist

- [ ] All test scenarios pass
- [ ] No critical bugs identified
- [ ] Performance meets benchmarks
- [ ] Security tests pass
- [ ] Documentation complete
- [ ] Setup script works correctly
- [ ] Rollback plan available
- [ ] User training materials ready

## Post-Deployment Monitoring

### Monitor These Metrics:
- Payroll processing success rate
- PDF generation success rate
- Average response times
- Error rates in logs
- User adoption of new features

### Key Log Files:
- `storage/logs/laravel.log` - Application errors
- Web server access logs - Performance metrics
- Database slow query logs - Optimization opportunities
