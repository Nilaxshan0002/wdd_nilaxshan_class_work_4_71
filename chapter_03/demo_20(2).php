<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Payroll Calculator</h2>
    <form action="demo_20(2.1).php" method="post">
        <div>
            <label for="hours">Hours:</label>
            <input type="number" id="hours" name="hours" step="0.5" min="0" required>
        </div>
        <br>
        <div>
            <label for="rate">Rate:</label>
            <input type="number" id="rate" name="rate" min="0" required>
        </div>
        <br>
        <button type="submit">Calculate</button>
    </form>
</body>
</html>