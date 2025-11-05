<?php
session_start();

if (isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: panier.php");
    exit;
}

if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header("Location: panier.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['prix'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Panier</title>
    <link rel="stylesheet" href="./panier_checkout.css">
</head>
<body class="pistolets">

<header class="pistols_header">
    <div class="back">
        <a href="pistolets.php" class="retour"><i class="fa-solid fa-arrow-left"></i> Retour</a>
    </div>
    <h1>VOTRE PANIER</h1>
    <div class="next">
        <a href="checkout.php" class="suivant">Valider la commande</a>
    </div>
</header>

<div class="container">
    <?php if (!$cart): ?>
        <p style="color:white;">Votre panier est vide.</p>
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
                    <div class="button-box">
                        <a class="buy" href="?remove=<?= $id ?>" role="button">Supprimer</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php if ($cart): ?>
    <div style="text-align:center; margin-top: 20px;">
        <p style="color:white; font-size: 22px;"><strong>Total général : <?= number_format($total, 2) ?> EUR</strong></p>
        <div class="button-box" style="width:300px; margin:auto;">
            <a class="buy" href="?clear=1" role="button">Vider le panier</a>
        </div>
        <div class="button-box" style="width:300px; margin: 20px auto 0 auto;">
            <a class="buy" href="checkout.php" role="button">Passer la commande</a>
        </div>
    </div>
<?php endif; ?>

</body>
</html>
