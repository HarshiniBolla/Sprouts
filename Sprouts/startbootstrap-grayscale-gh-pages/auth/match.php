<?php
require __DIR__.'/config.php'; require_login();
$uid=(int)$_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['save_tags'])){
  $tags=trim($_POST['tags']??'');
  $pdo->prepare("INSERT INTO user_profiles(user_id,interests) VALUES(?,?) ON DUPLICATE KEY UPDATE interests=?")
      ->execute([$uid,$tags,$tags]);
  header("Location: match.php?saved=1"); exit;
}

$tagsArr=array_filter(array_map('trim',explode(',',$_GET['tags']??'')));
$results=[];
if($tagsArr){
  $sql="SELECT u.id,u.name,up.university,up.interests FROM users u
        LEFT JOIN user_profiles up ON up.user_id=u.id
        WHERE u.id<>? AND (".implode(' OR ',array_fill(0,count($tagsArr),"up.interests LIKE ?")).") LIMIT 50";
  $params=[$uid]; foreach($tagsArr as $t){$params[]='%'.$t.'%';}
  $st=$pdo->prepare($sql); $st->execute($params); $results=$st->fetchAll();
}
include __DIR__.'/header.php';
?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="card"><div class="card-body">
      <h5 class="mb-3">Your tags</h5>
      <?php if(isset($_GET['saved'])): ?><div class="alert alert-success">Saved.</div><?php endif; ?>
      <form method="post" class="mb-3">
        <input class="form-control mb-2" name="tags" placeholder="e.g., data science, robotics, ui/ux" required>
        <button class="btn btn-success" name="save_tags" value="1">Save Tags</button>
      </form>
      <div class="small text-white-50">AI matching can plug in here later; tags give a simple baseline match.</div>
    </div></div>
  </div>
  <div class="col-lg-7">
    <div class="card"><div class="card-body">
      <h5 class="mb-3">Find mentors by tags</h5>
      <form class="row g-2 mb-3" method="get">
        <div class="col-9"><input class="form-control" name="tags" value="<?=htmlspecialchars($_GET['tags']??'')?>" placeholder="Search tags..."></div>
        <div class="col-3"><button class="btn btn-primary w-100">Search</button></div>
      </form>
      <?php if($tagsArr && !$results): ?><div class="alert alert-warning">No results found.</div><?php endif; ?>
      <ul class="list-group">
        <?php foreach($results as $r): ?>
          <li class="list-group-item">
            <div class="fw-bold"><?=htmlspecialchars($r['name'])?></div>
            <div class="small"><?=htmlspecialchars($r['university']??'')?></div>
            <div class="small text-white-50"><?=htmlspecialchars($r['interests']??'')?></div>
            <form class="mt-2" method="post" action="friend_add_by_id.php">
              <button class="btn btn-sm btn-outline-success" name="friend_id" value="<?= (int)$r['id'] ?>">Connect</button>
            </form>
          </li>
        <?php endforeach; ?>
      </ul>
    </div></div>
  </div>
</div>
<?php include __DIR__.'/footer.php'; ?>
