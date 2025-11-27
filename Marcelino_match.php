<!---Marcelino, Princess Camille
CYB 201
NOV 27, 2025--->
<?php
$day_today='Friday';
$store_hour= match($day_today) {
    'Monday', 'Tuesday', 'Wednesday', 'Thursday'=> '9:00AM - 5:00PM',
    'Friday' => '9:00AM - 7:00PM',
    'Saturday'=> '10:00AM - 4:00PM', 
    'Sunday'=> 'Closed', 
    default => 'Invalid day', 
};


?>


<!DOCTYPE html>
<html>
    <head>
        <title>Switch Cases/Arrays</title>
        <link rel="stylesheet" href="css/styles.css">
    </head>
        <?php include 'header.php';?>
        <h1>Choco Loco Store</h1>
        <h2>VISIT OUR SHOP NOW</h2>
        <h2>TODAY IS <?=$day_today?></h2>
        <p>==================</p>
        <p>Our Store Opening and Closing Hours</p>
        <p><?= $store_hour?></p>
    <?php include 'footer.php';?>
    </body>
</html>