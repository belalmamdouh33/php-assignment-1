<?php
//Belal Mamdouh
session_start();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $price = $_POST['price'];
    $qty = $_POST['qty'];

    $errors = [];

    if(!is_numeric($price) || !is_numeric($qty)){
        $errors[] = "you have to enter numbers only, no letters";
    }
    elseif($price < 0 || $qty < 0){
        $errors[] = "negative numbers are not allowed";
    }

    if($errors){
        $_SESSION['errors'] = $errors;
        header('location:task12_form.php');
        exit();
    }

    $total = $price * $qty;

    if($total < 1000){
        $discount = $total * 0.10;
    }
    else{
        $discount = $total * 0.15;
    }

    $_SESSION['total'] = $total;
    $_SESSION['totalAfterDiscount'] = $total - $discount;

    header('location:task12_result.php');
    exit();
}
?>
