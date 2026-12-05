<?php
$badge = ['pending' => 'bg-warning text-dark', 'validated' => 'bg-success', 'cancelled' => 'bg-secondary'][$order['status']] ?? 'bg-light text-dark';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Commande n°<?= (int) $order['id'] ?>
    <span class="badge <?= $badge ?> fs-6"><?= e($order['status']) ?></span></h1>
  <a class="btn btn-outline-secondary" href="index.php?page=admin-orders">&larr; Retour</a>
</div>

<?php if ($flash): ?><div class="alert alert-info"><?= e($flash) ?></div><?php endif; ?>

<div class="row g-3 mb-4">
  <div class="col-md-6">
    <div class="card h-100"><div class="card-header fw-bold">Client</div>
      <div class="card-body">
        <?= e($order['first_name'] . ' ' . $order['last_name']) ?><br>
        <?= e($order['email']) ?><br>
        <?= e($order['phone']) ?><br>
        <?= e($order['address']) ?>
      </div></div>
  </div>
  <div class="col-md-6">
    <div class="card h-100"><div class="card-header fw-bold">Commande</div>
      <div class="card-body">
        Passée le : <?= e($order['created_at']) ?><br>
        Livraison prévue : <?= e($order['delivery_date'] ?? '-') ?><br>
        Total : <strong><?= e($order['total']) ?></strong>
      </div></div>
  </div>
</div>

<div class="table-responsive">
<table class="table table-striped align-middle">
  <thead class="table-dark">
    <tr><th>Référence</th><th>Produit</th><th>Qté</th><th>Prix unitaire</th><th>Sous-total</th></tr>
  </thead>
  <tbody>
  <?php foreach ($items as $i): ?>
  <tr>
    <td><?= e($i['reference']) ?></td>
    <td><?= e($i['name']) ?></td>
    <td><?= (int) $i['quantity'] ?></td>
    <td><?= e($i['unit_price']) ?></td>
    <td><?= e(number_format($i['quantity'] * $i['unit_price'], 3, '.', '')) ?></td>
  </tr>
  <?php endforeach; ?>
  </tbody>
  <tfoot><tr><th colspan="4" class="text-end">Total</th><th><?= e($order['total']) ?></th></tr></tfoot>
</table>
</div>

<?php if ($order['status'] === 'pending'): ?>
<div class="row g-3 mt-2">
  <div class="col-md-8">
    <form method="post" action="index.php?page=admin-order-validate" class="card card-body">
      <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
      <label class="form-label">Date de livraison</label>
      <div class="input-group">
        <input class="form-control" type="date" name="delivery_date" min="<?= date('Y-m-d') ?>" required>
        <button class="btn btn-success">Valider et envoyer l'e-mail</button>
      </div>
    </form>
  </div>
  <div class="col-md-4">
    <form method="post" action="index.php?page=admin-order-cancel" class="card card-body h-100 justify-content-end"
          onsubmit="return confirm('Annuler cette commande ?')">
      <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
      <button class="btn btn-danger">Annuler la commande</button>
    </form>
  </div>
</div>
<?php endif; ?>