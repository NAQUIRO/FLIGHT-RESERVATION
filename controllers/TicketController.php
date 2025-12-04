<?php
require_once __DIR__ . "/../models/Ticket.php";
require_once __DIR__ . "/../models/Booking.php";
require_once __DIR__ . "/../models/Flight.php";
require_once __DIR__ . "/../config/database.php";


class TicketController
{

    // Ver ticket por ID (index.php?controller=ticket&action=show&id=1)
    public function show()
    {
        session_start();
        if (!isset($_SESSION['user'])) {
            die("Debe iniciar sesión para ver su ticket.");
        }

        if (!isset($_GET['id'])) {
            die("No se especificó ticket.");
        }

        $db = (new Database())->connect();
        $ticketModel  = new Ticket($db);

        $ticket = $ticketModel->getById($_GET['id']);

        if (!$ticket) {
            die("Ticket no encontrado.");
        }

        include "views/ticket_view.php";
    }

    // Ver ticket por código (index.php?controller=ticket&action=showByCode&code=TK-XXXX)
    public function showByCode()
    {
        session_start();
        if (!isset($_SESSION['user'])) {
            die("Debe iniciar sesión para ver su ticket.");
        }

        if (!isset($_GET['code'])) {
            die("No se especificó código de ticket.");
        }

        $db = (new Database())->connect();
        $ticketModel  = new Ticket($db);

        $ticket = $ticketModel->getByCode($_GET['code']);

        if (!$ticket) {
            die("Ticket no encontrado.");
        }

        include "views/ticket_view.php";
    }
}
