<h1 class="h3 mb-3">Commandes</h1>
<?php if ($flash): ?><div class="alert alert-info"><?= e($flash) ?></div><?php endif; ?>

<div class="btn-group mb-3">
  <a class="btn btn-outline-dark <?= $status === '' ? 'active' : '' ?>" href="index.php?page=admin-orders">Toutes</a>
  <a class="btn btn-outline-dark <?= $status === 'pending' ? 'active' : '' ?>" href="index.php?page=admin-orders&status=pending">En attente</a>
  <a class="btn btn-outline-dark <?= $status === 'validated' ? 'active' : '' ?>" href="index.php?page=admin-orders&status=validated">Validées</a>
  <a class="btn btn-outline-dark <?= $status === 'cancelled' ? 'active' : '' ?>" href="index.php?page=admin-orders&status=cancelled">Annulées</a>
</div>

<div class="table-responsive">
<table class="table table-striped table-hover align-middle">
  <thead class="table-dark">
    <tr><th>#</th><th>Client</th><th>Date</th><th>Total</th><th>Statut</th><th></th></tr>
  </thead>
  <tbody>
  <?php foreach ($orders as $o):
      $badge = ['pending' => 'bg-warning text-dark', 'validated' => 'bg-success', 'cancelled' => 'bg-secondary'][$o['status']] ?? 'bg-light text-dark';
  ?>
  <tr>
    <td><?= (int) $o['id'] ?></td>
    <td><?= e($o['first_name'] . ' ' . $o['last_name']) ?></td>
    <td><?= e($o['created_at']) ?></td>
    <td><?= e($o['total']) ?></td>
    <td><span class="badge <?= $badge ?>"><?= e($o['status']) ?></span></td>
    <td class="text-end"><a class="btn btn-sm btn-primary" href="index.php?page=admin-order&id=<?= (int) $o['id'] ?>">Détails</a></td>
  </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>