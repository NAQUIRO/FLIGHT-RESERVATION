<?php
require_once __DIR__ . "/../models/Booking.php";
require_once __DIR__ . "/../models/Flight.php";
require_once __DIR__ . "/../models/Ticket.php";
require_once __DIR__ . "/../config/database.php";

class BookingController
{
    private function startSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Mostrar formulario de reserva
    public function form()
    {
        $this->startSession();

        // Verificar que el usuario esté autenticado
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?controller=auth&action=login");
            exit;
        }

        if (!isset($_GET['flight_id'])) {
            die("No se especificó vuelo.");
        }

        $db = (new Database())->connect();
        $flightModel = new Flight($db);
        $flight = $flightModel->getById($_GET['flight_id']);

        if (!$flight) {
            die("Vuelo no encontrado.");
        }

        include __DIR__ . "/../views/booking_form.php";
    }

    // Procesar la reserva
    public function book()
    {
        $this->startSession();

        // Verificar autenticación
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?controller=auth&action=login");
            exit;
        }

        if (!isset($_POST['flight_id']) || !isset($_POST['seats'])) {
            die("Datos incompletos.");
        }

        $db = (new Database())->connect();
        $flightModel = new Flight($db);
        $bookingModel = new Booking($db);
        $ticketModel = new Ticket($db);

        $flight_id = $_POST['flight_id'];
        $seats = (int)$_POST['seats'];
        $user_id = $_SESSION['user']['id'];

        // Verificar disponibilidad
        $flight = $flightModel->getById($flight_id);

        if (!$flight || $flight['seats_available'] < $seats) {
            die("No hay suficientes asientos disponibles.");
        }

        // Crear la reserva
        $bookingModel->create($user_id, $flight_id, $seats);

        // Obtener el ID de la última reserva creada
        $booking_id = $db->lastInsertId();

        // Generar el ticket
        $ticket_code = $ticketModel->issue($booking_id);

        // Actualizar asientos disponibles
        $new_seats = $flight['seats_available'] - $seats;
        $stmt = $db->prepare("UPDATE flights SET seats_available = ? WHERE id = ?");
        $stmt->execute([$new_seats, $flight_id]);

        // Mostrar confirmación
        $ticket = $ticket_code;
        include __DIR__ . "/../views/booking_success.php";
    }

    // Ver mis reservas
    public function myBookings()
    {
        $this->startSession();

        if (!isset($_SESSION['user'])) {
            header("Location: index.php?controller=auth&action=login");
            exit;
        }

        $db = (new Database())->connect();
        $user_id = $_SESSION['user']['id'];

        // Obtener reservas del usuario con información del vuelo
        $sql = "SELECT b.*, f.airline, f.origin, f.destination, f.departure, f.price, t.code as ticket_code
                FROM bookings b
                INNER JOIN flights f ON b.flight_id = f.id
                LEFT JOIN tickets t ON t.booking_id = b.id
                WHERE b.user_id = ?
                ORDER BY b.created_at DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute([$user_id]);
        $bookings = $stmt->fetchAll();

        include __DIR__ . "/../views/my_bookings.php";
    }
}
