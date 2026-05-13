<?php

require_once "../config/Database.php";
require_once "../classes/Auteur.php";

$db = (new Database())->connect();

$auteur = new Auteur($db);

$resultat = $auteur->lire();

?>

<!DOCTYPE html>
<html>

<head>

<title>Auteurs</title>

<style>

body{
    font-family: Arial;
    margin:40px;
}

table{
    border-collapse: collapse;
    width:100%;
}

th,td{
    border:1px solid black;
    padding:10px;
}

a{
    text-decoration:none;
}

</style>

</head>

<body>

<h2>Liste des auteurs</h2>

<a href="ajouter.php">Ajouter Auteur</a>

<br><br>

<table>

<tr>

<th>ID</th>
<th>Nom</th>
<th>Prénom</th>
<th>Nationalité</th>
<th>Action</th>

</tr>

<?php while($row = $resultat->fetch(PDO::FETCH_ASSOC)) { ?>

<tr>

<td><?= $row['id']; ?></td>
<td><?= $row['nom']; ?></td>
<td><?= $row['prenom']; ?></td>
<td><?= $row['nationalite']; ?></td>

<td>

<a href="modifier.php?id=<?= $row['id']; ?>">
Modifier
</a>

|

<a href="supprimer.php?id=<?= $row['id']; ?>">
Supprimer
</a>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>
