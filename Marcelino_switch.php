<!---Marcelino, Princess Camille
CYB 201
NOV 27, 2025--->
<?php
$chocolates=['Dark', 'Milk', 'White'];
$select_choc= $chocolates[0];
switch($select_choc){
    case 'Dark':
        $descri='Bold and Rich. Intense in flavor and character';
        break;
    case 'Milk':
        $descri='Smooth and creamy. Perfect balance of sweetness';
        break;
    case 'White':
        $descri='Sweet and milky without the bitterness';
    default:
        $descri='This flavor is in the making';
}

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Switch Cases/Arrays</title>
        <link rel="stylesheet" href="css/styles.css">
    </head>
        <?php include 'header.php';?>
        <h1>Choco Loco Store</h1>
        <h2>My favorite TYPE of CHOCOLATE</h2>
    <body>
        <h2>DARK CHOCOLATE</h2>
        <p><?= $descri?></p>
    <?php include 'footer.php';?>
    </body>
</html>