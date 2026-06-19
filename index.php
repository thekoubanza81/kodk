<?php
session_start();

// Connexion
$connexion = new mysqli("127.0.0.1", "root", "", "bjsfnejz", 3306);

if ($connexion->connect_error) {
    die("Erreur de connexion : " . $connexion->connect_error);
}

if (!empty($_POST)) {
    $errors = [];

    // Récupération + trim
    $nom    = trim($_POST["nom"] ?? '');
    $prenom = trim($_POST["prenom"] ?? '');
    $email  = trim($_POST["email"] ?? '');

    // Validations basiques
    if ($nom === '' || $prenom === '' || $email === '') {
        $errors[] = "Tous les champs sont obligatoires.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email invalide.";
    }

    if (empty($errors)) {
        // Requête préparée pour éviter l'injection SQL
        $stmt = $connexion->prepare(
            "INSERT INTO utilisateurs (nom, prenom, email) VALUES (?, ?, ?)"
        );
        if ($stmt === false) {
            $_SESSION['message']['tomato'] = "Erreur serveur.";
            header("Location: index.php?erreur");
            exit();
        }

        $stmt->bind_param("sss", $nom, $prenom, $email);

        if ($stmt->execute()) {
            $_SESSION['message']['teal'] = "Informations enregistrées avec succès !";
            $stmt->close();
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['message']['tomato'] = "Erreur lors de l'enregistrement.";
            $stmt->close();
            header("Location: index.php?erreur");
            exit();
        }
    } else {
        // On peut concaténer les erreurs ou en mettre une seule
        $_SESSION['message']['tomato'] = implode(" ", $errors);
        header("Location: index.php?erreur");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Form</title>
        <style>
            * {
                font-family: 'Poppins', sans-serif;
                outline: none;
                margin: 0;
                padding: 0;
                text-transform: lowercase;
            }

            html, body {
                height: 100%;
            }

            body {
                background-color: whitesmoke;
                display: flex;
                align-items: center;
                justify-content: center;
                width: 100%;
            }

            box {
                background-color: white;
                gap: 1rem;
                width: 26rem;
                display: flex;
                flex-direction: column;
                align-items: center;
                padding: 1rem 2rem 2rem 2rem;
                border-radius: .8rem;
                box-shadow: .1rem .3rem 1rem #00000060
            }

            form {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 1rem;
                width: 26rem;
                margin: auto;
                padding: 2rem 0 0 0;
                border-radius: .8rem;
            }

            p {
                font-weight: 700;
                font-size: 2rem;
            }

            .message {
                width: 90%;
                padding: .3rem;
                font-size: .8rem;
                font-weight: unset;
                display: flex;
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                color: white;

                &.tomato {
                    background-color: tomato;
                }

                &.teal {
                    background-color: teal;
                }

                span[onclick="this.parentElement.remove()"] {
                    cursor: pointer;
                    font-size: 1rem;
                }
            }

            input[type=text], input[type=email] {
                width: 90%;
                border: none;
                border-radius: .2rem;
                background-color: #ededed;
                height: 1.5rem;
                padding: .5rem;
            }

            input[type=submit], button {
                width: 95.5%;
                background-color: teal;
                color: white;
                font-weight: 700;
                font-size: 1rem;
                border: none;
                border-radius: .2rem;
                height: 2.5rem;
                padding: .5rem;
                transition: .5s all;
                cursor: pointer;

                &:hover {
                    background-color: white;
                    color: teal;
                    border: 1px solid teal;
                }

                &:active {
                    transform: scale(1, 1);
                }
            }

            div {
                height: .004rem;
                background-color: black;
                width: 95.5%; 
            }

            a {
                width: 95.5%;

                button {
                    background-color: darkgreen;
                    color: white;
                    width: unset;
                    width: 100%;

                    &:hover {
                        background-color: white;
                        color: darkgreen;
                        border: 1px solid darkgreen;
                    }

                    &:active {
                        transform: scale(1, 1);
                    }
                }
            }

        </style>
    </head>
    <body>
        <box>
            <form action="" method="post">
                <p>formulaire</p>
                <?php if (isset($_SESSION['message']) && is_array($_SESSION['message'])): ?>
                    <?php foreach ($_SESSION["message"] as $class => $message): ?>
                        <p class="message <?=$class?>"><span><?=$message?></span><span onclick="this.parentElement.remove()">&#10006;</span></p>
                    <?php endforeach; ?>
                    <?php unset($_SESSION['message']); ?>
                <?php endif; ?>
                <input type="text" name="nom" id="" placeholder="nom">
                <input type="text" name="prenom" id="" placeholder="prénom">
                <input type="email" name="email" id="" placeholder="email">
                <input type="submit" name="envoyer" value="Envoyer">
            </form>
            <div></div>
            <a href="liste.php"><button>Consulter la liste</button></a>
        </box>
    </body>
</html>