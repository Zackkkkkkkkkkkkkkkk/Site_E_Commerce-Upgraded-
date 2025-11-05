<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="./styles.css">
</head>
<body class="register">
        <h1 class="register_title">S'inscrire</h1>
        <form action="signup.php" id="signup-box" method="post" novalidate require>
             
                <input type="text" name="username" placeholder="Nom d'utilisateur"></input>
                <input type="email "name="email" placeholder="Email"></input>
                <input type="password" name="password" placeholder="Mot de passe"></input>
                <input type="password" name="confirm_password" placeholder="Confirmer le mot de passe"></input>
                <input type="submit" value="S'inscrire" class="r_button">
        </form>
        <a href="login.php" class="already-acc" cursor="pointer">J'ai déjà un compte</a>
    
</body>
</html>