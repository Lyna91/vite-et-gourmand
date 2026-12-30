 <?php
    /** @var string[] $erreurs */
    /** @var string $csrf */
    /** @var bool $reinitialise */
    require __DIR__ . '/morceaux/header.php'; ?>
 <div class="bandeau-titre rounded">
     <h1>Connexion</h1>
 </div>
 <?php if ($reinitialise): ?>
     <div class="alert alert-success" role="status">
         Votre mot de passe a bien été modifié. Vous pouvez vous connecter.
     </div>
 <?php endif ?>
 <?php if (!empty($erreurs)): ?>
     <div class="alert alert-danger" role="alert">
         <ul class="mb-0">
             <?php foreach ($erreurs as $erreur): ?>
                 <li><?= htmlspecialchars($erreur) ?></li>
             <?php endforeach; ?>
         </ul>
     </div>
 <?php endif; ?>
 <div class="row justify-content-center">
     <div class="col-12 col-md-6">
         <form method="post" action="/connexion">
             <input type="hidden" name="csrf" value="<?= $csrf ?>">
             <div class="mb-3">
                 <label for="mail" class="form-label">Email</label>
                 <input type="email" id="mail" name="mail" class="form-control" maxlength="255" autocomplete="email" required>
             </div>
             <div class="mb-3">
                 <label for="motDePasse" class="form-label">Mot de passe</label>
                 <input type="password" id="motDePasse" name="motDePasse" class="form-control" maxlength="255" autocomplete="current-password" required>
             </div>
             <button type="submit" class="btn btn-vite">Se connecter</button>
             <p class="mt-3"><a href="/mot-de-passe-oublie">Mot de passe oublié ?</a></p>
         </form>
     </div>
 </div>
 <?php require __DIR__ . '/morceaux/footer.php'; ?>