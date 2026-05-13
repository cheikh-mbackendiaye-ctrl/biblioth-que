<?php

require_once "../config/Database.php";
require_once "../classes/Auteur.php";

$db = (new Database())->connect();

$auteur = new Auteur($db);

if(isset($_POST['ajouter'])){

    $auteur->ajouter(
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['nationalite']
    );

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Ajouter Auteur</title>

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

<h2>Ajouter Auteur</h2>

<form method="POST">

<input type="text"
name="nom"
placeholder="Nom">

<br><br>

<input type="text"
name="prenom"
placeholder="Prénom">

<br><br>

<input type="text"
name="nationalite"
placeholder="Nationalité">

<br><br>

<button name="ajouter">
Ajouter
</button>

</form>

</body>
</html>