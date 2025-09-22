<?php
require __DIR__.'/config.php'; require_login();
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=strtolower(trim($_POST['friend_email']??''));
  if($email){
    $st=$pdo->prepare("SELECT id FROM users WHERE email=? LIMIT 1"); $st->execute([$email]); 
    if($row=$st->fetch()){
      $me=(int)$_SESSION['user_id']; $other=(int)$row['id'];
      if($me!==$other){ $a=min($me,$other); $b=max($me,$other);
        try{ $pdo->prepare("INSERT INTO connections(user_a,user_b) VALUES(?,?)")->execute([$a,$b]); }catch(Throwable $e){}
      }
    }
  }
}
header("Location: home.php");