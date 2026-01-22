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
     <h3>Ejercicio 02</h3>
    <!-- PHP -->
    <?php

        $number = 5;
        
    
        switch ($number){
            case 1:$number = 1;
                echo "Today is Monday";
                break;

            case 2:$number = 2;
                echo "Today is Tuesday";
                break;
             
            case 3:$number = 3;
                echo "Today is Wednesday";
                break;

            case 4:$number = 4;
                echo "Today is Thursday";
                break;

            case 5:$number = 5;
                echo "Today is Friday";
                break;
            
            case 6:$number = 6;
                echo "Today is Saturday";
                break;

            case 7:$number = 7;
                echo "Today is Sunday";
                break;

            default:
                echo "Value not corresponding to any day";
        }
    
    ?>
</body>
</html>