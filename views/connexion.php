 <?php
    /** @var string[] $erreurs */
    /** @var string $csrf */
    /** @var bool $reinitialise */
    require __DIR__ . '/morceaux/header.php'; ?>
 <h1>Connexion</h1>
 <?php if ($reinitialise): ?>
     <div class="alert alert-success">
         Votre mot de passe a bien été modifié. Vous pouvez vous connecter.
     </div>
 <?php endif ?>
 <?php if (!empty($erreurs)): ?>
     <div class="alert alert-danger">
         <ul class="mb-0">
             <?php foreach ($erreurs as $erreur): ?>
                 <li><?= htmlspecialchars($erreur) ?></li>
             <?php endforeach; ?>
         </ul>
     </div>
 <?php endif; ?>
 <form method="post" action="/connexion">
     <input type="hidden" name="csrf" value="<?= $csrf ?>">
     <div class="mb-3">
         <label for="mail" class="form-label">Email</label>
         <input type="email" id="mail" name="mail" class="form-control" maxlength="255" required>
     </div>
     <div class="mb-3">
         <label for="motDePasse" class="form-label">Mot de passe</label>
         <input type="password" id="motDePasse" name="motDePasse" class="form-control" maxlength="255" required>
     </div>
     <button type="submit" class="btn btn-primary">Se connecter</button>
     <p class="mt-3"><a href="/mot-de-passe-oublie">Mot de passe oublié ?</a></p>
 </form>
 <?php require __DIR__ . '/morceaux/footer.php'; ?>