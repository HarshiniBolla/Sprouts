<?php
require __DIR__.'/config.php'; require_login();
$uid=(int)$_SESSION['user_id'];
$pdo->prepare("INSERT IGNORE INTO user_profiles(user_id) VALUES(?)")->execute([$uid]);

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['save_profile'])){
  $name=trim($_POST['name']??''); $univ=trim($_POST['university']??'');
  $ints=trim($_POST['interests']??'');
  $lat=$_POST['location_lat']!==''?(float)$_POST['location_lat']:null;
  $lng=$_POST['location_lng']!==''?(float)$_POST['location_lng']:null;
  if($name!==''){ $pdo->prepare("UPDATE users SET name=? WHERE id=?")->execute([$name,$uid]); $_SESSION['user_name']=$name; }
  $pdo->prepare("UPDATE user_profiles SET university=?, interests=?, location_lat=?, location_lng=? WHERE user_id=?")
      ->execute([$univ,$ints,$lat,$lng,$uid]);
  header("Location: profile.php?saved=1"); exit;
}

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['create_capsule'])){
  $subject=trim($_POST['subject']??''); $body=trim($_POST['body']??''); $deliver=trim($_POST['deliver_at']??'');
  if($subject && $body && $deliver){
    $pdo->prepare("INSERT INTO time_capsules(user_id,subject,body,deliver_at) VALUES(?,?,?,?)")
        ->execute([$uid,$subject,$body,$deliver]);
    header("Location: profile.php?capsule=1"); exit;
  }
}

$st=$pdo->prepare("SELECT u.name,u.email,up.* FROM users u LEFT JOIN user_profiles up ON up.user_id=u.id WHERE u.id=?");
$st->execute([$uid]); $u=$st->fetch();
$caps=$pdo->prepare("SELECT * FROM time_capsules WHERE user_id=? ORDER BY deliver_at DESC");
$caps->execute([$uid]); $caps=$caps->fetchAll();

include __DIR__.'/header.php';
?>
<div class="row g-4">
  <div class="col-lg-7">
    <div class="card"><div class="card-body">
      <h5 class="mb-3">Profile</h5>
      <?php if(isset($_GET['saved'])): ?><div class="alert alert-success">Profile saved.</div><?php endif; ?>
      <form method="post" class="row g-3">
        <input type="hidden" name="save_profile" value="1">
        <div class="col-md-6"><label class="form-label">Name</label>
          <input class="form-control" name="name" value="<?=htmlspecialchars($u['name']??'')?>" required></div>
        <div class="col-md-6"><label class="form-label">Email (read-only)</label>
          <input class="form-control" value="<?=htmlspecialchars($u['email']??'')?>" disabled></div>
        <div class="col-12"><label class="form-label">University / School</label>
          <input class="form-control" name="university" value="<?=htmlspecialchars($u['university']??'')?>"></div>
        <div class="col-12"><label class="form-label">Interests (comma-separated)</label>
          <textarea class="form-control" name="interests" rows="2"><?=htmlspecialchars($u['interests']??'')?></textarea></div>
        <div class="col-md-6"><label class="form-label">Latitude</label>
          <input class="form-control" name="location_lat" value="<?=htmlspecialchars($u['location_lat']??'')?>"></div>
        <div class="col-md-6"><label class="form-label">Longitude</label>
          <input class="form-control" name="location_lng" value="<?=htmlspecialchars($u['location_lng']??'')?>"></div>
        <div class="col-12 d-flex justify-content-end"><button class="btn btn-success">Save Profile</button></div>
      </form>
    </div></div>
  </div>

  <div class="col-lg-5">
    <div class="card"><div class="card-body">
      <h5 class="mb-3">Time Capsule</h5>
      <?php if(isset($_GET['capsule'])): ?><div class="alert alert-success">Time capsule saved.</div><?php endif; ?>
      <form method="post" class="mb-3">
        <input type="hidden" name="create_capsule" value="1">
        <div class="mb-2"><input class="form-control" name="subject" placeholder="Subject" required></div>
        <div class="mb-2"><textarea class="form-control" name="body" rows="3" placeholder="Write to your future self..." required></textarea></div>
        <div class="mb-3"><label class="form-label">Deliver at</label>
          <input class="form-control" type="datetime-local" name="deliver_at" required></div>
        <button class="btn btn-primary w-100">Save Capsule</button>
      </form>
      <ul class="list-group">
        <?php foreach($caps as $c): ?>
          <li class="list-group-item">
            <div class="fw-bold"><?=htmlspecialchars($c['subject'])?></div>
            <div class="small text-white-50">Deliver: <?=htmlspecialchars($c['deliver_at'])?></div>
          </li>
        <?php endforeach; ?>
      </ul>
      <div class="small text-white-50 mt-2">Scheduling email delivery would need SMTP + a cron; stored data is ready.</div>
    </div></div>
  </div>
</div>
<?php include __DIR__.'/footer.php'; ?>
