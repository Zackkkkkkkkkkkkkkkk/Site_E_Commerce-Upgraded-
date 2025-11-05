<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration</title>
</head>
<body>
<h1>Bienvenue dans la section administration</h1>

<nav>
    <a href="admin_produits.php">Gérer les produits</a> |
    <a href="admin_categories.php">Gérer les catégories</a> |
    <a href="admin_utilisateurs.php">Gérer les utilisateurs</a>
</nav>

<p>Seuls les admins ont accès à cette page.</p>
</body>
</html>
