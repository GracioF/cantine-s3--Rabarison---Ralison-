<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Controllers\ReservationController;
use App\Models\Menu;
use App\Models\Reservation;
use App\Services\Disponibilite;
use App\Services\ReglesReservation;

Flight::set('flight.views.path', __DIR__ . '/../views');

$pdo = Database::connexion();
$reservations = new Reservation($pdo);
$controller = new ReservationController(
    new Menu($pdo),
    $reservations,
    new ReglesReservation(),
    new Disponibilite($reservations)
);

Flight::route('GET /', [$controller, 'index']);
Flight::route('POST /reserver', [$controller, 'reserver']);
Flight::route('POST /annuler/@id', [$controller, 'annuler']);

Flight::start();
