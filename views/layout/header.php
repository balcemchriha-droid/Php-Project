<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Boutique en ligne</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="public/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-shop"></i> Boutique</a>
    <ul class="navbar-nav ms-auto align-items-center gap-2">
      <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
      <li class="nav-item"><a class="nav-link" href="index.php?page=cart">Panier (<?= array_sum($_SESSION['cart'] ?? []) ?>)</a></li>
      <?php if (isLogged()): ?>
        <li class="nav-item text-white">Bonjour <?= e($_SESSION['name']) ?></li>
        <li class="nav-item"><a class="btn btn-secondary btn-sm" href="index.php?page=logout">Déconnexion</a></li>
      <?php else: ?>
        <li class="nav-item"><a class="btn btn-secondary btn-sm" href="index.php?page=login">Connexion</a></li>
        <li class="nav-item"><a class="btn btn-primary btn-sm" href="index.php?page=register">Inscription</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>
<main class="container my-4"></main>