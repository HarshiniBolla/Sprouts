<?php
require __DIR__.'/config.php';
require_login(); // redirect to login if not authenticated
include __DIR__.'/header.php';
?>
<div class="row">
  <div class="col-lg-8">
    <h1 class="h3 mb-3">Welcome, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Member') ?>!</h1>
    <p class="text-white-50">You’re logged in. Replace this with your real app content.</p>
    <a class="btn btn-outline-light" href="logout.php">Log out</a>
  </div>
</div>
<?php include __DIR__.'/footer.php'; ?>
