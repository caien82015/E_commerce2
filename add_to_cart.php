<?php
session_start();

$id = $_POST['product_id'] ?? null;

if(!$id){
    header("Location: product.php");
    exit;
}

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

if(isset($_SESSION['cart'][$id])){
    $_SESSION['cart'][$id]++;
}else{
    $_SESSION['cart'][$id] = 1;
}

header("Location: product.php");
exit;