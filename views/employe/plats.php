<?php

/** @var array $plats */
/** @var bool $cree */
/** @var bool $modifie */
/** @var bool $supprime */
/** @var string $csrf */
require __DIR__ . '/../morceaux/header.php'; ?>
<div class="bandeau-titre rounded">
<h1>Gérer les plats</h1>
</div>
<a href="/employe" class="btn btn-outline-secondary mb-3">← Retour à l'espace employé</a>
<a href="/employe/plats/creer" class="btn btn-vite mb-3">Créer un plat</a>
<?php if ($cree): ?>
    <div class="alert alert-success" role="status">
        <p>Plat créé ✓</p>
    </div>
<?php endif ?>
<?php if ($modifie): ?>
    <div class="alert alert-success" role="status">
        <p>Plat modifié ✓</p>
    </div>
<?php endif ?>
<?php if ($supprime): ?>
    <div class="alert alert-success" role="status">
        <p>Plat supprimé ✓</p>
    </div>
<?php endif ?>
<?php if (empty($plats)): ?>
    <p>Aucun plat</p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Nom</th>
                    <th scope="col">Type</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($plats as $plat): ?>
                    <tr>
                        <td><?= htmlspecialchars($plat['nom']) ?></td>
                        <td><?= htmlspecialchars($plat['type']) ?></td>
                        <td><a href="/employe/plats/modifier?id=<?= $plat['id_plat'] ?>" class="btn btn-sm btn-outline-primary">Modifier</a>
                            <form method="post" action="/employe/plats/supprimer" class="d-inline" onsubmit="return confirm('Supprimer ce plat ?');">
                                <input type="hidden" name="csrf" value="<?= $csrf ?>">
                                <input type="hidden" name="id_plat" value="<?= $plat['id_plat'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                            </form>
                        </td>

                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>
<?php require __DIR__ . '/../morceaux/footer.php'; ?>