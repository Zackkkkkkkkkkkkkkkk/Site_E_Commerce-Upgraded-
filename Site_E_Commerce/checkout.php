<?php
session_start();

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['prix'] * $item['quantity'];
}

// Valider la commande
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    unset($_SESSION['cart']); // vide le panier
    $message = "Merci ! Votre commande a été validée.";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Validation commande</title>
    <link rel="stylesheet" href="./panier_checkout.css">
</head>
<body class="pistolets">

<header class="pistols_header">
    <div class="back">
        <a href="panier.php" class="retour"><i class="fa-solid fa-arrow-left"></i> Retour au panier</a>
    </div>
    <h1>VALIDATION DE LA COMMANDE</h1>
</header>

<div class="container">
    <?php if (isset($message)): ?>
        <p style="color:white; font-size: 22px; text-align:center;"><?= $message ?></p>
        <div class="button-box" style="width:300px; margin:auto;">
            <a class="buy" href="pistolets.php" role="button">Retour aux produits</a>
        </div>

    <?php elseif (!$cart): ?>
        <p style="color:white;">Votre panier est vide.</p>
        <div class="button-box" style="width:300px; margin:auto;">
            <a class="buy" href="pistolets.php" role="button">Retour aux produits</a>
        </div>

    <?php else: ?>
        <?php foreach ($cart as $id => $item): ?>
            <div class="card">
                <div class="card-image">
                    <img src="#" alt="Image produit">
                </div>
                <div class="card-content">
                    <h3><?= htmlspecialchars($item['nom']) ?></h3>
                    <h2><?= number_format($item['prix'], 2) ?> EUR</h2>
                    <p>Quantité : <?= $item['quantity'] ?></p>
                    <p>Total : <?= number_format($item['prix'] * $item['quantity'], 2) ?> EUR</p>
                </div>
            </div>
        <?php endforeach; ?>
        <p style="color:white; font-size: 22px; text-align:center;"><strong>Total général : <?= number_format($total, 2) ?> EUR</strong></p>
        <form method="post" style="text-align:center; margin-top:20px;">
            <div class="button-box" style="width:300px; margin:auto;">
                <button type="submit" class="buy">Confirmer la commande</button>
            </div>
        </form>
    <?php endif; ?>
</div>

</body>
</html>
