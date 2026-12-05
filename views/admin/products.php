<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Produits</h1>
  <a class="btn btn-success" href="index.php?page=admin-product-form"><i class="bi bi-plus-lg"></i> Ajouter un produit</a>
</div>

<?php if ($flash): ?><div class="alert alert-info"><?= e($flash) ?></div><?php endif; ?>

<div class="table-responsive">
<table class="table table-striped table-hover align-middle">
  <thead class="table-dark">
    <tr><th>Photo</th><th>Référence</th><th>Nom</th><th>Catégorie</th><th>Prix</th>
        <th>Qté</th><th>Dispo</th><th>Promo</th><th class="text-end">Actions</th></tr>
  </thead>
  <tbody>
  <?php foreach ($products as $p): ?>
  <tr>
    <td>
      <?php if ($p['image'] !== ''): ?>
        <img src="public/uploads/<?= e($p['image']) ?>" alt="" width="50" height="50" class="rounded object-fit-cover">
      <?php endif; ?>
    </td>
    <td><?= e($p['reference']) ?></td>
    <td><?= e($p['name']) ?></td>
    <td><?= e($p['category_name']) ?></td>
    <td><?= e($p['price']) ?></td>
    <td><?= (int) $p['quantity'] ?></td>
    <td><span class="badge <?= $p['available'] ? 'bg-success' : 'bg-secondary' ?>"><?= $p['available'] ? 'Oui' : 'Non' ?></span></td>
    <td><?= $p['promotion'] ? '<span class="badge bg-warning text-dark">Promo</span>' : '' ?></td>
    <td class="text-end text-nowrap">
      <a class="btn btn-sm btn-primary" href="index.php?page=admin-product-form&id=<?= (int) $p['id'] ?>">Modifier</a>
      <form method="post" action="index.php?page=admin-product-delete" class="d-inline"
            onsubmit="return confirm('Supprimer ce produit ?')">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
        <button class="btn btn-sm btn-danger">Supprimer</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>