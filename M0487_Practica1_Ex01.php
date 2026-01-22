<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Practica 1</title>
</head>
<body>
    <!-- HTML -->
     <h2>Practica 1</h2>
     <h3>Ejercicio 01</h3>
    <!-- PHP -->
    <?php
        // Input
        $x = 4;
        $y = 5;

        // Logic
        $sum = $x + $y;
        $sub = $x - $y;
        $mult = $x * $y;
        $div = $x / $y; 
        $triArea = $x * $y / 2;
    
        // Output
        echo "The numbers are ".$x." and ".$y."<br>";
        echo "The sum of ".$x." + ".$y." = ".$sum."<br>";
        echo "The substraction of ".$x." - ".$y." = ".$sub."<br>";
        echo "The multiplication of ".$x." * ".$y." = ".$mult."<br>";
        echo "The division of ".$x." / ".$y." = ".$div."<br>";
       
        if ($x > $y) {
            echo "The greatest number is ".$x."<br>";
        }
        else if ($x < $y){
            echo "The greatest number is ".$y."<br>";
        }
        else{
            echo "Both numbers are equal "."<br>";
        }

        echo "The triange area is ".$triArea."<br>";
    ?>
</body>
</html>