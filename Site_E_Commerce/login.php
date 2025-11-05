<?php
session_start();
$invalide = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mysqli = require __DIR__ . "/bdd.php";

    $sql = sprintf(
        "SELECT * FROM utilisateur WHERE email = '%s'",
        $mysqli->real_escape_string($_POST["email"])
    );

    $result = $mysqli->query($sql);
    $user = $result->fetch_assoc();

    if ($user && password_verify($_POST["password"], $user["password_hash"])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username']; 

        header("Location: index.php");
        exit;
    }

    $invalide = true;
}
?>


<!DOCTYPE html>
<!-- saved from url=(0033)http://localhost/Site_E_Commerce/ -->
<html lang="en"><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="./styles.css"></link>
</head>
<body class="login">
    <?php if ($invalide):  ?>
        <em>Email ou mot de passe incorrect.</em>
    <?php endif; ?>
     <h1 id="login_title">4matic Shop</h1>
    <img class="image-gradient" src="gradient.png" alt="gradient">
    <div class="layer-blur2"></div>
    <form class="login_box" method="post">
        <input id="email_input" name="email" type="email" placeholder="Email" value="<?= $_POST["email"] ?? "" ?>" required>
        <input id="pswrd_input" name="password" type="password" placeholder="Mot de passe" required>
        <input type="submit" value="Se connecter" id="login_button">
    </form>
    <a href="register.php" class="already-acc">Je n'ai pas encore de compte</a>
</body>
</html>


