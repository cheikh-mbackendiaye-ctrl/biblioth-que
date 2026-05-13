<?php

require_once "../config/Database.php";

$db = (new Database())->connect();

$id = $_GET['id'];

$sql = "SELECT * FROM auteurs WHERE id=:id";

$stmt = $db->prepare($sql);

$stmt->bindParam(":id",$id);

$stmt->execute();

$auteur = $stmt->fetch(PDO::FETCH_ASSOC);

if(isset($_POST['modifier'])){

    $sql = "UPDATE auteurs

            SET nom=:nom,
                prenom=:prenom,
                nationalite=:nationalite

            WHERE id=:id";

    $stmt = $db->prepare($sql);

    $stmt->bindParam(":nom",$_POST['nom']);
    $stmt->bindParam(":prenom",$_POST['prenom']);
    $stmt->bindParam(":nationalite",$_POST['nationalite']);
    $stmt->bindParam(":id",$id);

    $stmt->execute();

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Modifier Auteur</title>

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

<h2>Modifier Auteur</h2>

<form method="POST">

<input type="text"
name="nom"
value="<?= $auteur['nom']; ?>">

<br><br>

<input type="text"
name="prenom"
value="<?= $auteur['prenom']; ?>">

<br><br>

<input type="text"
name="nationalite"
value="<?= $auteur['nationalite']; ?>">

<br><br>

<button name="modifier">
Modifier
</button>

</form>

</body>
</html>