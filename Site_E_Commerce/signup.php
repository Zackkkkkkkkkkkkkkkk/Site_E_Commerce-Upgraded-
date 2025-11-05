<?php
    
    if( ! filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        die("Email valide requis.");
    }

    if(strlen($_POST["password"]) < 8) {
        die("Le mot de passe doit faire minimum 8 charactères.");
    }

    if($_POST["password"] !== $_POST["confirm_password"]) {
        die("Les mots de passe doivent être identique.");
    }

    if (! preg_match(" /[0-9]/" , $_POST["password"])) {
        die("Le mot de passe doit contenir au moins un chiffre.");
    }

     if (! preg_match(" /[a-z]/i" , $_POST["password"])) {
        die("Le mot de passe doit contenir au moins une lettre.");
    }

    $password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT);
    
    $mysqli = require __DIR__ . "/bdd.php";
    
    $sql = "INSERT INTO utilisateur (username, email, password_hash) 
            VALUES (?, ?, ?)";

    $stmt = $mysqli -> stmt_init();

    if ( ! $stmt->prepare($sql)) {
        die("Erreur SQL :" . $mysqli->error);
    }

    $stmt->bind_param("sss",
                    $_POST["username"],
                    $_POST["email"],
                    $password_hash);

    if($stmt->execute()) {
        header("Location: signup-success.html");
        exit;
    } else {
        die ($mysqli->connect_errno . " " . $mysqli->error);
    }
    