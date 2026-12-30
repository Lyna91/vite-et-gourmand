<?php

/** @var ?string $synchronise */
/** @var string $erreur */
/** @var ?int $idMenu */
/** @var ?string $dateDebut */
/** @var ?string $dateFin */
/** @var Menu[] $menus */
/** @var array $chiffresAffaires */
/** @var array $commandesParMenu */
/** @var string $csrf */
require __DIR__ . '/../morceaux/header.php'; ?>
<div class="bandeau-titre rounded">
<h1>Les statistiques</h1>
</div>
<a href="/admin/employes" class="btn btn-outline-secondary mb-3">← Retour à l'espace admin</a>
<?php if ($synchronise !== null): ?>
    <div class="alert alert-success" role="status">
        <p class="mb-0"><?= (int) $synchronise ?> commande(s) synchronisée(s) ✓</p>
    </div>
<?php endif ?>
<div>
    <form method="post" action="/admin/statistiques/synchroniser" class="mb-4">
        <input type="hidden" name="csrf" value="<?= $csrf ?>">
        <button type="submit" class="btn btn-outline-primary">Mettre à jour les statistiques</button>
    </form>
</div>
<?php if ($erreur): ?>
    <div class="alert alert-danger" role="alert">
        <p class="mb-0"><?= htmlspecialchars($erreur) ?></p>
    </div>
<?php endif ?>
<h2 class="h4 mt-4">Nombre de commandes par menu</h2>
<p class="text-muted small">Toutes les commandes non annulées, tous menus confondus.</p>
<div>
    <?php if (empty($commandesParMenu)): ?>
        <p>Aucune donnée. Cliquez sur « Mettre à jour les statistiques ».</p>
    <?php else: ?>
        <canvas id="graphique-commandes"
            data-menus="<?= htmlspecialchars(json_encode(array_column($commandesParMenu, 'menu'))) ?>"
            data-nombres="<?= htmlspecialchars(json_encode(array_column($commandesParMenu, 'nombre'))) ?>">
        </canvas>
    <?php endif ?>
</div>
<h2 class="h4 mt-5">Chiffre d’affaires par menu</h2>
<div>
    <form method="get" action="/admin/statistiques" class="row g-2 align-items-end mb-3">
        <div class="col-md-4">
            <label for="menu" class="form-label">Menu</label>
            <select id="menu" name="menu" class="form-select">
                <option value="">Tous les menus</option>
                <?php foreach ($menus as $menu): ?>
                    <option value="<?= $menu->getId() ?>" <?= $menu->getId() === $idMenu ? 'selected' : '' ?>>
                        <?= htmlspecialchars($menu->getTitre()) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-md-3">
            <label for="debut" class="form-label">Du</label>
            <input type="date" id="debut" name="debut" class="form-control" value="<?= htmlspecialchars($dateDebut ?? '') ?>">
        </div>
        <div class="col-md-3">
            <label for="fin" class="form-label">Au</label>
            <input type="date" id="fin" name="fin" class="form-control" value="<?= htmlspecialchars($dateFin ?? '') ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-vite w-100">Filtrer</button>
            <a href="/admin/statistiques" class="btn btn-outline-secondary mb-3">Réinitialiser</a>
        </div>
    </form>
</div>

<?php if (empty($chiffresAffaires)): ?>
    <p>Aucune commande pour ces critères</p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Menu</th>
                    <th scope="col">Commandes</th>
                    <th scope="col">Chiffre d'affaires</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($chiffresAffaires as $ligne): ?>
                    <tr>
                        <td><?= htmlspecialchars($ligne['menu']) ?></td>
                        <td><?= $ligne['nombre'] ?></td>
                        <td><?= number_format($ligne['chiffre_affaires'], 2, ',', ' ') ?> €</td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="/js/admin-statistiques.js"></script>
<?php require __DIR__ . '/../morceaux/footer.php'; ?>