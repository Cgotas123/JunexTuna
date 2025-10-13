# Admin Quick Reference - Enhanced Payroll Features

## 🚀 Quick Setup
1. Run `setup-payroll-enhancements.bat`
2. Access admin panel: `/admin`
3. Configure overtime rules: `/admin/overtime-rules`
4. Set up tax tables: `/admin/tax-tables`

## 💰 Processing Payroll

### Basic Payroll
1. **Admin → Payroll → Salary Processing**
2. Select period and pay date
3. Click "Process Payroll"

### With Batch Bonuses
1. Select bonus type and amount (applied to all employees)
2. Select allowance type and amount (non-taxable)
3. Process normally

### Individual Bonuses
1. **View Details** on any payroll record
2. Use "Add New Bonus/Allowance" form
3. Specify type, amount, and taxability

## 🎯 Holiday Configuration

### Standard Holidays
- **Regular Holiday**: 2.0x pay, 2.6x overtime
- **Special Holiday**: 1.3x pay, 1.69x overtime
- **National Holiday**: 2.0x pay, 2.6x overtime

### Custom Multipliers
1. **Admin → Holidays → Create/Edit**
2. Set custom pay_multiplier and overtime_multiplier
3. Leave blank to use defaults

## ⏰ Overtime Rules

### Default Rules
- **Daily OT**: >8 hours = 1.25x
- **Rest Day**: Weekend = 1.30x (first 8h), 1.69x (excess)
- **Holiday OT**: Holiday work = 2.60x
- **Night Differential**: 10PM-6AM = 1.10x

### Creating Custom Rules
1. **Admin → Payroll → Overtime Rules**
2. Set rule type, multiplier, min/max hours
3. Configure weekend/holiday applicability

## 💸 Tax Management

### Current Tax Brackets (2024/2025)
| Income Range | Rate | Base Tax | Excess Rate |
|--------------|------|----------|-------------|
| ₱0 - ₱20,833 | 0% | ₱0 | 0% |
| ₱20,833 - ₱33,333 | 15% | ₱0 | 15% |
| ₱33,333 - ₱66,667 | 20% | ₱1,875 | 20% |
| ₱66,667 - ₱166,667 | 25% | ₱8,541.80 | 25% |
| ₱166,667 - ₱666,667 | 30% | ₱33,541.80 | 30% |
| Above ₱666,667 | 35% | ₱183,541.80 | 35% |

### Managing Tax Tables
1. **Admin → Payroll → Tax Tables**
2. Filter by year
3. Use "Copy Year" to duplicate brackets
4. Create/edit individual brackets

## 📄 PDF Payslips

### Generating Payslips
- **View Payslip**: Web preview
- **Download PDF**: Formatted PDF file
- **Bulk Generation**: Process multiple at once

### PDF Features
- Professional layout
- Detailed breakdowns
- Bonus itemization
- Government contributions
- Auto-generated filenames

## 🔧 Common Tasks

### Monthly Payroll Process
1. Verify attendance records complete
2. Check holiday calendar updated
3. Process payroll with any batch bonuses
4. Review and authorize payrolls
5. Generate payslips
6. Mark as disbursed after payment

### Year-End Setup
1. Copy current tax tables to next year
2. Review and update overtime rules
3. Set up holiday calendar for new year
4. Process 13th month pay as batch bonus

### Troubleshooting Payroll
1. **Zero overtime pay**: Check overtime rules active
2. **Wrong tax amount**: Verify tax tables for year
3. **Missing bonuses**: Check payroll status (pending only)
4. **PDF errors**: Ensure DomPDF installed

## 📊 Calculation Formulas

### Gross Salary
```
Basic Salary + Overtime Pay + Holiday Pay + Taxable Bonuses - Absent Deductions
```

### Tax Calculation
```
Taxable Income = Gross Salary - (SSS + PhilHealth + Pag-IBIG)
Tax = Base Tax + (Taxable Income - Bracket Min) × Excess Rate
```

### Net Salary
```
Gross Salary + Non-taxable Allowances - Total Deductions
```

### Overtime Pay
```
Overtime Hours × Hourly Rate × Applicable Multiplier
```

## 🎛️ System Settings

### Payroll Configuration
- **Working days per month**: 22 (configurable in code)
- **Working hours per month**: 160 (configurable in code)
- **Standard work hours**: 8 hours (9 AM - 5 PM)
- **Overtime threshold**: >8 hours daily

### Government Contributions
- **SSS**: Bracket-based (₱180 - ₱1,350)
- **PhilHealth**: 1.5% of salary (max ₱100,000 base)
- **Pag-IBIG**: 1% (≤₱1,500) or 2% (>₱1,500), max ₱100

## 🚨 Important Notes

### Security
- Only admins can process payroll
- Bonuses only editable on pending payrolls
- All changes logged with timestamps

### Data Integrity
- Payroll recalculates automatically when bonuses added/removed
- Tax uses current year tables
- Overtime rules cascade (highest applicable wins)

### Backup Recommendations
- Daily database backups
- Export payroll data before major changes
- Keep audit trail of all modifications

## 📞 Support Contacts

### Technical Issues
- Check `storage/logs/laravel.log` for errors
- Verify database connectivity
- Ensure all migrations completed

### Business Rules
- Refer to `PAYROLL_ENHANCEMENTS.md` for detailed documentation
- Review `TESTING_GUIDE.md` for validation procedures
- Contact HR for policy clarifications

## 🔄 Regular Maintenance

### Weekly
- [ ] Verify attendance data complete
- [ ] Check for system errors in logs
- [ ] Review pending payroll corrections

### Monthly
- [ ] Process payroll for all employees
- [ ] Generate and distribute payslips
- [ ] Update holiday calendar if needed
- [ ] Review overtime rule effectiveness

### Quarterly
- [ ] Review tax table accuracy
- [ ] Analyze payroll processing performance
- [ ] Update system documentation
- [ ] Train new admin users

### Annually
- [ ] Set up new year tax tables
- [ ] Review and update overtime policies
- [ ] Archive old payroll data
- [ ] Conduct system security review
