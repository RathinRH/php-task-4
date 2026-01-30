<!DOCTYPE html>
<html>
<head>
    <title>Task Four - PHP</title>
    <style>
        body {
            font-family: Arial;
            margin: 40px;
        }
        input, button {
            padding: 8px;
            margin: 5px 0;
            width: 250px;
        }
        table {
            margin-top: 20px;
            border-collapse: collapse;
            width: 400px;
        }
        table, th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
    </style>
</head>
<body>

<h2>Task Four</h2>
<p>Store product name and price in array and calculate total price using PHP</p>

<form method="post">
    <label>Product Name</label><br>
    <input type="text" name="product_name" required><br>

    <label>Product Price</label><br>
    <input type="number" name="product_price" required><br>

    <button type="submit">Submit</button>
</form>

<?php
session_start();

if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product = [
        "name" => $_POST['product_name'],
        "price" => $_POST['product_price']
    ];

    $_SESSION['products'][] = $product;
}

if (!empty($_SESSION['products'])) {
    echo "<h3>Product List</h3>";
    echo "<table>";
    echo "<tr><th>Product Name</th><th>Price</th></tr>";

    $total = 0;

    foreach ($_SESSION['products'] as $item) {
        echo "<tr>";
        echo "<td>{$item['name']}</td>";
        echo "<td>{$item['price']}</td>";
        echo "</tr>";
        $total += $item['price'];
    }

    echo "<tr><th>Total Price</th><th>$total</th></tr>";
    echo "</table>";
}
?>

</body>
</html>
