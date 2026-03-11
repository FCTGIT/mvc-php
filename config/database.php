<?php

class Database {

    private $host = "db";
    private $port = "5432";
    private $dbname = "mvc_php";
    private $user = "user";
    private $password = "123";

    public function connect() {

        try {

            $conn = new PDO(
                "pgsql:host=".$this->host.";port=".$this->port.";dbname=".$this->dbname,
                $this->user,
                $this->password
            );

            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $conn;

        } catch(PDOException $e) {

            echo "Error de conexión: " . $e->getMessage();
        }
    }
}