<?php
class User
{
    private $conn;
    private $table = "users";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function register($email, $password)
    {
        $sql = "INSERT INTO $this->table (email, password) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$email, password_hash($password, PASSWORD_BCRYPT)]);
    }

    public function login($email, $password)
    {
        $sql = "SELECT * FROM $this->table WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}
