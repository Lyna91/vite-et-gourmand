<?php

/** @var bool $erreur */
/** @var bool $modifie */
/** @var Horaire[] $horaires */
/** @var string $csrf */
require __DIR__ . '/../morceaux/header.php'; ?>
<div class="bandeau-titre rounded">
<h1>Gérer les horaires</h1>
</div>
<a href="/employe" class="btn btn-outline-secondary mb-3">← Retour à l'espace employé</a>
<?php if ($modifie): ?>
    <div class="alert alert-success" role="status">
        <p>Horaires modifiés ✓</p>
    </div>
<?php endif ?>
<?php if ($erreur): ?>
    <div class="alert alert-danger" role="alert">
        <p>Une erreur est survenue.</p>
    </div>
<?php endif ?>
    <div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Jour</th>
                <th scope="col" colspan="3"> Ouverture / Fermeture</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($horaires as $horaire): ?>
                <tr>
                    <td><?= htmlspecialchars($horaire->getJour()) ?></td>
                    <td colspan="3">
                        <form method="post" action="/employe/horaires/modifier" class="d-flex gap-2 align-items-center">
                            <input type="hidden" name="csrf" value="<?= $csrf ?>">
                            <input type="hidden" name="id_horaire" value="<?= $horaire->getId() ?>">
                            <input type="time" name="ouverture" class="form-control form-control-sm"
                                value="<?= substr($horaire->getHeureOuverture() ?? '', 0, 5) ?>">
                            <input type="time" name="fermeture" class="form-control form-control-sm"
                                value="<?= substr($horaire->getHeureFermeture() ?? '', 0, 5) ?>">
                            <button type="submit" class="btn btn-sm btn-vite">Enregistrer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../morceaux/footer.php'; ?>