<?php include "config/database.php";

if(isset($_POST['add'])){
    $conn->query("INSERT INTO products (name,price,stock) VALUES 
    ('$_POST[name]','$_POST[price]','$_POST[stock]')");
    header("Location: products.php");
}

if(isset($_GET['delete'])){
    $conn->query("DELETE FROM products WHERE id=$_GET[delete]");
    header("Location: products.php");
}
?>