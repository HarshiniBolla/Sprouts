<?php
require __DIR__.'/config.php'; require_login();

// Create post
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['new_post'])){
  $body=trim($_POST['body']??'');
  if($body!==''){ $pdo->prepare("INSERT INTO posts(user_id,body) VALUES(?,?)")->execute([$_SESSION['user_id'],$body]); }
  header("Location: home.php"); exit;
}

// Load posts (with optional ?q= search)
$q=trim($_GET['q']??'');
if($q!==''){
  $st=$pdo->prepare("SELECT p.*,u.name FROM posts p JOIN users u ON u.id=p.user_id WHERE p.body LIKE ? ORDER BY p.created_at DESC LIMIT 100");
  $st->execute(['%'.$q.'%']); $posts=$st->fetchAll();
}else{
  $posts=$pdo->query("SELECT p.*,u.name FROM posts p JOIN users u ON u.id=p.user_id ORDER BY p.created_at DESC LIMIT 100")->fetchAll();
}

include __DIR__.'/header.php';
?>
<div class="row g-4">
  <div class="col-lg-8">
    <div class="card mb-3">
      <div class="card-body">
        <form method="post" class="d-flex flex-column gap-2">
          <textarea class="form-control" name="body" rows="3" placeholder="Start a post..." required></textarea>
          <div class="d-flex justify-content-end">
            <button class="btn btn-success" name="new_post" value="1">Post</button>
          </div>
        </form>
      </div>
    </div>

    <?php if($q!=='' && !$posts): ?>
      <div class="alert alert-warning">No results found for “<?=htmlspecialchars($q)?>”.</div>
    <?php endif; ?>

    <?php foreach($posts as $p): ?>
      <div class="card mb-3">
        <div class="card-body">
          <div class="d-flex justify-content-between">
            <strong><?=htmlspecialchars($p['name'])?></strong>
            <span class="text-white-50 small"><?=htmlspecialchars($p['created_at'])?></span>
          </div>
          <p class="mt-2 mb-0"><?=nl2br(htmlspecialchars($p['body']))?></p>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="col-lg-4">
    <div class="card mb-3">
      <div class="card-body">
        <h5 class="mb-3">Add a connection</h5>
        <form class="row g-2" method="post" action="friend_add.php">
          <div class="col-8"><input class="form-control" type="email" name="friend_email" placeholder="Friend's email" required></div>
          <div class="col-4"><button class="btn btn-primary w-100">Add</button></div>
        </form>
        <p class="text-white-50 small mt-2">If that email has an account, they’ll be added to your network.</p>
      </div>
    </div>
    <div class="card"><div class="card-body">
      <h6 class="mb-2">Tip</h6>
      <div class="small text-white-50">Set your location in <a href="profile.php">Profile</a> so friends show on the Map.</div>
    </div></div>
  </div>
</div>
<?php include __DIR__.'/footer.php'; ?>