<?php require __DIR__ . '/morceaux/header.php'; ?>

<!-- 1. Bandeau d'accueil -->
<section class="bandeau-accueil text-center py-5 mb-5 rounded">
    <h1>Bienvenue chez Vite &amp; Gourmand</h1>
    <p class="lead">Traiteur à Bordeaux depuis 25 ans, nous préparons vos menus pour tous vos événements, du repas de fête au mariage en passant par les différents évènements de vie. Nous personnalisons chaque menu selon vos envies.</p>
    <a href="/menus" class="btn btn-vite btn-lg">Découvrir nos menus</a>
</section>

<!-- 2. Présentation de l'entreprise -->
<section class="mb-5">
    <h2 class="text-center">Qui sommes-nous ?</h2>
    <p>Vite & Gourmand, c'est le bébé de Julie et José, installés à Bordeaux depuis 25 ans. Ensemble, ils mettent leur expérience au service de vos événements, avec des menus préparés pour faire plaisir à tous vos invités.</p>
    <p>Repas de Noël ou de Pâques, mariage, anniversaire, départ à la retraite… Nos menus évoluent sans cesse, au fil des saisons et des envies, et s’adaptent aux régimes alimentaires : classique, végétarien, végétalien ou pescétarien. Vous profitez de votre événement, nous nous occupons du repas.</p>
</section>

<!-- 3. Professionnalisme de l'équipe -->
<section class="mb-5 ">
    <h2 class="text-center">Notre savoir-faire en 3 points</h2>
    <div class="row g-4">
        <div class="col-12 col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h3 class="card-title h5">25 ans d’expérience</h3>
                    <p class="card-text">Depuis 25 ans, Julie et José régalent la région Bordelaise, du repas de fête en famille aux grandes occasions.</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h3 class="card-title h5">Des menus pour chacun</h3>
                    <p class="card-text">Thèmes, régimes alimentaires, allergènes indiqués pour chaque plat : vous choisissez en toute confiance, selon vos invités.</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h3 class="card-title h5">Un service complet</h3>
                    <p class="card-text">Nous livrons à Bordeaux et dans les environs, et nous pouvons prêter le matériel nécessaire à votre réception.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- 4. Les avis validés des clients-->
<?php if (!empty($avisValides)): ?>
    <section>
        <h2 class="text-center">Les derniers avis de nos clients</h2>
        <div class="row g-3">
            <?php foreach ($avisValides as $unAvis): ?>
                <div class="col-md-4">
                    <article class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title"><?= htmlspecialchars($unAvis['prenom']) ?></h3>
                            <p class="card-title fs-5">
                                <span aria-hidden="true"><?= str_repeat('★', (int) $unAvis['note']) ?></span>
                                <span class="visually-hidden">Note : <?= (int) $unAvis['note'] ?> sur 5</span>
                            </p>
                            <p class="card-subtitle mb-2 text-body-secondary">
                                <time datetime="<?= date('Y-m-d', strtotime($unAvis['date_avis'])) ?>"><?= date('d/m/Y', strtotime($unAvis['date_avis'])) ?></time>
                            </p>
                            <p class="card-text"><?= htmlspecialchars($unAvis['description_avis']) ?></p>
                        </div>
                    </article>
                </div>
            <?php endforeach ?>
        </div>
    </section>
<?php endif ?>
<?php require __DIR__ . '/morceaux/footer.php'; ?>