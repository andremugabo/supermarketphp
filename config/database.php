<?php

class db {
    private $host = "localhost";
    private $user = "root";
    private $pswd = ""; 
    private $dbname = "supermarket";

    public function connect() {
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->dbname; // Fixed: 'msql' -> 'mysql'
            $pdo = new PDO($dsn, $this->user, $this->pswd);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            // echo "Connection successful.<br>";
            return $pdo;
        } catch (PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
            return null;
        }
    }
}

// $db = new db();
// print_r($db->connect());

?>
