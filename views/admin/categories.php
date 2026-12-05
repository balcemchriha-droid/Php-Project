<h1>Catégories</h1>
<?php if ($flash): ?><div class="alert alert-info"><?= e($flash) ?></div><?php endif; ?>
<a class="btn btn-success mb-3" href="index.php?page=admin-category-form">+ Ajouter une catégorie</a>
<table class="table table-striped">
  <tr><th>Code</th><th>Nom</th><th>Description</th><th></th></tr>
  <?php foreach ($categories as $c): ?>
  <tr>
    <td><?= e($c['code']) ?></td>
    <td><?= e($c['name']) ?></td>
    <td><?= e($c['description']) ?></td>
    <td>
      <a class="btn btn-sm btn-primary" href="index.php?page=admin-category-form&id=<?= (int) $c['id'] ?>">Modifier</a>
      <form method="post" action="index.php?page=admin-category-delete" style="display:inline"
            onsubmit="return confirm('Supprimer cette catégorie ?')">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
        <button class="btn btn-sm btn-danger">Supprimer</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>