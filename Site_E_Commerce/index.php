<?php
// Connexion à la base
$mysqli = require __DIR__ . "/bdd.php";
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <link rel="stylesheet" href="./styles.css">
</head>

<body class="home">
    <img class="image-gradient" src="gradient.png" alt="gradient">
    <div class="layer-blur"></div>

    <div class="container">
        <header>
            <h1 class="logo">4MATIC SHOP</h1>
            <nav>
                <a href="pistolets.php">PISTOLETS</a>
                <a href="fusils.php">FUSILS D'ASSAUT</a>
                <a href="munitions.php">MUNITIONS</a>
                <a href="knifes.php">ARMES BLANCHES</a>
            </nav>

            <?php if (isset($_SESSION['user_id'])): ?>
                <button class="btn-logout">
                    <a href="logout.php" id="deco">Déconnexion</a>
                </button>
            <?php else: ?>
                <button class="btn-login">
                    <a href="login.php" id="login">Se connecter</a>
                </button>
            <?php endif; ?>
        </header>

        <main>
            <div class="content">
                <div class="tag-box">
                    <div class="tag">BIENVENUE &wedbar;</div>
                </div>
                <h1>VENTE D'ARMES <br> PAS CHER</h1>

                <p class="desc">
                    Boutique spécialisée en armement et accessoires — 
                    conformité, contrôle et accompagnement pour un achat sûr et légal (enfin presque).
                </p>

                <div class="buttons">
                    <a href="plus.php" class="doc">En savoir plus</a>
                    <a href="promo.php" class="promo">Promotions</a>
                </div>
            </div>

            <spline-viewer class="gun" url="https://prod.spline.design/OeJNBFMSpbExcEDk/scene.splinecode"></spline-viewer>
        </main>
    </div>

    <script type="module" src="https://unpkg.com/@splinetool/viewer@1.10.74/build/spline-viewer.js"></script>
</body>
</html>

<?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
    <a href="admin.php">Admin</a>
<?php endif; ?>
