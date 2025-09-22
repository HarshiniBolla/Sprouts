<?php
// Basic HTML head + Bootstrap
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sprouts</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<style>
  :root { --sprouts:#7ED957; }
  body { background:#0e0e0f; color:#eaeaea; }
  .navbar { border-bottom:1px solid rgba(255,255,255,.08); }
  .card { background:#17171a; border:1px solid rgba(255,255,255,.07); }
  .form-control, .form-select { background:#101012; color:#eaeaea; border-color:#2a2a2e; }
  .form-control::placeholder { color:#8f8f94; }
  a { text-decoration:none; }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-black">
  <div class="container">
    <a class="navbar-brand" href="/auth/home.php">Sprouts</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="nav" class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php if(!empty($_SESSION['user_id'])): ?>
          <li class="nav-item"><a class="nav-link" href="/auth/home.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="/auth/profile.php">Profile</a></li>
          <li class="nav-item"><a class="nav-link" href="/auth/match.php">Match</a></li>
          <li class="nav-item"><a class="nav-link" href="/auth/map.php">Map</a></li>
          <li class="nav-item"><a class="nav-link" href="/auth/communities.php">Engage</a></li>
        <?php endif; ?>
      </ul>

      <?php if(!empty($_SESSION['user_id'])): ?>
        <form class="d-flex me-3" action="/auth/search.php" method="get">
          <input class="form-control form-control-sm me-2" type="search" name="q" placeholder="Search..." />
          <button class="btn btn-outline-light btn-sm">Go</button>
        </form>
        <span class="text-white-50 small me-2">Hi, <?= htmlspecialchars($_SESSION['user_name'] ?? '') ?></span>
        <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
      <?php else: ?>
        <a class="btn btn-outline-light btn-sm" href="login.php">Login</a>
        <a class="btn btn-success btn-sm ms-2" href="register.php">Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<main class="container py-5">
