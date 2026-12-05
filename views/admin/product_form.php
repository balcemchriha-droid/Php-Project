<h1 class="h3 mb-3"><?= $product ? 'Modifier' : 'Ajouter' ?> un produit</h1>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<form method="post" action="index.php?page=admin-product-save" enctype="multipart/form-data"
      class="card card-body shadow-sm" style="max-width:700px">
  <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
  <input type="hidden" name="id" value="<?= (int) ($product['id'] ?? 0) ?>">

  <div class="row g-3">
    <div class="col-md-4">
      <label class="form-label">Référence</label>
      <input class="form-control" name="reference" required value="<?= e($product['reference'] ?? '') ?>">
    </div>
    <div class="col-md-8">
      <label class="form-label">Nom</label>
      <input class="form-control" name="name" required value="<?= e($product['name'] ?? '') ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label">Prix</label>
      <input class="form-control" type="number" step="0.001" min="0" name="price" required
             value="<?= e($product['price'] ?? '') ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label">Quantité</label>
      <input class="form-control" type="number" min="0" name="quantity" required
             value="<?= e($product['quantity'] ?? 0) ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label">Catégorie</label>
      <select class="form-select" name="category_id" required>
        <option value="">-- choisir --</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int) $c['id'] ?>" <?= ($product['category_id'] ?? 0) == $c['id'] ? 'selected' : '' ?>>
            <?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-12 d-flex gap-4">
      <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" name="available" id="available"
               <?= ($product['available'] ?? 1) ? 'checked' : '' ?>>
        <label class="form-check-label" for="available">Disponible</label>
      </div>
      <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" name="promotion" id="promotion"
               <?= !empty($product['promotion']) ? 'checked' : '' ?>>
        <label class="form-check-label" for="promotion">Promotion</label>
      </div>
    </div>

    <div class="col-12">
      <label class="form-label">Photo (JPG, PNG, WEBP, 2 Mo max)</label>
      <?php if (!empty($product['image'])): ?>
        <div class="mb-2"><img src="public/uploads/<?= e($product['image']) ?>" alt="" width="100" class="rounded"></div>
      <?php endif; ?>
      <input class="form-control" type="file" name="image" accept="image/jpeg,image/png,image/webp">
    </div>
  </div>

  <div class="mt-4">
    <button class="btn btn-primary">Enregistrer</button>
    <a class="btn btn-secondary" href="index.php?page=admin-products">Annuler</a>
  </div>
</form>