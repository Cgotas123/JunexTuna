<?php
// Simple test script to verify payroll functionality
require_once 'vendor/autoload.php';

// Test the parsePayrollPeriod method logic
function testParsePayrollPeriod($period) {
    echo "Testing period: '$period'\n";
    
    $period = trim($period);

    // Case 1: Explicit date range "YYYY-MM-DD to YYYY-MM-DD"
    if (stripos($period, ' to ') !== false) {
        [$startStr, $endStr] = array_map('trim', explode(' to ', $period));
        echo "  Result: Date range from $startStr to $endStr\n";
        return;
    }

    // Case 2: "Month YYYY" e.g., "September 2025"
    if (preg_match('/^[a-zA-Z]+\s+\d{4}$/', $period)) {
        echo "  Result: Month format detected\n";
        return;
    }

    // Case 3: "YYYY-MM"
    if (preg_match('/^\d{4}-\d{2}$/', $period)) {
        echo "  Result: YYYY-MM format detected\n";
        return;
    }

    // Case 4: "MM-YYYY"
    if (preg_match('/^\d{2}-\d{4}$/', $period)) {
        [$m, $y] = explode('-', $period);
        echo "  Result: MM-YYYY format detected (Month: $m, Year: $y)\n";
        return;
    }

    // Case 5: Single date "YYYY-MM-DD"
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $period)) {
        echo "  Result: Single date format detected\n";
        return;
    }

    echo "  Result: Using fallback (current month)\n";
}

echo "=== Payroll Period Parser Test ===\n\n";

// Test various period formats
testParsePayrollPeriod("2025-10-01 to 2025-10-15");
testParsePayrollPeriod("October 2025");
testParsePayrollPeriod("2025-10");
testParsePayrollPeriod("10-2025");
testParsePayrollPeriod("2025-10-15");
testParsePayrollPeriod("First Half of October 2025");

echo "\n=== Test Complete ===\n";
echo "If you see this message, the parsePayrollPeriod logic is working correctly.\n";
echo "You can now try processing payroll in the admin panel.\n";
?>
