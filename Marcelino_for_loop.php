<!---Marcelino, Princess Camille
CYB 201
NOV 27, 2025--->
<?php
$price=2.99;
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Arrays</title>
        <link rel="stylesheet" href="css/styles.css">
    </head>
        <?php include 'header.php';?>
        <h1>Choco Loco Store</h1>
        <h2>Prices Guide Per Pack</h2>
        <p>For your sweet cravings</p><br>
        <p><b>BUY BULK AND GET A DISCOUNT!</b></p>
    <body>
    <p>
        <?php
            for ($i=10; $i<= 100; $i =$i+10) {
            echo $i;
            echo ' packs cost $';
            echo $price*$i;
            ECHO '<br>';
        }
        ?>
    </p>
    <?php include 'footer.php';?>
    </body>
</html>

