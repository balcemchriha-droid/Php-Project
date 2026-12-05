<h1><?= $category ? 'Modifier' : 'Ajouter' ?> une catégorie</h1>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" action="index.php?page=admin-category-save">
  <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
  <input type="hidden" name="id" value="<?= (int) ($category['id'] ?? 0) ?>">
  <div class="mb-3"><label class="form-label">Code</label>
    <input class="form-control" name="code" required value="<?= e($category['code'] ?? '') ?>"></div>
  <div class="mb-3"><label class="form-label">Nom</label>
    <input class="form-control" name="name" required value="<?= e($category['name'] ?? '') ?>"></div>
  <div class="mb-3"><label class="form-label">Description</label>
    <textarea class="form-control" name="description"><?= e($category['description'] ?? '') ?></textarea></div>
  <button class="btn btn-primary">Enregistrer</button>
  <a class="btn btn-secondary" href="index.php?page=admin-categories">Annuler</a>
</form>