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
     <h3>Ejercicio 03</h3>
    <!-- PHP -->
    <?php
        $x = 12;
        $y = 15;
        $i = 0;


        for ($i = 0; $i <= $x; $i += 2){
            echo $i.",";
        }

        echo "<br><br>";

        $i = $y;

        while ($i >= 0){
            echo $i.",";
            $i -= 1;
        }
        
        echo "<br><br>";

        $i = $x;
        while ($i <= $y){
            echo $i.",";
            $i += 1;
        }
    ?>
</body>
</html>