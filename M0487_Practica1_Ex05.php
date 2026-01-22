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
     <h3>Ejercicio 05</h3>
    <!-- PHP -->
    <?php
        $i = 100;
        $num = 0;
        $nextNum = 0;
        $oddNum = 0;
        $evenNum = 0;

        while ($nextNum < $i){
            $nextNum = $num + $nextNum;
            $num = random_int(1,20);
            if($num %2 == 0){
                $evenNum++;
            }
            else{
                $oddNum++;
            }
            echo $num.",";
        }

        echo"<br>";
        echo "The sum total is ".$nextNum;
        echo"<br>";
        echo "There were ".$oddNum." odd numbers.";
        echo"<br>";
        echo "There were ".$evenNum." even numbers.";
    ?>
</body>
</html>