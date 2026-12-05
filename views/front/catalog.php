<h2>Catalogue</h2>
<form id="search-form" class="row g-2 mb-4">
  <div class="col-md-4"><input class="form-control" name="q" placeholder="Nom ou référence"></div>
  <div class="col-md-3"><select class="form-select" name="category">
    <option value="">Toutes les catégories</option>
    <?php foreach ($categories as $c): ?><option value="<?= (int) $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?>
  </select></div>
  <div class="col-md-2"><input class="form-control" type="number" min="0" name="min" placeholder="Prix min"></div>
  <div class="col-md-2"><input class="form-control" type="number" min="0" name="max" placeholder="Prix max"></div>
  <div class="col-md-1"><label><input type="checkbox" name="promo" value="1"> Promo</label></div>
</form>
<div id="results" class="row g-3">
  <?php foreach ($products as $p): ?>
  <div class="col-sm-6 col-lg-3"><div class="card h-100">
    <?php if ($p['image']): ?><img class="card-img-top product-img" src="public/uploads/<?= e($p['image']) ?>" alt=""><?php endif; ?>
    <div class="card-body">
      <h5><?= e($p['name']) ?></h5>
      <p><?= number_format((float) $p['price'], 3) ?> DT <?php if ($p['promotion']): ?><span class="badge bg-danger">Promo</span><?php endif; ?></p>
      <a class="btn btn-outline-primary btn-sm" href="index.php?page=product&id=<?= (int) $p['id'] ?>">Détails</a>
    </div>
  </div></div>
  <?php endforeach; ?>
</div>
<script src="public/js/search.js"></script>