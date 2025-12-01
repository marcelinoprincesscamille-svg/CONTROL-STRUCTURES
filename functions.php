<?php
declare(strict_types=1);
$choco_inventory=[
    'Toffee'=>['stock'=> 12, 'price'=>3],
    'Mints'=>['stock'=> 26, 'price'=>2],
    'Fudge'=>['stock'=> 8, 'price'=>4],
    'Dark Chocolate'=>['stock'=> 26, 'price'=>6],
    'Milk Chocolate' =>['stock'=> 6,'price'=>5],
    'Mixed Berries Chocolate'=>['stock'=> 5, 'price'=>13],
    'Assorted Chocolate Box'=>['stock'=> 24, 'price'=>25],
    'Pistachio Milk Chocolate'=>['stock'=> 3, 'price'=>14],
    'Honey Comb Chocolate'=>['stock'=> 27, 'price'=>12],
];
$tax=20;
function get_reorder_message(int $stock): string
{
    return($stock<10)? 'Yes' : 'No';
}
function get_total_value(float $price, int $quantity): float
{
    return $price*$quantity;
}
function get_tax_due(float $price, int $quantity, int $tax): float
{
    return ($price*$quantity)*($tax/100);
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Functions Example</title>
        <link rel="stylesheet" href="css/styles.css">
    </head>
    <body>
        <h1>The Choco Loco Store</h1>
        <h2>STOCK CONTROL</h2>
    <table>
        <tr>
            <th>PRODUCT</th>
            <th>STOCK</th>
            <th>RE-ORDER</th>
            <th>TOTAL VALUE</th>
            <th>TAX DUE</th>
        </tr>

        <?php foreach ($choco_inventory as $product_name => $data) { ?>
            <tr>
                <td><?= $product_name ?></td>
                <td><?= $data['stock'] ?></td>
                <td> <?= get_reorder_message($data['stock']) ?></td>
                <td>₱ <?= get_total_value($data['price'], $data['stock']) ?></td>
                <td>₱ <?= get_tax_due($data['price'], $data['stock'], $tax) ?></td>
            </tr>
        <?php } ?>
    </table>
     <?php include 'footer.php';?>
    </body>
</html>