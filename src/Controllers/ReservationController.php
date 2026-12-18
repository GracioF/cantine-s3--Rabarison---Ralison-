<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Menu;
use App\Models\Reservation;
use App\Models\Annulation;
use App\Models\Disponibilite;
use App\Models\Tarification;
use App\Models\ValidationReservation;
use Flight;

final class ReservationController
{
    private const DATE_JOUR_DEFAUT = '2026-03-02';

    public function __construct(
        private Menu $menus,
        private Reservation $reservations,
        private ValidationReservation $validation,
        private Tarification $tarification,
        private Disponibilite $disponibilite,
        private Annulation $annulation
    ) {
    }

    public function index(): void
    {
        $this->afficherAccueil();
    }

    public function reserver(): void
    {
        $donnees = Flight::request()->data->getData();
        $client = trim($this->texte($donnees['client'] ?? ''));
        $menu = $this->texte($donnees['menu'] ?? '');
        $couvertsTexte = trim($this->texte($donnees['couverts'] ?? ''));
        $debut = trim($this->texte($donnees['date_debut'] ?? ''));
        $fin = trim($this->texte($donnees['date_fin'] ?? ''));
        $dateJour = trim($this->texte($donnees['date_jour'] ?? self::DATE_JOUR_DEFAUT));

        $saisie = [
            'client' => $client,
            'menu' => $menu,
            'couverts' => $couvertsTexte,
            'date_debut' => $debut,
            'date_fin' => $fin,
        ];

        $erreur = $this->validation->verifierR1($this->menus, $client, $menu, $couvertsTexte)
            ?? $this->validation->verifierR2($debut, $fin)
            ?? $this->disponibilite->verifierR3($dateJour, $debut)
            ?? $this->disponibilite->verifierR4($debut, $fin, (int) $couvertsTexte);

        if ($erreur !== null) {
            $this->afficherAccueil($erreur, 'erreur', $saisie, $dateJour);

            return;
        }

        $montant = $this->tarification->calculer(
            $this->menus,
            $menu,
            (int) $couvertsTexte,
            $debut,
            $fin,
            $dateJour
        );
        $this->reservations->creer($client, $menu, (int) $couvertsTexte, $debut, $fin, $montant, $dateJour);

        $this->afficherAccueil(
            'Réservation confirmée. Montant : ' . number_format($montant, 0, '', ' ') . ' Ar.',
            'succes',
            [],
            $dateJour
        );
    }

    public function annuler(string $id): void
    {
        $donnees = Flight::request()->data->getData();
        $dateJour = trim($this->texte($donnees['date_jour'] ?? self::DATE_JOUR_DEFAUT));
        $reservation = ctype_digit($id) ? $this->reservations->trouver((int) $id) : null;
        $erreur = $this->annulation->verifier($reservation, $dateJour);

        if ($erreur !== null) {
            $this->afficherAccueil($erreur, 'erreur', [], $dateJour);

            return;
        }

        $remboursement = $this->annulation->calculerRemboursement($reservation, $dateJour);
        $this->reservations->annuler((int) $id, $dateJour, $remboursement);

        $this->afficherAccueil(
            'Réservation annulée. Remboursement : ' . number_format($remboursement, 0, '', ' ') . ' Ar.',
            'succes',
            [],
            $dateJour
        );
    }

    private function afficherAccueil(
        ?string $message = null,
        string $type = 'succes',
        array $saisie = [],
        ?string $dateJour = null
    ): void {
        Flight::render('accueil', [
            'reservations' => $this->reservations->toutes(),
            'menus' => $this->menus->tous(),
            'message' => $message,
            'type' => $type,
            'saisie' => $saisie,
            'dateJour' => $dateJour ?? self::DATE_JOUR_DEFAUT,
        ]);
    }

    private function texte(mixed $valeur): string
    {
        return is_scalar($valeur) ? (string) $valeur : '';
    }
}
