<?php
require_once __DIR__.'/../includes/bootstrap.php';$pdo=getPDO();$count=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
if($count){page_start('Admin Setup');echo '<section class="card"><h1>Administrator already exists</h1><a href="login.php">Go to login</a></section>';page_end();exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$un=trim($_POST['username']??'');$pw=$_POST['password']??'';
 if(!preg_match('/^[A-Za-z0-9_.-]{4,50}$/',$un))$error='Username must be 4–50 permitted characters.';
 elseif(strlen($pw)<12)$error='Password must be at least 12 characters.';
 else{$q=$pdo->prepare("INSERT INTO users(username,password_hash,role,account_status) VALUES(?,?,'admin','approved')");$q->execute([$un,password_hash($pw,PASSWORD_DEFAULT)]);$uid=(int)$pdo->lastInsertId();log_action($pdo,$uid,'Created initial administrator account');header('Location: login.php?created=1');exit;}}
page_start('Create Administrator');?>
<section class="card"><h1>Create First Administrator</h1><p class="muted">One-time setup. This page locks after the first administrator is created.</p><?php if($error):?><div class="notice error"><?=e($error)?></div><?php endif;?>
<form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><label>Admin username</label><input name="username" required minlength="4"><label>Password (12+ characters)</label><input type="password" name="password" required minlength="12"><button>Create Administrator</button></form></section><?php page_end();?>
