<?php
$candy_descri = [
    "Dark Chocolate" => "Dark and Rich yet Bold in Taste",
    "Milk Chocolate" => "Balance of chocolatey and milky goodness",
    "White Chocolate" => "Creamy and Milky sensation. Perfect for Sweet tooths",
    "Strawberry Chocolate" => "A flavorful combination of strawberries and the milky taste of chocolate",
];
?>
<!DOCTYPE html>
<html>
    <head>
        <title>IF ELSEIF</title>
        <link rel="stylesheet" href="css/styles.css">
    </head>
    <body>
        <?php include 'header.php';?>
        <h1>DISCOVER OUR CHOCOLATES</h1>
        <?php foreach ($candy_descri as $name=>$descri){?>
            <p><li><?= $name.' : '.$descri; ?></li> </p>
            <?php } ?>
        <?php include 'footer.php';?>
    </body>
</html>