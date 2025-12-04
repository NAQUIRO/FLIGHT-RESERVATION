<?php
class Database
{
    private $host = "localhost";
    private $port = "3308";  // <-- PUERTO CORRECTO DE TU MYSQL
    private $db   = "flight_reservation";
    private $user = "root";
    private $pass = "";
    public  $conn;

    public function connect()
    {
        $this->conn = null;

        try {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->db};charset=utf8";
            $this->conn = new PDO($dsn, $this->user, $this->pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Error DB: " . $e->getMessage());
        }

        return $this->conn;
    }
}
