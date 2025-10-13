# Payroll System Enhancements

## Overview
The JunexTuna Payroll System has been enhanced with comprehensive features for advanced payroll processing, including bonuses/allowances management, configurable overtime rules, holiday pay multipliers, dynamic tax tables, and PDF payslip generation.

## New Features

### 1. Bonuses & Allowances Management

#### Batch Processing
- **Batch Bonus**: Apply the same bonus amount to all employees during payroll processing
- **Batch Allowance**: Apply the same allowance amount to all employees during payroll processing
- **Types Available**:
  - Performance Bonus
  - Holiday Bonus
  - 13th Month Pay
  - Overtime Premium
  - Night Differential
  - Hazard Pay
  - General Allowance
  - Transportation Allowance
  - Meal Allowance
  - Commission
  - Other

#### Individual Management
- Add/remove bonuses per employee after payroll creation
- Specify if bonus is taxable or non-taxable
- Automatic recalculation of gross/net salary when bonuses are modified
- Detailed bonus breakdown in payslips

### 2. Holiday Classification & Multipliers

#### Holiday Types
- **Regular Holiday**: 2.0x pay multiplier, 2.6x overtime multiplier
- **Special Non-Working Holiday**: 1.3x pay multiplier, 1.69x overtime multiplier
- **National Holiday**: 2.0x pay multiplier, 2.6x overtime multiplier

#### Features
- Configurable multipliers per holiday
- Automatic application during payroll processing
- Support for custom holiday types with custom multipliers

### 3. Advanced Overtime Rules

#### Rule Types
- **Daily Overtime**: Standard >8 hours (1.25x multiplier)
- **Rest Day Overtime**: Weekend work (1.30x for first 8 hours, 1.69x for excess)
- **Holiday Overtime**: Holiday work (2.60x multiplier)
- **Night Differential**: 10PM-6AM work (1.10x multiplier)
- **Weekend Premium**: Weekend work multiplier

#### Configuration
- Min/max hours per rule
- Applies to weekends/holidays flags
- Active/inactive status
- Cascading rule application (highest applicable multiplier wins)

### 4. Configurable Tax Tables

#### Features
- Year-based tax brackets
- Configurable tax rates per bracket
- Base tax + excess rate calculation
- Copy tax tables between years
- Automatic tax calculation using current year rates

#### Default 2024/2025 Tax Brackets
- ₱0 - ₱20,833: 0% (Tax-exempt)
- ₱20,833 - ₱33,333: 15%
- ₱33,333 - ₱66,667: 20%
- ₱66,667 - ₱166,667: 25%
- ₱166,667 - ₱666,667: 30%
- Above ₱666,667: 35%

### 5. PDF Payslip Generation

#### Features
- Professional PDF layout
- Company branding
- Detailed earnings/deductions breakdown
- Bonus/allowance itemization
- Government contributions breakdown
- Automatic filename generation
- Download or view options

## Database Schema

### New Tables

#### `payroll_bonuses`
- `id`: Primary key
- `payroll_id`: Foreign key to payrolls
- `employee_id`: Foreign key to employees
- `bonus_type`: Type of bonus/allowance
- `amount`: Bonus amount
- `description`: Optional description
- `is_taxable`: Whether bonus is subject to tax
- `applied_date`: Date bonus was applied

#### `overtime_rules`
- `id`: Primary key
- `name`: Rule name
- `rule_type`: Type of overtime rule
- `multiplier`: Pay multiplier
- `min_hours`: Minimum hours to qualify
- `max_hours`: Maximum hours (optional)
- `applies_to_weekends`: Weekend applicability
- `applies_to_holidays`: Holiday applicability
- `is_active`: Active status

#### `tax_tables`
- `id`: Primary key
- `year`: Tax year
- `bracket_min`: Minimum income for bracket
- `bracket_max`: Maximum income for bracket
- `tax_rate`: Tax rate for bracket
- `base_tax`: Base tax amount
- `excess_rate`: Rate for excess over minimum
- `description`: Bracket description
- `is_active`: Active status

### Modified Tables

#### `holidays`
- Added `pay_multiplier`: Holiday pay multiplier
- Added `overtime_multiplier`: Holiday overtime multiplier

## Installation & Setup

### 1. Install Dependencies
```bash
composer require barryvdh/laravel-dompdf
```

### 2. Run Migrations
```bash
php artisan migrate
```

### 3. Seed Default Data
```bash
php artisan db:seed --class=OvertimeRulesSeeder
php artisan db:seed --class=TaxTablesSeeder
```

