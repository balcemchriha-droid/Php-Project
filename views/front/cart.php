<h2>Mon panier</h2>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if (!$lines): ?><p>Votre panier est vide.</p><?php else: ?>
<div class="table-responsive"><table class="table">
  <tr><th>Produit</th><th>Prix</th><th>Quantité</th><th>Montant</th><th></th></tr>
  <?php foreach ($lines as $l): ?>
  <tr>
    <td><?= e($l['name']) ?></td>
    <td><?= number_format($l['price'], 3) ?></td>
    <td><form method="post" action="index.php?page=cart-update" class="d-flex gap-1">
      <input type="hidden" name="csrf" value="<?= csrfToken() ?>"><input type="hidden" name="id" value="<?= $l['id'] ?>">
      <input class="form-control" style="max-width:80px" type="number" name="qty" min="0" value="<?= $l['qty'] ?>">
      <button class="btn btn-outline-secondary btn-sm">Modifier</button></form></td>
    <td><?= number_format($l['amount'], 3) ?></td>
    <td><form method="post" action="index.php?page=cart-remove">
      <input type="hidden" name="csrf" value="<?= csrfToken() ?>"><input type="hidden" name="id" value="<?= $l['id'] ?>">
      <button class="btn btn-danger btn-sm">Supprimer</button></form></td>
  </tr>
  <?php endforeach; ?>
</table></div>
<h4>Total : <?= number_format($total, 3) ?> DT</h4>
<form method="post" action="index.php?page=checkout">
  <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
  <button class="btn btn-success">Valider la commande</button>
</form>
<?php endif; ?>