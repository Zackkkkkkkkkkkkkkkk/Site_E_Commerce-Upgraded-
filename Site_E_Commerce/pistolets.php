<?php
session_start();

// Définition des produits pour le panier (ID, nom, prix)
$produits = [
    1 => ["nom" => "Glock 17", "prix" => 499],
    2 => ["nom" => "Desert Eagle", "prix" => 1799],
    3 => ["nom" => "Beretta", "prix" => 699],
    4 => ["nom" => "Makarov", "prix" => 299],
];

// Ajouter au panier si clic sur le bouton
if (isset($_GET['add'])) {
    $id = (int)$_GET['add'];
    if (isset($produits[$id])) {
        if (!isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = ["quantity" => 1] + $produits[$id];
        } else {
            $_SESSION['cart'][$id]['quantity']++;
        }
    }
    header("Location: pistolets.php"); // rester sur la même page
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pistolets</title>
    <link rel="stylesheet" href="./pistols.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"/>
</head>
<body class="pistolets">
    <header class="pistols_header">
        <div class="back">
            <i class="fa-solid fa-arrow-left"></i>
            <a href="index.php" class="retour">RETOUR</a>
        </div>
        <h1>ARMES DE POING</h1>
        <div class="next">
            <a href="fusils.php" class="suivant">FUSILS D'ASSAUT</a>
            <i class="fa-solid fa-arrow-right"></i>
        </div>
    </header>

    <div class="container">

      <div class="card">
        <div class="card-image">
          <img src="https://th.bing.com/th/id/R.086ae5b0323f14618458f32c69700c2d?rik=375q%2bkia42Sruw&pid=ImgRaw&r=0" alt="...">
          <i class="fa-regular fa-star"></i>
        </div>
        <div class="card-content">
          <h3>Glock 17</h3>
          <h2>499 EUR</h2>
          <p>pistolet autrichien 9 mm, simple, robuste, 17 coups.</p>
          <div class="button-box">
            <a class="buy" href="?add=1" role="button">Ajouter au panier</a>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-image">
          <img src="https://wallpapers.com/images/hd/desert-eagle-barrel-png-tgp29-ig7zdrybvtzjsmyk.png" alt="...">
          <i class="fa-regular fa-star"></i>
        </div>
        <div class="card-content">
          <h3>Desert Eagle</h3>
          <h2>1799 EUR</h2>
          <p>pistolet iconique, gros calibre, fort recul.</p>
          <div class="button-box">
            <a class="buy" href="?add=2" role="button">Ajouter au panier</a>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-image">
          <img src="berettaa.png" alt="...">
          <i class="fa-regular fa-star"></i>
        </div>
        <div class="card-content">
          <h3>Beretta</h3>
          <h2>699 EUR</h2>
          <p>pistolet italien 9 mm, précis et robuste, 15 coups.</p>
          <div class="button-box">
            <a class="buy" href="?add=3" role="button">Ajouter au panier</a>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-image">
          <img src="makarov.png" alt="..." class="makarov">
          <i class="fa-regular fa-star"></i>
        </div>
        <div class="card-content">
          <h3>Makarov</h3>
          <h2>299 EUR</h2>
          <p>pistolet classique russe, petit calibre 9×18.</p>
          <div class="button-box">
            <a class="buy" href="?add=4" role="button">Ajouter au panier</a>
          </div>
        </div>
      </div>

    </div>

    <a href="panier.php">Voir le panier (<?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>)</a>
</body>
</html>
