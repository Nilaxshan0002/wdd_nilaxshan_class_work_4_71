<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll Calculator - Results</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .result-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .result-label {
            font-weight: bold;
            color: #555;
        }
        .result-value {
            color: #333;
        }
        .tax-info {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
            font-size: 14px;
        }
        .tax-info h3 {
            margin-top: 0;
            color: #555;
        }
        .back-button {
            display: block;
            text-align: center;
            margin-top: 20px;
            padding: 10px;
            background-color: #2196F3;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        .back-button:hover {
            background-color: #0b7dda;
        }
    </style>
</head>
<body>
    <div class="container">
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
            echo "<div class='result-item'>";
            echo "<span class='result-label'>Gross Pay:</span>";
            echo "<span class='result-value'>$formattedGrossPay</span>";
            echo "</div>";
            
            echo "<div class='result-item'>";
            echo "<span class='result-label'>Tax Amount:</span>";
            echo "<span class='result-value'>$formattedTaxAmount</span>";
            echo "</div>";
            
            echo "<div class='result-item'>";
            echo "<span class='result-label'>Net Pay:</span>";
            echo "<span class='result-value'>$formattedNetPay</span>";
            echo "</div>";
            
            // Display tax information
            echo "<div class='tax-info'>";
            echo "<h3>Tax Brackets Applied:</h3>";
            echo "<p>Above 20,000: 10% tax</p>";
            echo "<p>Above 15,000: 8% tax</p>";
            echo "<p>Above 10,000: 5% tax</p>";
            echo "<p>Below 10,000: 2% tax</p>";
            echo "</div>";
            
            // Back button
            echo "<a href='demo_20.html' class='back-button'>Calculate Again</a>";
        } else {
            // If someone tries to access this page directly
            echo "<p>No data submitted. Please go back to the <a href='demo_20.html'>input form</a>.</p>";
        }
        ?>
    </div>
</body>
</html>