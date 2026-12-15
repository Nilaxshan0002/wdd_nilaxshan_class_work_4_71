<!DOCTYPE html>
<html>
<head>
    <title>Payroll Calculator - Results</title>
</head>
<body>
    <h1>Payroll Calculation Results</h1>
    
    <?php
    // Check if form data was submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Get form data
        $hours = $_POST["hours"];
        $rate = $_POST["rate"];
        
        // Calculate gross pay
        $grossPay = $hours * $rate;
        
        // Calculate tax based on tax brackets
        if ($grossPay > 20000) {
            $taxRate = 0.10; // 10% tax
        } elseif ($grossPay > 15000) {
            $taxRate = 0.08; // 8% tax
        } elseif ($grossPay > 10000) {
            $taxRate = 0.05; // 5% tax
        } else {
            $taxRate = 0.02; // 2% tax
        }
        
        // Calculate tax amount
        $taxAmount = $grossPay * $taxRate;
        
        // Calculate net pay
        $netPay = $grossPay - $taxAmount;
        
        // Format numbers with commas
        $formattedGrossPay = number_format($grossPay, 0);
        $formattedTaxAmount = number_format($taxAmount, 0);
        $formattedNetPay = number_format($netPay, 0);
        
        // Display results
        echo "<p><strong>Gross Pay:</strong> $formattedGrossPay</p>";
        echo "<p><strong>Tax Amount:</strong> $formattedTaxAmount</p>";
        echo "<p><strong>Net Pay:</strong> $formattedNetPay</p>";
        
        // Display tax information
        echo "<h3>Tax Brackets Applied:</h3>";
        echo "<p>Above 20,000: 10% tax</p>";
        echo "<p>Above 15,000: 8% tax</p>";
        echo "<p>Above 10,000: 5% tax</p>";
        echo "<p>Below 10,000: 2% tax</p>";
        
        // Back button
        echo "<br><a href='demo_20(1).html'>Calculate Again</a>";
    } else {
        // If someone tries to access this page directly
        echo "<p>No data submitted. Please go back to the <a href='demo_20(1).html'>input form</a>.</p>";
    }
    ?>
</body>
</html>