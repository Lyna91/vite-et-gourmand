<?php

/** @var Menu $menu */
/** @var Plat[] $plats */
/** @var Image[] $images */
require __DIR__ . '/morceaux/header.php';
?>

<a href="/menus" class="lien-retour d-inline-block mb-3">Retour aux menus</a>

<div class="bandeau-titre rounded d-flex justify-content-between align-items-center">
    <h1 class="mb-0"><?= htmlspecialchars($menu->getTitre()) ?></h1>
    <p class="badge-jaune mb-0"><?= $menu->getNbrePersonneMini() ?> personnes minimum</p>
</div>

<div class="row g-4 align-items-center">

    <div class="col-12 order-2 order-md-1">
        <p class="lead fw-bold text-center mb-0"><?= htmlspecialchars($menu->getDescription()) ?></p>
    </div>

    <div class="col-12 col-md-6 order-1 order-md-2">
        <?php if (!empty($images)): ?>
            <div id="galerie-menu" class="carousel slide">
                <div class="carousel-inner rounded">
                    <?php foreach ($images as $index => $image): ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                            <img src="/<?= htmlspecialchars($image->getChemin()) ?>"
                                alt="<?= htmlspecialchars($image->getTexte()) ?>"
                                class="d-block w-100"
                                <?= $index > 0 ? 'loading="lazy"' : '' ?>>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if (count($images) > 1): ?>
                    <button class="carousel-control-prev" type="button" data-bs-target="#galerie-menu" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Image précédente</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#galerie-menu" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Image suivante</span>
                    </button>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-12 col-md-6 order-3">
        <div class="bloc-infos rounded p-4">
            <p><strong>Régime : </strong> <?= htmlspecialchars($menu->getRegime()) ?></p>
            <p><strong>Thème : </strong> <?= htmlspecialchars($menu->getTheme()) ?></p>
            <p><strong>Stock disponible pour ce menu : </strong> <?= $menu->getStock() ?></p>
            <?php if ($menu->getConditions() !== ''): ?>
                <p class="conditions"><strong>Conditions : </strong><?= htmlspecialchars($menu->getConditions()) ?></p>
            <?php endif; ?>

            <h2 class="h4">Composition du menu</h2>

            <?php foreach (['Entrée', 'Plat', 'Dessert'] as $type): ?>
                <h3 class="h5"><?= $type ?></h3>
                <ul>
                    <?php foreach ($plats as $plat): ?>
                        <?php if ($plat->getType() === $type): ?>
                            <li>
                                <?= htmlspecialchars($plat->getNom()) ?>
                                <?php if (!empty($plat->getAllergenes())): ?>
                                    <br>
                                    <small>
                                        Allergènes : <?= htmlspecialchars(implode(', ', $plat->getAllergenes())) ?>
                                    </small>
                                <?php endif; ?>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            <?php endforeach; ?>

            <div class="d-flex justify-content-between align-items-center mt-4">
                <a href="/commande?menu=<?= $menu->getId() ?>" class="btn btn-jaune">Commander</a>
                <p class="prix-menu mb-0"><?= number_format($menu->getPrixParPersonne(), 2, ',', ' ') ?> € / personne</p>
            </div>
        </div>
    </div>

</div>
<?php require __DIR__ . '/morceaux/footer.php'; ?>