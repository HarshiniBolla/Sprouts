<?php
require __DIR__.'/config.php'; require __DIR__.'/csrf.php';
$errors=[];

if($_SERVER['REQUEST_METHOD']==='POST'){
  if(!csrf_check($_POST['csrf']??'')) $errors[]='Invalid request.';
  $name=trim($_POST['name']??'');
  $email=strtolower(trim($_POST['email']??''));
  $pass=$_POST['password']??'';
  $confirm=$_POST['confirm_password']??'';

  if($name==='') $errors[]='Name is required.';
  if(!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]='Please enter a valid email address.';
  // Password: 8+ chars, at least 1 letter & 1 digit
  if(strlen($pass)<8 || !preg_match('/[A-Za-z]/',$pass) || !preg_match('/\d/',$pass)){
    $errors[]='Password must be at least 8 characters and include a letter and a number.';
  }
  if($pass!==$confirm) $errors[]='Passwords do not match.';

  if(!$errors){
    $st=$pdo->prepare('SELECT id FROM users WHERE email=? LIMIT 1');
    $st->execute([$email]);
    if($st->fetch()) $errors[]='That email is already registered.';
  }
  if(!$errors){
    $hash=password_hash($pass,PASSWORD_DEFAULT);
    $pdo->prepare('INSERT INTO users(name,email,password_hash) VALUES(?,?,?)')->execute([$name,$email,$hash]);
    $_SESSION['user_id']=$pdo->lastInsertId(); $_SESSION['user_name']=$name;
    header('Location: home.php'); exit;
  }
}
include __DIR__.'/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <h1 class="h4 mb-4">Create your account</h1>
    <?php if($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $e):?><li><?=htmlspecialchars($e)?></li><?php endforeach;?></ul></div><?php endif; ?>
    <form method="post" novalidate>
      <input type="hidden" name="csrf" value="<?=htmlspecialchars(csrf_token())?>">
      <div class="mb-3">
        <label class="form-label">Name</label>
        <input class="form-control" name="name" required value="<?=htmlspecialchars($_POST['name']??'')?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" name="email" required
               pattern="^[^\s@]+@[^\s@]+\.[^\s@]+$"
               value="<?=htmlspecialchars($_POST['email']??'')?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input class="form-control" type="password" name="password" required
               minlength="8" pattern="^(?=.*[A-Za-z])(?=.*\d).{8,}$"
               title="Min 8 characters, include a letter and a number">
      </div>
      <div class="mb-4">
        <label class="form-label">Confirm Password</label>
        <input class="form-control" type="password" name="confirm_password" required>
      </div>
      <button class="btn btn-success w-100">Register</button>
      <p class="mt-3">Already have an account? <a href="login.php">Log in</a>.</p>
    </form>
  </div>
</div>
<?php include __DIR__.'/footer.php'; ?>