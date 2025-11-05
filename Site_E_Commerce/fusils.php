<?php
session_start();

$produits = [
    5 => ["nom" => "HK-416", "prix" => 3599],
    6 => ["nom" => "AK-47", "prix" => 1299],
    7 => ["nom" => "M4A1", "prix" => 2199],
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
    <title>Fusils d'assaut</title>
    <link rel="stylesheet" href="./pistols.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"/>
</head>
<body class="pistolets">
    <header class="pistols_header">
        <div class="back">
            <i class="fa-solid fa-arrow-left"></i>
            <a href="pistolets.php" class="retour">PISTOLETS</a>
        </div>

        <h1>FUSILS D'ASSAUTS</h1>

        <div class="next">
            <a href="munitions.php" class="suivant">MUNITIONS</a>
            <i class="fa-solid fa-arrow-right"></i>
        </div>
    </header>

    <div class="container">
      <div class="card">
        <div class="card-image">
          <img src="hk416.png" alt="HK-416" class="hk">
          <i class="fa-regular fa-star"></i>
        </div>

        <div class="card-content">
          <h3>HK-416</h3>
          <h2>3599 EUR</h2>
          <p>carabine 5,56×45 mm, piston à course courte, fiable.</p>
          <div class="button-box">
            <a class="buy" href="?add=5" role="button">Ajouter au panier</a>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-image">
          <img src="https://th.bing.com/th/id/R.5e45b2c79e6b3dd3a8c170a9fe296b36?rik=42FkPEZdDpvOew&pid=ImgRaw&r=0" alt="AK-47">
          <i class="fa-regular fa-star"></i>
        </div>

        <div class="card-content">
          <h3>AK-47</h3>
          <h2>1299 EUR</h2>
          <p>classique soviétique, simple, fiable en conditions rudes.</p>
          <div class="button-box">
            <a class="buy" href="?add=6" role="button">Ajouter au panier</a>
          </div>
        </div>
      </div>

       <div class="card">
        <div class="card-image">
          <img src="m4a1.png" alt="M4A1">
          <i class="fa-regular fa-star"></i>
        </div>

        <div class="card-content">
          <h3>M4A1</h3>
          <h2>2199 EUR</h2>
          <p>carabine 5,56×45 mm, compacte, usage militaire.</p>
          <div class="button-box">
            <a class="buy" href="?add=7" role="button">Ajouter au panier</a>
          </div>
        </div>
      </div>
    </div>

    <a href="panier.php">Voir le panier (<?= isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0 ?>)</a>
</body>
</html>
