<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Listing: Guitars</title>
</head>
<body>
   <!--  Alaina Barnes
        Web 182
        9/2/2025
        Guitar List M3 -->
    
    <h1>Product Listing: Guitars</h1>
   

<?php

$dsn = 'mysql:host=localhost;dbname=my_guitar_shop1';
$username = 'mgs_user';
$password = 'pa55word';

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

$query = 'SELECT productCode, productName, listPrice FROM `gtr_shop1_products` WHERE categoryID = 1;';

$products= $pdo->query($query);

?>

<?php  foreach ($products as $product) :?>
<tr>
    <td><?php echo $product['productCode']; ?> </td>
    <td><?php echo $product['productName']; ?></td>
    <td><?php echo $product['listPrice']; ?></td>
</tr>
<?php endforeach;?>

</body>
</html>