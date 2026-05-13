<?php

require_once "../config/Database.php";
require_once "../classes/Categorie.php";

$db = (new Database())->connect();

$categorie = new Categorie($db);

$resultat = $categorie->lire();

?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<title>Liste des catégories</title>

<style>

body{
    font-family: Arial;
    margin:40px;
    background:#f5f5f5;
}

h2{
    color:#333;
}

.btn-ajouter{
    display:inline-block;
    margin-bottom:20px;
    padding:10px 15px;
    background:black;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th{
    background:black;
    color:white;
}

th,td{
    border:1px solid #ccc;
    padding:12px;
    text-align:center;
}

a{
    text-decoration:none;
}

.modifier{
    color:blue;
}

.supprimer{
    color:red;
}

</style>

</head>

<body>

<h2>🏷️ Liste des catégories</h2>

<a class="btn-ajouter" href="ajouter.php">
Ajouter une catégorie
</a>

<table>

<tr>

<th>ID</th>
<th>Libellé</th>
<th>Actions</th>

</tr>

<?php while($row = $resultat->fetch(PDO::FETCH_ASSOC)) { ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= $row['libelle']; ?></td>

<td>

<a class="modifier"
href="modifier.php?id=<?= $row['id']; ?>">
Modifier
</a>

|

<a class="supprimer"
href="supprimer.php?id=<?= $row['id']; ?>">
Supprimer
</a>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>
