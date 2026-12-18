<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Regles;

Flight::set('flight.views.path', __DIR__ . '/../views');

function afficherAccueil(?string $message = null, string $type = 'succes', array $saisie = [], ?string $dateJour = null): void
{
    $pdo = Database::connexion();
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour ?? '2026-03-02',
    ]);
};

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::route('GET /', function () {
    afficherAccueil();
});

Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();

    $client = trim((string) ($donnees['client'] ?? ''));
    $menu = (string) ($donnees['menu'] ?? '');
    $couvertsTexte = trim((string) ($donnees['couverts'] ?? ''));
    $debut = trim((string) ($donnees['date_debut'] ?? ''));
    $fin = trim((string) ($donnees['date_fin'] ?? ''));
    $dateJour = trim((string) ($donnees['date_jour'] ?? '2026-03-02'));

    $saisie = [
        'client' => $client,
        'menu' => $menu,
        'couverts' => $couvertsTexte,
        'date_debut' => $debut,
        'date_fin' => $fin,
    ];

    $erreur = Regles::verifierR1($pdo, $client, $menu, $couvertsTexte);
    if ($erreur === null) {
        $erreur = Regles::verifierR2($debut, $fin);
    }
    if ($erreur === null) {
        $erreur = Regles::verifierR3($dateJour, $debut);
    }
    if ($erreur === null) {
        $erreur = Regles::verifierR4($pdo, $debut, $fin, (int) $couvertsTexte);
    }

    if ($erreur !== null) {
        afficherAccueil($erreur, 'erreur', $saisie, $dateJour);
        return;
    }

    $montant = Regles::calculerMontant($pdo, $menu, (int) $couvertsTexte, $debut, $fin, $dateJour);

    $stmt = $pdo->prepare(
        "INSERT INTO reservations
         (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES (:client, :menu, :couverts, :debut, :fin, :montant, 'confirmee', :date_jour)"
    );
    $stmt->execute([
        ':client' => $client,
        ':menu' => $menu,
        ':couverts' => (int) $couvertsTexte,
        ':debut' => $debut,
        ':fin' => $fin,
        ':montant' => $montant,
        ':date_jour' => $dateJour,
    ]);

    afficherAccueil('Réservation confirmée. Montant : ' . number_format($montant, 0, '', ' ') . ' Ar.', 'succes', [], $dateJour);
});

Flight::route('POST /annuler/@id', function (string $id) {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();
    $dateJour = trim((string) ($donnees['date_jour'] ?? '2026-03-02'));

    $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $reservation = $stmt->fetch();

    if (!$reservation || $reservation['statut'] !== 'confirmee' || !Regles::dateValide($dateJour)) {
        afficherAccueil('R8 : réservation inconnue, déjà annulée ou date du jour invalide.', 'erreur', [], $dateJour);
        return;
    }

    $ecart = Regles::ecart($dateJour, $reservation['date_debut']);
    if ($ecart < 0) {
        afficherAccueil('R8 : la réservation a déjà commencé, annulation refusée.', 'erreur', [], $dateJour);
        return;
    }

    if ($ecart >= 7) {
        $remboursement = (int) $reservation['montant'];
    } elseif ($ecart >= 3) {
        $remboursement = intdiv((int) $reservation['montant'] * 50, 100);
    } else {
        $remboursement = 0;
    }

    $update = $pdo->prepare(
        "UPDATE reservations
         SET statut = 'annulee', date_annulation = :date_jour, remboursement = :remboursement
         WHERE id = :id"
    );
    $update->execute([
        ':date_jour' => $dateJour,
        ':remboursement' => $remboursement,
        ':id' => $id,
    ]);

    afficherAccueil(
        'Réservation annulée. Remboursement : ' . number_format($remboursement, 0, '', ' ') . ' Ar.',
        'succes',
        [],
        $dateJour
    );
});

Flight::start();

