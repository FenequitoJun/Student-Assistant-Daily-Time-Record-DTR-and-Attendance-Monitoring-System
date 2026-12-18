<?php
require_once __DIR__.'/../includes/bootstrap.php';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$q=getPDO()->prepare("SELECT user_id,username,password_hash FROM users WHERE username=? AND role='admin' AND account_status='approved' LIMIT 1");$q->execute([trim($_POST['username']??'')]);$u=$q->fetch();
 if($u&&password_verify($_POST['password']??'',$u['password_hash'])){session_regenerate_id(true);$_SESSION['user_id']=(int)$u['user_id'];$_SESSION['username']=$u['username'];$_SESSION['role']='admin';$_SESSION['account_status']='approved';log_action(getPDO(),(int)$u['user_id'],'Administrator logged in');header('Location: dashboard.php');exit;}$error='Invalid administrator credentials.';}
page_start('Admin Sign In');?>
<section class="card"><h1>Admin Sign In</h1><?php if(isset($_GET['created'])):?><div class="notice success">Admin created. Log in.</div><?php endif;?><?php if($error):?><div class="notice error"><?=e($error)?></div><?php endif;?>
<form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><label>Username</label><input name="username" required><label>Password</label><input type="password" name="password" required><button>Log In</button></form></section><?php page_end();?>
