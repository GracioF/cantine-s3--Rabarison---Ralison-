<?php
/**
 * Page unique de la cantine (fournie dans le projet de départ).
 *
 * Variables attendues :
 *   $reservations : liste des réservations (tableaux associatifs)
 *   $menus        : liste des menus (code, libelle, prix)
 *   $message      : texte à afficher après une action (ou null)
 *   $type         : 'succes' ou 'erreur' (ou null)
 *   $saisie       : valeurs à remettre dans le formulaire (ou [])
 *   $dateJour     : date du jour passée en paramètre (AAAA-MM-JJ)
 */
$e = static fn ($valeur): string => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
$ariary = static fn ($n): string => number_format((int) $n, 0, '', ' ') . ' Ar';
$message = $message ?? null;
$type = $type ?? 'succes';
$saisie = $saisie ?? [];
$dateJour = $dateJour ?? '2026-03-02';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cantine Tsara Sakafo</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <h1>Cantine Tsara Sakafo</h1>
    <p class="sous-titre">Réservation de repas pour groupes · Antananarivo · prix en Ariary (Ar)</p>

    <?php if ($message !== null): ?>
        <div class="message <?= $e($type) ?>"><?= $e($message) ?></div>
    <?php endif; ?>

    <h2>Réserver des repas</h2>
    <form class="reserver" method="post" action="/reserver">
        <label>Nom du client
            <input type="text" name="client" value="<?= $e($saisie['client'] ?? '') ?>">
        </label>
        <label>Menu
            <select name="menu">
                <?php foreach ($menus as $menu): ?>
                    <option value="<?= $e($menu['code']) ?>" <?= ($saisie['menu'] ?? '') === $menu['code'] ? 'selected' : '' ?>>
                        <?= $e($menu['libelle']) ?> (<?= $ariary($menu['prix']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Couverts par jour
            <input type="text" name="couverts" value="<?= $e($saisie['couverts'] ?? '') ?>">
        </label>
        <label>Premier jour (AAAA-MM-JJ)
            <input type="text" name="date_debut" value="<?= $e($saisie['date_debut'] ?? '') ?>" placeholder="2026-04-10">
        </label>
        <label>Dernier jour (AAAA-MM-JJ)
            <input type="text" name="date_fin" value="<?= $e($saisie['date_fin'] ?? '') ?>" placeholder="2026-04-10">
        </label>
        <label>Date du jour (paramètre de test)
            <input type="text" name="date_jour" value="<?= $e($dateJour) ?>">
        </label>
        <label>&nbsp;
            <button type="submit">Réserver</button>
        </label>
    </form>

    <h2>Réservations</h2>
    <table>
        <thead>
            <tr>
                <th>N°</th><th>Client</th><th>Menu</th><th>Couverts / jour</th>
                <th>Période</th><th>Montant</th><th>Statut</th><th>Remboursé</th><th>Annuler</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reservations as $r): ?>
                <tr class="<?= $r['statut'] === 'annulee' ? 'annulee' : '' ?>">
                    <td><?= $e($r['id']) ?></td>
                    <td><?= $e($r['client']) ?></td>
                    <td><?= $e($r['menu']) ?></td>
                    <td class="nombre"><?= $e($r['couverts']) ?></td>
                    <td><?= $e($r['date_debut']) ?> → <?= $e($r['date_fin']) ?></td>
                    <td class="nombre"><?= $ariary($r['montant']) ?></td>
                    <td><?= $e($r['statut']) ?></td>
                    <td class="nombre"><?= $r['statut'] === 'annulee' ? $ariary($r['remboursement']) : '' ?></td>
                    <td>
                        <?php if ($r['statut'] === 'confirmee'): ?>
                            <form class="annuler" method="post" action="/annuler/<?= $e($r['id']) ?>">
                                <input type="text" name="date_jour" value="<?= $e($dateJour) ?>" aria-label="Date du jour">
                                <button type="submit">Annuler</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
