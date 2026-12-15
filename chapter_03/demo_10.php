<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="£">
        <label for="make_year">Make Year</label>
        <select name="make_year" id="make_year">
            <?php
                for($i=2025; $i >= 1990; $i--){
                 
                    ?>
                    <option value="<?=$i?>"><?=$i?></option>
                    <?php
                }
                ?>
            
        </select>
    </form>
</body>
</html>