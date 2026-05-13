<?php

require_once "../config/Database.php";

$db = (new Database())->connect();

$id = $_GET['id'];

$sql = "SELECT * FROM livres WHERE id=:id";

$stmt = $db->prepare($sql);

$stmt->bindParam(":id",$id);

$stmt->execute();

$livre = $stmt->fetch(PDO::FETCH_ASSOC);

if(isset($_POST['modifier'])){

    $sql = "UPDATE livres

            SET titre=:titre,
                isbn=:isbn,
                annee=:annee,
                quantite=:quantite,
                auteur_id=:auteur_id,
                categorie_id=:categorie_id

            WHERE id=:id";

    $stmt = $db->prepare($sql);

    $stmt->bindParam(":titre",$_POST['titre']);
    $stmt->bindParam(":isbn",$_POST['isbn']);
    $stmt->bindParam(":annee",$_POST['annee']);
    $stmt->bindParam(":quantite",$_POST['quantite']);
    $stmt->bindParam(":auteur_id",$_POST['auteur_id']);
    $stmt->bindParam(":categorie_id",$_POST['categorie_id']);
    $stmt->bindParam(":id",$id);

    $stmt->execute();

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<title>Modifier Livre</title>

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

<h2>✏️ Modifier un livre</h2>

<form method="POST">

<input type="text"
name="titre"
value="<?= $livre['titre']; ?>">

<br><br>

<input type="text"
name="isbn"
value="<?= $livre['isbn']; ?>">

<br><br>

<input type="number"
name="annee"
value="<?= $livre['annee']; ?>">

<br><br>

<input type="number"
name="quantite"
value="<?= $livre['quantite']; ?>">

<br><br>

<input type="number"
name="auteur_id"
value="<?= $livre['auteur_id']; ?>">

<br><br>

<input type="number"
name="categorie_id"
value="<?= $livre['categorie_id']; ?>">

<br><br>

<button name="modifier">
Modifier
</button>

</form>

</body>
</html>