<?php

class Categorie {

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function ajouter($libelle) {

        $sql = "INSERT INTO categories(libelle)
                VALUES(:libelle)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(":libelle",$libelle);

        return $stmt->execute();
    }

    public function lire() {

        $sql = "SELECT * FROM categories";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute();

        return $stmt;
    }

    public function supprimer($id) {

        $sql = "DELETE FROM categories WHERE id=:id";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(":id",$id);

        return $stmt->execute();
    }
}
?>
