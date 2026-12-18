<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Controllers\ReservationController;
use App\Models\Annulation;
use App\Models\Disponibilite;
use App\Models\Menu;
use App\Models\Reservation;
use App\Models\Tarification;
use App\Models\ValidationReservation;

Flight::set('flight.views.path', __DIR__ . '/../views');

$pdo = Database::connexion();
$reservations = new Reservation($pdo);
$controller = new ReservationController(
    new Menu($pdo),
    $reservations,
    new ValidationReservation(),
    new Tarification(),
    new Disponibilite($reservations),
    new Annulation()
);

Flight::route('GET /', [$controller, 'index']);
Flight::route('POST /reserver', [$controller, 'reserver']);
Flight::route('POST /annuler/@id', [$controller, 'annuler']);

Flight::start();
