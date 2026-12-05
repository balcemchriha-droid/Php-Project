<h2><?= e($product['name']) ?></h2>
<?php if ($product['image']): ?><img class="img-fluid mb-3" style="max-width:350px" src="public/uploads/<?= e($product['image']) ?>" alt=""><?php endif; ?>
<p>Référence : <?= e($product['reference']) ?><br>Catégorie : <?= e($product['category']) ?></p>
<h4><?= number_format((float) $product['price'], 3) ?> DT <?php if ($product['promotion']): ?><span class="badge bg-danger">Promo</span><?php endif; ?></h4>
<?php if ($product['available'] && $product['quantity'] > 0): ?>
  <p class="text-success">En stock (<?= (int) $product['quantity'] ?>)</p>
  <form method="post" action="index.php?page=cart-add" class="d-flex gap-2">
    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
    <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
    <input class="form-control" style="max-width:90px" type="number" name="qty" value="1" min="1" max="<?= (int) $product['quantity'] ?>">
    <button class="btn btn-primary">Ajouter au panier</button>
  </form>
<?php else: ?><p class="text-danger">Indisponible</p><?php endif; ?>