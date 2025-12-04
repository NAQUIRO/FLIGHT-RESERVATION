<?php
require_once __DIR__ . "/../models/Flight.php";
require_once __DIR__ . "/../config/database.php";

class FlightController
{

    public function index()
    {
        $db = (new Database())->connect();
        $flightModel = new Flight($db);

        $flights = $flightModel->getAll();

        // Ruta correcta hacia la vista
        include __DIR__ . "/../views/flights_list.php";
    }

    public function detail()
    {
        $db = (new Database())->connect();
        $flightModel = new Flight($db);

        $flight = $flightModel->getById($_GET['id']);

        // Ruta correcta hacia la vista
        include __DIR__ . "/../views/flight_detail.php";
    }
}
