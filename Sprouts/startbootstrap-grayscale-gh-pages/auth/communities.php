<?php
require __DIR__.'/config.php'; require_login();
$uid=(int)$_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['create'])){
  $name=trim($_POST['name']??''); $desc=trim($_POST['description']??'');
  if($name!==''){
    $pdo->prepare("INSERT INTO communities(name,description,created_by) VALUES(?,?,?)")->execute([$name,$desc,$uid]);
    $cid=(int)$pdo->lastInsertId();
    $pdo->prepare("INSERT IGNORE INTO community_members(community_id,user_id,role) VALUES(?,?,'owner')")->execute([$cid,$uid]);
    header("Location: communities.php"); exit;
  }
}
if(isset($_GET['join'])){
  $cid=(int)$_GET['join']; $pdo->prepare("INSERT IGNORE INTO community_members(community_id,user_id) VALUES(?,?)")->execute([$cid,$uid]);
  header("Location: communities.php"); exit;
}

$all=$pdo->query("SELECT c.*, (SELECT COUNT(*) FROM community_members m WHERE m.community_id=c.id) members FROM communities c ORDER BY c.created_at DESC")->fetchAll();
$mine=$pdo->prepare("SELECT c.* FROM communities c JOIN community_members m ON m.community_id=c.id WHERE m.user_id=? ORDER BY c.name");
$mine->execute([$uid]); $mine=$mine->fetchAll();

include __DIR__.'/header.php';
?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="card"><div class="card-body">
      <h5 class="mb-3">Create Community</h5>
      <form method="post">
        <input type="hidden" name="create" value="1">
        <div class="mb-2"><input class="form-control" name="name" placeholder="Community name" required></div>
        <div class="mb-3"><textarea class="form-control" name="description" rows="2" placeholder="What’s this about?"></textarea></div>
        <button class="btn btn-success">Create</button>
      </form>
    </div></div>
    <div class="card mt-3"><div class="card-body">
      <h5 class="mb-3">Your Communities</h5>
      <?php if(!$mine): ?><div class="text-white-50">You haven't joined any yet.</div><?php endif; ?>
      <ul class="list-group">
        <?php foreach($mine as $c): ?>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <span><?=htmlspecialchars($c['name'])?></span>
            <a class="btn btn-sm btn-outline-primary" href="/auth/search.php?q=<?=urlencode('#'.$c['name'])?>">View posts</a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div></div>
  </div>

  <div class="col-lg-7">
    <div class="card"><div class="card-body">
      <h5 class="mb-3">Explore Communities</h5>
      <div class="row g-3">
        <?php foreach($all as $c): ?>
          <div class="col-md-6">
            <div class="border rounded p-3 h-100">
              <div class="fw-bold"><?=htmlspecialchars($c['name'])?></div>
              <div class="small text-white-50 mb-2"><?=htmlspecialchars($c['description']??'')?></div>
              <div class="d-flex justify-content-between">
                <span class="small text-white-50"><?= (int)$c['members']?> members</span>
                <a class="btn btn-sm btn-primary" href="communities.php?join=<?=(int)$c['id']?>">Join</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div></div>
  </div>
</div>
<?php include __DIR__.'/footer.php'; ?>
