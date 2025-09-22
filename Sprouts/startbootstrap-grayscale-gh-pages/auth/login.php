<?php
require __DIR__.'/config.php'; require __DIR__.'/csrf.php';
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(!csrf_check($_POST['csrf']??'')) $errors[]='Invalid request.';
  $email=strtolower(trim($_POST['email']??'')); $pass=$_POST['password']??'';
  if($email===''||$pass==='') $errors[]='Email and password are required.';
  if(!$errors){
    $st=$pdo->prepare('SELECT id,name,password_hash FROM users WHERE email=? LIMIT 1');
    $st->execute([$email]); $user=$st->fetch();
    if(!$user||!password_verify($pass,$user['password_hash'])) $errors[]='Invalid email or password.';
    else { $_SESSION['user_id']=$user['id']; $_SESSION['user_name']=$user['name']; header('Location: home.php'); exit; }
  }
}
include __DIR__.'/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <h1 class="h4 mb-4">Log in to Sprouts</h1>
    <?php if($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $e):?><li><?=htmlspecialchars($e)?></li><?php endforeach;?></ul></div><?php endif; ?>
    <form method="post" novalidate>
      <input type="hidden" name="csrf" value="<?=htmlspecialchars(csrf_token())?>">
      <div class="mb-3"><label class="form-label">Email</label>
        <input class="form-control" type="email" name="email" required></div>
      <div class="mb-4"><label class="form-label">Password</label>
        <input class="form-control" type="password" name="password" required></div>
      <button class="btn btn-primary w-100">Log In</button>
      <p class="mt-3">New here? <a href="register.php">Create an account</a>.</p>
    </form>
  </div>
</div>
<?php include __DIR__.'/footer.php'; ?>