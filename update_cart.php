<?php
session_start();

$id = intval($_POST['id']);
$action = $_POST['action'];

if (isset($_SESSION['cart'][$id])) {

    if ($action == "plus") {
        $_SESSION['cart'][$id]['quantity']++;
    }

    if ($action == "minus" && $_SESSION['cart'][$id]['quantity'] > 1) {
        $_SESSION['cart'][$id]['quantity']--;
    }

    if ($action == "delete") {
        unset($_SESSION['cart'][$id]);
    }
}

header("Location: cart.php");
exit;
