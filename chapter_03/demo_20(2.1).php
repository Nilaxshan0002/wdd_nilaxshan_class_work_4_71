<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Payroll Calculation Results</h2>
    
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $hours = $_POST["hours"];
        $rate = $_POST["rate"];
        
        $grossPay = $hours * $rate;
        
        if ($grossPay > 20000) {
            $taxRate = 0.10;
        } elseif ($grossPay > 15000) {
            $taxRate = 0.08;
        } elseif ($grossPay > 10000) {
            $taxRate = 0.05;
        } else {
            $taxRate = 0.02;
        }
        
        $taxAmount = $grossPay * $taxRate;
        $netPay = $grossPay - $taxAmount;
        
        $formattedGrossPay = number_format($grossPay, 0);
        $formattedTaxAmount = number_format($taxAmount, 0);
        $formattedNetPay = number_format($netPay, 0);
        
        echo "<div>";
        echo "<span><strong>Gross Pay:</strong></span>";
        echo "<span>$formattedGrossPay</span>";
        echo "</div>";
        
        echo "<div>";
        echo "<span><strong>Tax Amount:</strong></span>";
        echo "<span>$formattedTaxAmount</span>";
        echo "</div>";
        
        echo "<div>";
        echo "<span><strong>Net Pay:</strong></span>";
        echo "<span>$formattedNetPay</span>";
        echo "</div>";
        
        echo "<div>";
        echo "<h3>Tax Brackets Applied:</h3>";
        echo "<p>Above 20,000: 10% tax</p>";
        echo "<p>Above 15,000: 8% tax</p>";
        echo "<p>Above 10,000: 5% tax</p>";
        echo "<p>Below 10,000: 2% tax</p>";
        echo "</div>";
        
        echo "<a href='demo_20(2).php'>Calculate Again</a>";
    } else {
        echo "<p>No data submitted. Please go back to the <a href='demo_20(2).php'>input form</a>.</p>";
    }
    ?>
</body>
</html>