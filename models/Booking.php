<?php
class Booking
{
    private $conn;
    private $table = "bookings";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function create($user_id, $flight_id, $seats)
    {
        $sql = "INSERT INTO $this->table (user_id, flight_id, seats)
                VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$user_id, $flight_id, $seats]);
    }
}
