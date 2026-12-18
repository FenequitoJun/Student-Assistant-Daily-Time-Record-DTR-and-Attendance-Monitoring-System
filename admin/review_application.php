<?php
require_once __DIR__.'/../includes/bootstrap.php';require_admin();$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);if(!$id){http_response_code(400);exit('Invalid application ID.');}
$pdo=getPDO();$q=$pdo->prepare('SELECT a.*,u.username FROM registration_applications a JOIN users u ON u.user_id=a.user_id WHERE a.application_id=?');$q->execute([$id]);$a=$q->fetch();if(!$a){http_response_code(404);exit('Application not found.');}
$q=$pdo->prepare('SELECT document_id,document_type,original_filename,file_size FROM application_documents WHERE application_id=?');$q->execute([$id]);$docs=$q->fetchAll();
page_start('Review Application');?>
<section class="card"><h1>Review Application #<?=(int)$id?></h1>
<p><b>Applicant:</b> <?=e($a['first_name'].' '.$a['last_name'])?></p><p><b>Username:</b> <?=e($a['username'])?></p><p><b>Student number:</b> <?=e($a['student_number'])?></p><p><b>Email:</b> <?=e($a['email'])?></p><p><b>Department:</b> <?=e($a['department'])?></p><p><b>Status:</b> <?=e($a['status'])?></p>
<h2>Documents</h2><ul><?php foreach($docs as $d):?><li><?=e($d['document_type'])?> — <?=e($d['original_filename'])?> (<?=number_format($d['file_size']/1024,1)?> KB) <a target="_blank" rel="noopener" href="view_document.php?id=<?=(int)$d['document_id']?>">View</a></li><?php endforeach;?></ul>
<?php if($a['status']==='Pending'):?><form method="post" action="process_application.php"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="application_id" value="<?=(int)$id?>"><button name="decision" value="approve">Approve</button><label>Rejection reason (required to reject)</label><textarea name="rejection_reason" rows="3"></textarea><button class="danger" name="decision" value="reject">Reject</button></form><?php else:?><div class="notice">Already reviewed.</div><?php endif;?>
<p><a href="applications.php">Back to applications</a></p></section><?php page_end();?>
