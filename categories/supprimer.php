<?php

require_once "../config/Database.php";
require_once "../classes/Categorie.php";

$db = (new Database())->connect();

$categorie = new Categorie($db);

$categorie->supprimer($_GET['id']);

header("Location:index.php");

?>
