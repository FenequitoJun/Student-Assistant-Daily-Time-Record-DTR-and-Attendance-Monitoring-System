<?php
require_once __DIR__.'/../includes/bootstrap.php';require_admin();$pdo=getPDO();$filter=$_GET['status']??'Pending';$allowed=['Pending','Approved','Rejected','All'];if(!in_array($filter,$allowed,true))$filter='Pending';
$sql='SELECT a.application_id,a.student_number,a.first_name,a.last_name,a.department,a.status,a.submitted_at,u.username FROM registration_applications a JOIN users u ON u.user_id=a.user_id';if($filter!=='All')$sql.=' WHERE a.status=?';$sql.=' ORDER BY a.submitted_at DESC';$q=$pdo->prepare($sql);$q->execute($filter==='All'?[]:[$filter]);$rows=$q->fetchAll();
page_start('Applications');?>
<section class="card"><h1>Registration Applications</h1><p><a href="?status=Pending">Pending</a> · <a href="?status=Approved">Approved</a> · <a href="?status=Rejected">Rejected</a> · <a href="?status=All">All</a></p>
<table class="table"><tr><th>ID / Username</th><th>Student</th><th>Department</th><th>Status</th><th>Submitted</th><th></th></tr>
<?php foreach($rows as $r):?><tr><td>#<?=(int)$r['application_id']?><br><?=e($r['username'])?></td><td><?=e($r['first_name'].' '.$r['last_name'])?><br><?=e($r['student_number'])?></td><td><?=e($r['department'])?></td><td><?=e($r['status'])?></td><td><?=e($r['submitted_at'])?></td><td><a href="review_application.php?id=<?=(int)$r['application_id']?>">Review</a></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="6">No applications found.</td></tr><?php endif;?></table><p><a href="dashboard.php">Dashboard</a></p></section><?php page_end();?>