### 4. Clear Cache
```bash
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## Usage Guide

### Processing Payroll with Enhancements

1. **Navigate to Payroll Management**
   - Go to Admin → Payroll → Salary Processing

2. **Select Payroll Period**
   - Choose from predefined periods or custom date ranges

3. **Add Batch Bonuses/Allowances (Optional)**
   - Select bonus type and amount
   - Select allowance type and amount
   - These will be applied to all employees

4. **Process Payroll**
   - System automatically applies:
     - Holiday pay with correct multipliers
     - Overtime pay using configured rules
     - Tax calculation using current year rates
     - Government contributions (SSS, PhilHealth, Pag-IBIG)

### Managing Individual Bonuses

1. **View Payroll Details**
   - Click "View Details" on any payroll record

2. **Add Individual Bonus**
   - Select bonus type
   - Enter amount and description
   - Choose if taxable or non-taxable
   - Click "Add"

3. **Remove Bonus**
   - Click trash icon next to bonus
   - Confirm removal

### Configuring Overtime Rules

1. **Navigate to Overtime Rules**
   - Go to Admin → Payroll → Overtime Rules

2. **Create New Rule**
   - Set rule type and multiplier
   - Configure min/max hours
   - Set weekend/holiday applicability
   - Activate rule

### Managing Tax Tables

1. **Navigate to Tax Tables**
   - Go to Admin → Payroll → Tax Tables

2. **Create Tax Bracket**
   - Set year and income range
   - Configure tax rate and base amounts
   - Activate bracket

3. **Copy Between Years**
   - Use "Copy Year" function to duplicate tax structure

### Generating Payslips

1. **View Payslip**
   - Click "View Payslip" for web preview

2. **Download PDF**
   - Click "Download PDF" for formatted PDF file
   - File automatically named with employee ID and period

## API Endpoints

### Payroll Management
- `GET /admin/payroll` - List payrolls
- `POST /admin/payroll/process` - Process new payroll
- `GET /admin/payroll/{id}` - View payroll details
- `GET /admin/payroll/{id}/payslip` - View payslip
- `GET /admin/payroll/{id}/payslip/pdf` - Download PDF payslip

### Bonus Management
- `POST /admin/payroll/{id}/bonus` - Add bonus
- `DELETE /admin/payroll/bonus/{id}` - Remove bonus

### Configuration
- `GET /admin/overtime-rules` - Manage overtime rules
- `GET /admin/tax-tables` - Manage tax tables
- `GET /admin/holidays` - Manage holidays with multipliers

## Calculation Logic

### Overtime Calculation
1. Check if attendance has overtime hours (clock_out > scheduled_end)
2. Determine if date is weekend or holiday
3. Apply highest applicable overtime rule multiplier
4. Calculate: overtime_hours × hourly_rate × multiplier

### Holiday Pay Calculation
1. Check if employee worked on holiday
2. Get holiday pay multiplier (default or custom)
3. Calculate: daily_rate × multiplier

### Tax Calculation
1. Calculate taxable income (gross - government contributions)
2. Find applicable tax bracket for current year
3. Calculate: base_tax + (excess × excess_rate)

### Net Salary Calculation
```
Gross Salary = Basic + Overtime + Holiday Pay + Taxable Bonuses - Absent Deductions
Total Deductions = Tax + SSS + PhilHealth + Pag-IBIG + Late + Absent Deductions
Net Salary = Gross Salary + Non-taxable Allowances - Total Deductions
```

## Troubleshooting

### Common Issues

1. **PDF Generation Fails**
   - Ensure DomPDF is installed: `composer require barryvdh/laravel-dompdf`
   - Check file permissions for storage directory

2. **Tax Calculation Errors**
   - Verify tax tables exist for current year
   - Check if tax brackets have gaps or overlaps

3. **Overtime Not Calculating**
   - Ensure overtime rules are active
   - Check min_hours requirements
   - Verify attendance has clock_out time

4. **Bonus Not Appearing**
   - Check if bonus is marked as taxable/non-taxable
   - Verify payroll status (bonuses only editable when pending)

### Performance Optimization

1. **Database Indexes**
   - Ensure indexes on payroll_period, employee_id, year fields
   - Consider composite indexes for frequent queries

2. **Caching**
   - Cache tax tables and overtime rules
   - Use query optimization for large payroll batches

## Security Considerations

1. **Access Control**
   - Only admin users can process payroll
   - Bonus modifications restricted to pending payrolls

2. **Data Validation**
   - All monetary inputs validated for positive values
   - Tax rates limited to reasonable ranges (0-100%)

3. **Audit Trail**
   - All payroll modifications logged
   - Bonus additions/removals tracked with timestamps

## Future Enhancements

### Planned Features
1. **Employee Self-Service**
   - View own payslips
   - Download PDF payslips
   - Bonus request workflow

2. **Advanced Reporting**
   - Payroll summary reports
   - Tax withholding reports
   - Government contribution reports

3. **Integration**
   - Bank file generation for direct deposit
   - Government reporting (BIR, SSS, PhilHealth)
   - Accounting system integration

4. **Workflow**
   - Multi-level payroll approval
   - Automated payroll scheduling
   - Email notifications

## Support

For technical support or feature requests, please contact the development team or refer to the application documentation.
