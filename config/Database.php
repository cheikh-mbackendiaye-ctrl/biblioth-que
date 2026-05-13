<?php

class Database {

    private $host = "localhost";
    private $dbname = "bibliotheque";
    private $username = "root";
    private $password = "root";

    public $connexion;

    public function connect() {

        $this->connexion = null;

        try {

            $this->connexion = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->dbname,
                $this->username,
                $this->password
            );

            $this->connexion->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            echo "Connexion réussie";

        } catch(PDOException $e) {

            echo "Erreur : " . $e->getMessage();
        }

        return $this->connexion;
    }
}
?>