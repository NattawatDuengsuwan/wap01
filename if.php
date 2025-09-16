<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $a=50;
    switch ($a)
    {
        case ($a >=60) : echo"Your score  C";
        break;  
        case ($a >=50) : echo"Your score  is Pass";
        break;  
        default : echo "Your score FAIL";
    }
    ?>
</body>
</html>