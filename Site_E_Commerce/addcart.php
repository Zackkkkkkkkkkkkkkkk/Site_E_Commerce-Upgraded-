<?php
session_start();
$mysqli = require __DIR__ . "/bdd.php";

$product_id = $_GET['id'] ?? null;

if ($product_id) {
    $stmt = $mysqli->prepare("SELECT * FROM produits WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if ($product) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity']++;
        } else {
            $_SESSION['cart'][$product_id] = [
                'nom' => $product['nom'],
                'type' => $product['type'],
                'prix' => $product['prix'],
                'quantity' => 1
            ];
        }

        header("Location: cart.php");
        exit;
    }
}

header("Location: index.php");
exit;
?>
