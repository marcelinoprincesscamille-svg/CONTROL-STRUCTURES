<!---Marcelino, Princess Camille
CYB 201
NOV 27, 2025--->
<?php
$chocolates=['Dark', 'Milk', 'White','Strawberry'];
$i=0;

?>
<!DOCTYPE html>
<html>
    <head>
        <title>While Loop</title>
        <link rel="stylesheet" href="css/styles.css">
    </head>
    <body>
        <?php include 'header.php';?>
        <h1>Choco Loco Store</h1>
        <h2>Welcome to our Choco INVENTORY</h2>
    <p>
    <?php while ($i <= 2) {
        echo "<li>" . $chocolates[$i] . "</li>";
     $i++;
    }

?>
    <?php include 'footer.php';?>
    </body>
</html>

