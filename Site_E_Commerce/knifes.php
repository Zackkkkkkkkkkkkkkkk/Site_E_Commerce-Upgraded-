<?php
session_start();

$produits = [
    5 => ["nom" => "9 x 19mm", "prix" => 40],
    6 => ["nom" => "5.56 x 45mm", "prix" => 60],
    7 => ["nom" => ".50 AE", "prix" => 110],
];

if (isset($_GET['add'])) {
    $id = (int)$_GET['add'];
    if (isset($produits[$id])) {
        if (!isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = ["quantity" => 1] + $produits[$id];
        } else {
            $_SESSION['cart'][$id]['quantity']++;
        }
    }
    header("Location: fusils.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Munitions</title>
    <link rel="stylesheet" href="./pistols.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"/>
</head>
<body class="pistolets">
    <header class="pistols_header">
        <div class="back">
            <i class="fa-solid fa-arrow-left"></i>
            <a href="munitions.php" class="retour">MUNITIONS</a>
        </div>
        </div>
    </header>
    <h1>Dsl mon reuf on vend que des guns ici</h1>
</body>
</html>
