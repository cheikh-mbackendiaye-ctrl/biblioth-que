<?php

require_once "../config/Database.php";
require_once "../classes/Categorie.php";

$db = (new Database())->connect();

$categorie = new Categorie($db);

if(isset($_POST['ajouter'])){

    $categorie->ajouter($_POST['libelle']);

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<title>Ajouter Catégorie</title>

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

<h2>🏷️ Ajouter une catégorie</h2>

<form method="POST">

<input type="text"
name="libelle"
placeholder="Libellé">

<br><br>

<button name="ajouter">
Ajouter
</button>

</form>

</body>
</html>