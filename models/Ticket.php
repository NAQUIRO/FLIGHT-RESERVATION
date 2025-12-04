<?php
class Ticket
{
    private $conn;
    private $table = "tickets";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function issue($booking_id)
    {
        $code = "TK-" . strtoupper(bin2hex(random_bytes(4)));

        $sql = "INSERT INTO $this->table (booking_id, code) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$booking_id, $code]);

        return $code;
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM $this->table WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getByCode($code)
    {
        $sql = "SELECT * FROM $this->table WHERE code = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$code]);
        return $stmt->fetch();
    }
}
