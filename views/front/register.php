<div class="mx-auto" style="max-width:500px">
  <h2>Inscription</h2>
  <?php foreach ($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
    <?php foreach (['first_name'=>'Prénom','last_name'=>'Nom','email'=>'Email','phone'=>'Téléphone','address'=>'Adresse'] as $n => $label): ?>
      <label class="form-label"><?= $label ?></label>
      <input class="form-control mb-2" name="<?= $n ?>" type="<?= $n === 'email' ? 'email' : 'text' ?>" value="<?= e($old[$n] ?? '') ?>" required>
    <?php endforeach; ?>
    <label class="form-label">Mot de passe</label>
    <input class="form-control mb-3" type="password" name="password" minlength="8" required>
    <button class="btn btn-primary w-100">Créer mon compte</button>
  </form>
</div>