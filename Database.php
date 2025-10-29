<?php
class Database {
    private $conn;

    public function __construct() {
        $host = 'localhost';
        $port = '5432';
        $dbname = 'soap_practica';
        $user = 'postgres';
        $pass = '260917'; 

        try {
            $this->conn = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Error de conexión: ". $e->getMessage());
        }
    }

    public function getConnection() {
        return $this->conn;
    }
}
?>
