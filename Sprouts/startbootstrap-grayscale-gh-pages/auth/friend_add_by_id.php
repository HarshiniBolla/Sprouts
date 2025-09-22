<?php
require __DIR__.'/config.php'; require_login();
$me=(int)$_SESSION['user_id']; $other=(int)($_POST['friend_id']??0);
if($other && $other!==$me){ $a=min($me,$other); $b=max($me,$other);
  try{ $pdo->prepare("INSERT INTO connections(user_a,user_b) VALUES(?,?)")->execute([$a,$b]); }catch(Throwable $e){}
}
header("Location: match.php");
