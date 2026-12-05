<div class="mx-auto" style="max-width:420px">
  <h2>Connexion</h2>
  <?php foreach ($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
    <input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
    <input class="form-control mb-3" type="password" name="password" placeholder="Mot de passe" required>
    <button class="btn btn-primary w-100">Se connecter</button>
  </form>
</div>