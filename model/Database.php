<?php

class Database {
    private $host = "localhost";
    private $db_name = "mvc_db";
    private $username = "root";
    private $password = "root";

    public function connect() {
        try {
            $pdo = new PDO(
            "mysql:host={$this->host};dbname={$this->db_name};charset=utf8", 
            $this->username,
            $this->password);
            $pdo-> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (PDOException $e) {
            die("Database Connection Failed: " . $e->getMessage());
        }
    }
}