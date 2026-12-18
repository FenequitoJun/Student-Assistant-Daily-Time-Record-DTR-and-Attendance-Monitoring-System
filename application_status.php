<?php
require_once __DIR__.'/includes/bootstrap.php';require_login();
if(($_SESSION['role']??'')!=='student_assistant'){header('Location: '.APP_BASE_URL.'/admin/dashboard.php');exit;}
$q=getPDO()->prepare('SELECT * FROM registration_applications WHERE user_id=? ORDER BY submitted_at DESC LIMIT 1');$q->execute([$_SESSION['user_id']]);$a=$q->fetch();
page_start('Application Status');?>
<section class="card"><h1>Application Status</h1><p>Welcome, <?=e($_SESSION['username'])?>.</p>
<?php if(!$a):?><div class="notice">No application found.</div><?php else:?>
<div class="notice <?=$a['status']==='Approved'?'success':($a['status']==='Rejected'?'error':'')?>"><strong>Status: <?=e($a['status'])?></strong>
<?php if($a['status']==='Pending'):?><p>Waiting for administrator review. Attendance features are unavailable until approval.</p><?php elseif($a['status']==='Rejected'):?><p>Reason: <?=e($a['rejection_reason']?:'Contact the administrator.')?></p><?php else:?><p>Approved. Your student account is active. Attendance pages will be added in a later phase.</p><?php endif;?></div>
<p><b>Application #:</b> <?= (int)$a['application_id']?></p><p><b>Name:</b> <?=e($a['first_name'].' '.$a['last_name'])?></p><p><b>Student number:</b> <?=e($a['student_number'])?></p><?php endif;?>
<p><a href="logout.php">Log out</a></p></section><?php page_end();?>
