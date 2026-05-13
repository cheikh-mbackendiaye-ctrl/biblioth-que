<?php

require_once "../config/Database.php";
require_once "../classes/Livre.php";

$db = (new Database())->connect();

$livre = new Livre($db);

if(isset($_POST['ajouter'])){

    $livre->ajouter(
        $_POST['titre'],
        $_POST['isbn'],
        $_POST['annee'],
        $_POST['quantite'],
        $_POST['auteur_id'],
        $_POST['categorie_id']
    );

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<title>Ajouter Livre</title>

<style>

body{
    font-family:Arial;
    margin:40px;
}

input{
    width:300px;
    padding:10px;
}

button{
    padding:10px;
}

</style>

</head>

<body>

<h2>📖 Ajouter un livre</h2>

<form method="POST">

<input type="text"
name="titre"
placeholder="Titre">

<br><br>

<input type="text"
name="isbn"
placeholder="ISBN">

<br><br>

<input type="number"
name="annee"
placeholder="Année">

<br><br>

<input type="number"
name="quantite"
placeholder="Quantité">

<br><br>

<input type="number"
name="auteur_id"
placeholder="ID Auteur">

<br><br>

<input type="number"
name="categorie_id"
placeholder="ID Catégorie">

<br><br>

<button name="ajouter">
Ajouter
</button>

</form>

</body>
</html>
