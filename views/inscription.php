 <?php
    /** @var bool $succes */
    /** @var string[] $erreurs */
    /** @var string $csrf */
    require __DIR__ . '/morceaux/header.php'; ?>
 <div class="bandeau-titre rounded">
     <h1>Créer un compte</h1>
 </div>
 <?php if (!empty($erreurs)): ?>
     <div class="alert alert-danger" role="alert">
         <ul class="mb-0">
             <?php foreach ($erreurs as $erreur): ?>
                 <li><?= htmlspecialchars($erreur) ?></li>
             <?php endforeach; ?>
         </ul>
     </div>
 <?php endif; ?>
 <?php if ($succes): ?>
     <div class="alert alert-success" role="status">
         <p class="mb-0">Votre compte a été créé. Vous pouvez maintenant <a href="/connexion">vous connecter</a>.</p>
     </div>
 <?php endif; ?>
 <form method="post" action="/inscription">
     <input type="hidden" name="csrf" value="<?= $csrf ?>">
     <div class="mb-3">
         <label for="nom" class="form-label">Votre nom</label>
         <input type="text" id="nom" name="nom" class="form-control" maxlength="50" autocomplete="family-name" required>
     </div>
     <div class="mb-3">
         <label for="prenom" class="form-label">Votre prénom</label>
         <input type="text" id="prenom" name="prenom" class="form-control" maxlength="50" autocomplete="given-name" required>
     </div>
     <div class="mb-3">
         <label for="mail" class="form-label">Email</label>
         <input type="email" id="mail" name="mail" class="form-control" maxlength="255" autocomplete="email" required>
     </div>
     <div class="mb-3">
         <label for="telephone" class="form-label">Numéro de téléphone</label>
         <input type="tel" id="telephone" name="telephone" class="form-control" maxlength="15" autocomplete="tel" required>
     </div>
     <div class="mb-3">
         <label for="adresse" class="form-label">Adresse</label>
         <input type="text" id="adresse" name="adresse" class="form-control" maxlength="255" autocomplete="street-address" required>
     </div>
     <div class="mb-3">
         <label for="cp" class="form-label">Code postal</label>
         <input type="text" id="cp" name="cp" class="form-control" maxlength="5" autocomplete="postal-code" inputmode="numeric" required>
     </div>
     <div class="mb-3">
         <label for="ville" class="form-label">Ville</label>
         <input type="text" id="ville" name="ville" class="form-control" maxlength="100" autocomplete="address-level2" required>
     </div>

     <div class="mb-3">
         <label for="motDePasse" class="form-label">Mot de passe</label>
         <input type="password" id="motDePasse" name="motDePasse" class="form-control" minlength="10" maxlength="255" autocomplete="new-password" aria-describedby="aide-mdp" required>
         <div id="aide-mdp" class="form-text">10 caractères minimum, avec une majuscule, une minuscule, un chiffre et un caractère spécial.</div>
     </div>

     <div class="mb-3">
         <label for="confirmation" class="form-label">Confirmez votre mot de passe</label>
         <input type="password" id="confirmation" name="confirmation" class="form-control" autocomplete="new-password" required>
     </div>
     <button type="submit" class="btn btn-vite">Créer mon compte</button>
 </form>
 <?php require __DIR__ . '/morceaux/footer.php'; ?>