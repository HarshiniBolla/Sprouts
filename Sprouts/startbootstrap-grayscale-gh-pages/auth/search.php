<?php
require __DIR__.'/config.php'; require_login();
$q=trim($_GET['q']??'');
$posts=$users=$comms=[];
if($q!==''){
  $st=$pdo->prepare("SELECT p.*,u.name FROM posts p JOIN users u ON u.id=p.user_id WHERE p.body LIKE ? ORDER BY p.created_at DESC LIMIT 50");
  $st->execute(['%'.$q.'%']); $posts=$st->fetchAll();

  $st=$pdo->prepare("SELECT u.id,u.name,up.university,up.interests FROM users u LEFT JOIN user_profiles up ON up.user_id=u.id
                     WHERE u.name LIKE ? OR up.university LIKE ? OR up.interests LIKE ? LIMIT 50");
  $st->execute(['%'.$q.'%','%'.$q.'%','%'.$q.'%']); $users=$st->fetchAll();

  $st=$pdo->prepare("SELECT c.*, (SELECT COUNT(*) FROM community_members m WHERE m.community_id=c.id) members 
                     FROM communities c WHERE c.name LIKE ? OR c.description LIKE ? LIMIT 50");
  $st->execute(['%'.$q.'%','%'.$q.'%']); $comms=$st->fetchAll();
}
include __DIR__.'/header.php';
?>
<h5 class="mb-3">Search results for “<?=htmlspecialchars($q)?>”</h5>
<div class="row g-4">
  <div class="col-lg-6">
    <div class="card mb-3"><div class="card-body">
      <h6>Posts</h6>
      <?php if(!$posts): ?><div class="text-white-50">No results.</div><?php endif; ?>
      <?php foreach($posts as $p): ?>
        <div class="border-top pt-2 mt-2">
          <div class="d-flex justify-content-between"><strong><?=htmlspecialchars($p['name'])?></strong><span class="small text-white-50"><?=htmlspecialchars($p['created_at'])?></span></div>
          <div><?=nl2br(htmlspecialchars($p['body']))?></div>
        </div>
      <?php endforeach; ?>
    </div></div>
  </div>
  <div class="col-lg-6">
    <div class="card mb-3"><div class="card-body">
      <h6>Users</h6>
      <?php if(!$users): ?><div class="text-white-50">No results.</div><?php endif; ?>
      <?php foreach($users as $u): ?>
        <div class="border-top pt-2 mt-2">
          <div class="fw-bold"><?=htmlspecialchars($u['name'])?></div>
          <div class="small"><?=htmlspecialchars($u['university']??'')?></div>
          <div class="small text-white-50"><?=htmlspecialchars($u['interests']??'')?></div>
          <form class="mt-1" method="post" action="friend_add_by_id.php">
            <button class="btn btn-sm btn-outline-success" name="friend_id" value="<?= (int)$u['id'] ?>">Connect</button>
          </form>
        </div>
      <?php endforeach; ?>
    </div></div>

    <div class="card"><div class="card-body">
      <h6>Communities</h6>
      <?php if(!$comms): ?><div class="text-white-50">No results.</div><?php endif; ?>
      <?php foreach($comms as $c): ?>
        <div class="border-top pt-2 mt-2 d-flex justify-content-between">
          <div>
            <div class="fw-bold"><?=htmlspecialchars($c['name'])?></div>
            <div class="small text-white-50"><?=htmlspecialchars($c['description']??'')?></div>
          </div>
          <a class="btn btn-sm btn-primary" href="communities.php?join=<?= (int)$c['id'] ?>">Join</a>
        </div>
      <?php endforeach; ?>
    </div></div>
  </div>
</div>
<?php include __DIR__.'/footer.php'; ?>
