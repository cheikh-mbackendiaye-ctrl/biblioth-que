<?php

require_once "../config/Database.php";

$db = (new Database())->connect();

$id = $_GET['id'];

$sql = "SELECT * FROM categories WHERE id=:id";

$stmt = $db->prepare($sql);

$stmt->bindParam(":id",$id);

$stmt->execute();

$categorie = $stmt->fetch(PDO::FETCH_ASSOC);

if(isset($_POST['modifier'])){

    $sql = "UPDATE categories
            SET libelle=:libelle
            WHERE id=:id";

    $stmt = $db->prepare($sql);

    $stmt->bindParam(":libelle",$_POST['libelle']);
    $stmt->bindParam(":id",$id);

    $stmt->execute();

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<title>Modifier Catégorie</title>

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

<h2>✏️ Modifier une catégorie</h2>

<form method="POST">

<input type="text"
name="libelle"
value="<?= $categorie['libelle']; ?>">

<br><br>

<button name="modifier">
Modifier
</button>

</form>

</body>

</html>