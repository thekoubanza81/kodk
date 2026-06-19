<?php
    // $nom = " John Doe ";
    // $age = 30;

    // echo "Bonjour, $nom ! Vous avez $age ans.";
?>

<?php
    // $prenom = "Alice ";
    // $nom = "Dupont ";

    // echo "Bonjour, " . $prenom . " " . $nom . " !";
?>

<?php
    // function carre($nombre) {
    //     return $nombre * $nombre ;
    // }

    // $nombreTest = 5;
    // echo "Le carré de $nombreTest est : " . carre($nombreTest);
?>

<?php
    // function somme($a, $b) {
    //     return $a + $b;
    // }

    // echo "La somme de 3 et 4 est : " . somme(3, 4);
?>

<?php
    // $note = 15;

    // if ($note < 10) {
    //     echo "Echec ";
    // } elseif ($note >= 10 && $note <= 20) {
    //     echo "Réussite ";
    // } else {
    //     echo "Note invalide ";
    // }
?>

<?php 
//  $age = 25;

//  echo ($age >= 18) ? "Vous êtes majeur !" : "Vous êtes mineur !";
?>

<?php
    // echo "Nombres de 1 à 10 : ";
    // for ($i = 1; $i <= 10; $i ++) {
    //     echo $i;
    // }
?>

<?php
    // echo " Nombres pairs de 1 à 20 : ";
    // $num = 2;
    // while ( $num <= 20) {
    //     echo $num . " ";
    //     $num += 2;
    // }
?>

<?php
    // echo " Nombres impairs de 1 à 15 : ";
    // $num = 1;
    // do {
    //     echo $num . " ";
    //     $num += 2;
    // } while ( $num <= 15)
?>

<?php
    // for ($i = 1; $i <= 100; $i ++) {
    //     if ($i % 7 == 0) {
    //         echo "Le premier nombre divisible par 7 entre 1 et 100  est : $i";
    //         break ;
    //     }
    // }
?>

<?php
    // echo "Les nombres de 1 à 10 sauf 3 : ";
    // for ($i = 1; $i <= 10; $i ++) {
    //     if ($i == 3) {
    //         continue;
    //     }
    //     echo $i . " ";
    // }
?>

<?php
    // $personne = array(
    //     "nom" => "Dupont",
    //     "prenom" => "Jean",
    //     "age" => 30
    // );

    // echo "Nom : " . $personne["nom"] . "\n";
    // echo "Prénom : " . $personne["prenom"] . "\n";
    // echo "Âge : " . $personne["age"] . "\n";
?>

<?php
    // $fruits = array("Pomme", "Banane", "Orange", "Fraise");

    // echo "Liste des fruits : \n";
    // foreach ($fruits as $fruit) {
    //     echo "- " . $fruit . "\n";
    // }
?>

<?php
    // function moyenne(...$nombres) {
    //     $total = array_sum($nombres);
    //     $count  = count($nombres);
    //     return $total / $count;
    // }

    // echo "La moyenne de 5, 10 et 15 est : " . moyenne(5, 10, 15);
?>

<?php
    // $fichier = fopen("C:\Users\PC\Documents\algo.txt", "r") or die ("Impossible d'ouvrir le fichier !");
    // while (!feof($fichier)) {
    //     echo fgets($fichier) . "\n";
    // }
    // fclose($fichier);
?>

<?php
    // $texte = "Hi";
    // $fichier = fopen("C:\Users\PC\Downloads\k.txt", "w") or die ("Impossible d'ouvrir le fichier !");
    // fwrite($fichier, $texte);
    // fclose($fichier);
    // echo "Le texte a été écrit dans le fichier !";
?>

<?php
        // $connexion = new PDO("mysql:host=localhost;port=3306;charset=utf8","root","");
        // $connexion -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // echo "Connexion à la base de données réussie !";
?>



<?php
    // try {
    //     $connexion = new PDO("mysql:host=localhost;port=3306;charset=utf8","root","");

    //     $connexion -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //     echo "Connexion à la base de données réussie !<br>";

    //     $sql = "create database if not exists bjsfnejz";
    //     $connexion -> exec($sql);

    //     echo "Base de données créée !";

    // } catch (PDOException $e) {
    //     die("Erreur : " . $e -> getMessage());
    // }
?>

<?php
    // try {
    //     $connexion = new PDO("mysql:host=localhost;port=3306;charset=utf8","root","");
    //     $connexion -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //     echo "Connexion à la base de données réussie !";
    // } catch (PDOException $e) {
    //     die("Erreur : " . $e -> getMessage());
    // }

    // $requete_creation_table = "create table if not exists bjsfnejz.utilisateurs (
    //     id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    //     nom VARCHAR(30) NOT NULL,
    //     prenom VARCHAR(30) NOT NULL,
    //     email VARCHAR(50),
    //     date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    // )";

    // if ($connexion -> exec($requete_creation_table) === TRUE) {
    //     echo "Table utilisateurs créée avec succès.";
    // } else {
    //     echo "Erreur lors delacré ation de latable : " . $connexion -> error ;
    // }

    // $connexion -> close();
?>

<?php
    // $connexion = new mysqli("127.0.0.1", "root", "", "test", 3306);

    // if ($connexion -> connect_error) {
    //     die("échec de la connexion : " . $connexion -> connect_error);
    // }

    // $sql = "insert into bjsfnejz.utilisateurs (nom, prenom, email) values ('doe', 'john', 'john.doe@example.com')";

    // if ($connexion -> query($sql) === true) {
    //     echo "nouvelle entrée ajoutée avec succès.";
    // } else {
    //     echo "erreur : " . $sql . "\n" . $connexion -> error;
    // }

    // $connexion -> close();
?>

<?php
    // $connexion = new mysqli("127.0.0.1", "root", "", "bjsfnejz", 3306);

    // $sql = "select * from utilisateurs";
    // $resultat = $connexion -> query($sql);

    // if ($resultat -> num_rows > 0) {
    //     while ($row = $resultat -> fetch_assoc()) {
    //         echo "id : " . $row["id"] .
    //             " - nom : " . $row["nom"] .
    //             " - email : " . $row["email"] . "<br>";
    //     }
    // } else {
    //     echo "aucun résultat trouvé.";
    // }
?>

<?php
    // $connexion = new mysqli("127.0.0.1", "root", "", "bjsfnejz", 3306);

    // $sql = "update utilisateurs set email = 'john.doe.updated@example.com' where id = 1";

    // if ($connexion -> query($sql) === true) {
    //     echo "entrée mise à jour avec succès.";
    // } else {
    //     echo "erreur lors de la mise à jour : " . $connexion -> error;
    // }
?>

<?php
    // $connexion = new mysqli("127.0.0.1", "root", "", "bjsfnejz", 3306);

    // $sql = "delete from utilisateurs where id = 1";

    // if ($connexion -> query($sql) === true) {
    //     echo "entrée supprimée avec succès.";
    // } else {
    //     echo "erreur lors de la suppression : " . $connexion -> error;
    // }
?>




