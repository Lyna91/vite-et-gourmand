<?php

/** @var Menu $menu */
/** @var array $utilisateur */
/** @var array $erreurs */
/** @var string $csrf */
require __DIR__ . '/morceaux/header.php'; ?>
<a href="/menus" class="lien-retour d-inline-block mb-3">Retour aux menus</a>
<div class="bandeau-titre rounded">
    <h1 class="mb-0">Commande du menu <?= htmlspecialchars($menu->getTitre()) ?></h1>
</div>
<section class="mb-4">
    <h2>Rappel du menu</h2>
    <p><strong>Prix par personne : </strong><?= number_format($menu->getPrixParPersonne(), 2, ',', ' ') ?> € / personne</p>
    <p><strong>Nombre de personnes minimum : </strong><?= $menu->getNbrePersonneMini() ?> personnes</p>
    <?php if ($menu->getConditions() !== ''): ?>
        <p><strong>Conditions : </strong><?= htmlspecialchars($menu->getConditions()) ?></p>
    <?php endif; ?>
</section>
<form id="form-commande" method="post" action="/commande" data-prix="<?= $menu->getPrixParPersonne() ?>" data-mini="<?= $menu->getNbrePersonneMini() ?>">
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <input type="hidden" name="menu" value="<?= htmlspecialchars($menu->getId()) ?>">
    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= htmlspecialchars($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <fieldset class="mb-4">
        <legend class="h4">Vos informations</legend>
        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" id="nom" name="nom" class="form-control" value="<?= htmlspecialchars($utilisateur['nom']) ?>" readonly>
        </div>
        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" id="prenom" name="prenom" class="form-control" value="<?= htmlspecialchars($utilisateur['prenom']) ?>" readonly>
        </div>
        <div class="mb-3">
            <label for="mail" class="form-label">Email</label>
            <input type="email" id="mail" name="mail" class="form-control" value="<?= htmlspecialchars($utilisateur['email']) ?>" readonly>
        </div>
        <div class="mb-3">
            <label for="telephone" class="form-label">Téléphone</label>
            <input type="tel" id="telephone" name="telephone" class="form-control" value="<?= htmlspecialchars($utilisateur['telephone']) ?>" readonly>
        </div>
    </fieldset>

    <fieldset class="mb-4">
        <legend class="h4">Adresse et date de livraison</legend>
        <div class="mb-3">
            <label for="adresse" class="form-label">Adresse</label>
            <input type="text" id="adresse" name="adresse" class="form-control" autocomplete="street-address" value="<?= htmlspecialchars($_POST['adresse'] ?? $utilisateur['adresse']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="cp" class="form-label">Code Postal</label>
            <input type="text" id="cp" name="cp" class="form-control" autocomplete="postal-code" inputmode="numeric" value="<?= htmlspecialchars($_POST['cp'] ?? $utilisateur['cp']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="ville" class="form-label">Ville</label>
            <input type="text" id="ville" name="ville" class="form-control" autocomplete="address-level2" value="<?= htmlspecialchars($_POST['ville'] ?? $utilisateur['ville']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="distance" class="form-label">Distance depuis Bordeaux (km)</label>
            <input type="number" step="0.1" min="0" id="distance" name="distance" class="form-control" aria-describedby="aide-distance" value="<?= htmlspecialchars($_POST['distance'] ?? '') ?>">
            <div id="aide-distance" class="form-text">À laisser vide si vous êtes à Bordeaux.</div>
        </div>
        <div class="mb-3">
            <label for="date_livraison" class="form-label">Date de livraison</label>
            <input type="date" id="date_livraison" name="date_livraison" class="form-control" value="<?= htmlspecialchars($_POST['date_livraison'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="heure_livraison" class="form-label">Heure de livraison</label>
            <input type="time" id="heure_livraison" name="heure_livraison" class="form-control" value="<?= htmlspecialchars($_POST['heure_livraison'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="nbre_personne" class="form-label">Nombre de personnes</label>
            <input type="number" min="<?= $menu->getNbrePersonneMini() ?>" id="nbre_personne" name="nbre_personne" class="form-control" value="<?= htmlspecialchars($_POST['nbre_personne'] ?? $menu->getNbrePersonneMini()) ?>" required>
        </div>
    </fieldset>

    <section class=" bloc-infos rounded p-4 mb-4" aria-live="polite">
        <h2 class="h4">Détail du prix</h2>
        <p>Prix des menus : <span id="prix-menus"></span> €</p>
        <p>Remise (10%) : <span id="prix-remise"></span> €</p>
        <p>Livraison : <span id="prix-livraison"></span> €</p>
        <p class="mb-0"><strong>Total : </strong><span id="prix-total"></span> €</p>
    </section>

    <button type="submit" class="btn btn-vite">Confirmer la commande</button>
</form>

<script src="/js/commande.js"></script>
<?php require __DIR__ . '/morceaux/footer.php'; ?>