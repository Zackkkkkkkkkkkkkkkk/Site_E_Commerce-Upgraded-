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
            <a href="fusils.php" class="retour">FUSILS D'ASSAUTS</a>
        </div>

        <h1>MUNITIONS</h1>

        <div class="next">
            <a href="knifes.php" class="suivant">ARMES BLANCHES</a>
            <i class="fa-solid fa-arrow-right"></i>
        </div>
    </header>

    <div class="container">
      <div class="card">
        <div class="card-image">
          <img src="https://images.guns.com/prod/761226011354_1.png?imwidth=900">
          <i class="fa-regular fa-star"></i>
        </div>

        <div class="card-content">
          <h3>.50 AE</h3>
          <h2>110 EUR</h2>
          <p>gros calibre pour pistolets (Desert Eagle), fort recul.</p>
          <div class="button-box">
            <a class="buy" href="?add=5" role="button">Ajouter au panier</a>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-image">
          <img src="R.png">
          <i class="fa-regular fa-star"></i>
        </div>

        <div class="card-content">
          <h3>5.56 x 45mm</h3>
          <h2>60 EUR</h2>
          <p>cartouche d'armée standard, légère et précise.</p>
          <div class="button-box">
            <a class="buy" href="?add=6" role="button">Ajouter au panier</a>
          </div>
        </div>
      </div>

       <div class="card">
        <div class="card-image">
          <img src="9mm.png">
          <i class="fa-regular fa-star"></i>
        </div>

        <div class="card-content">
          <h3>9 x 19mm</h3>
          <h2>40 EUR</h2>
          <p>cartouche standard pistolets, équilibre puissance/contrôle.</p>
          <div class="button-box">
            <a class="buy" href="?add=7" role="button">Ajouter au panier</a>
          </div>
        </div>
      </div>
    </div>

    <a href="panier.php">Voir le panier (<?= isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0 ?>)</a>
</body>
</html>
