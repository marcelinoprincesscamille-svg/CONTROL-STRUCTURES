<!---Marcelino, Princess Camille
CYB 201
NOV 27, 2025--->
<?php
$items=25;
$cost=1.99;
$subtot=$cost*$items;
$tax=($subtot/100)*20;
$fin_tot=$subtot+$tax;
if ($items >= 50){
    $disc_percent=0.15;
} elseif ($items >=30){
    $disc_percent=0.10;
}elseif ($items >=20){
    $disc_percent=0.05;
} else{
    $disc_percent=0;
};
$disc_calc=$subtot*$disc_percent;
$fin_tot=$fin_tot-$disc_calc;

?>

<!DOCTYPE html>
<html>
    <head>
        <title>IF ELSEIF</title>
        <link rel="stylesheet" href="css/styles.css">
    </head>
    <body>
        <?php include 'header.php';?>
        <h1>Choco Loco Store</h1>
        <h2>Invoice</h2>
        <p>=========</p>
        <p>Items bought:</p>
        <p>Chocolate=<?= $items?> packs</p>
        <p>Cost= $ <?= $cost?> per pack </p>
        <p>==========</p>
        <p>Sub Total: $ <?= $subtot?></p>
        <p>Tax: $ <?= $tax?></p>
        <p>Discount: $ <?= $disc_calc?></p>
        <p>Total: $<?= $fin_tot?></p>
    </body>
</html>