<?php

/** @var string[] $erreurs */
/** @var bool $envoye */
/** @var string $csrf */
require __DIR__ . '/morceaux/header.php'; ?>
<div class="bandeau-titre rounded">
    <h1>Nous contacter</h1>
</div>
<?php if ($envoye): ?>
    <div class="alert alert-success" role="status">
<p class="mb-0">Votre message a bien été envoyé. Nous vous répondrons dans les plus brefs délais.</p>
</div>
<?php endif; ?>
<?php if (!empty($erreurs)): ?>
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= htmlspecialchars($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
<form method="post" action="/contact">
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <div class="mb-3">
        <label for="mail" class="form-label">Votre mail</label>
        <input type="email" id="mail" name="mail" class="form-control" maxlength="255"  autocomplete="email" required>
    </div>
    <div class="mb-3">
        <label for="titre" class="form-label">Titre du message</label>
        <input type="text" id="titre" name="titre" class="form-control" maxlength="100" required>
    </div>
    <div class="mb-3">
        <label for="message" class="form-label">Votre message</label>
        <textarea id="message" name="message" class="form-control" rows="6" placeholder="Votre message ici" maxlength="2000" required></textarea>
    </div>
    <button type="submit" class="btn btn-vite">Envoyer</button>
</form>

<?php require __DIR__ . '/morceaux/footer.php'; ?>