<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();
$pdo=getPDO(); $today=new DateTimeImmutable('today',new DateTimeZone('Asia/Manila'));
$period=$_GET['period']??'month';
if(!in_array($period,['day','week','month','year'],true))$period='month';
$selected=trim($_GET['date']??$today->format('Y-m-d'));
$d=DateTimeImmutable::createFromFormat('!Y-m-d',$selected,new DateTimeZone('Asia/Manila'));
if(!$d || $d->format('Y-m-d')!==$selected || $d>$today){$d=$today;$selected=$today->format('Y-m-d');}
switch($period){
 case 'day': $from=$d; $to=$d; $label='Daily'; break;
 case 'week': $from=$d->modify('monday this week'); $to=$from->modify('+6 days'); $label='Weekly'; break;
 case 'year': $from=$d->setDate((int)$d->format('Y'),1,1); $to=$d->setDate((int)$d->format('Y'),12,31); $label='Yearly'; break;
 default: $from=$d->modify('first day of this month'); $to=$d->modify('last day of this month'); $label='Monthly';
}
if($to>$today)$to=$today;
$assistant=(int)($_GET['assistant_id']??0);
$assistants=$pdo->query("SELECT assistant_id,student_number,first_name,last_name,department FROM student_assistants ORDER BY last_name,first_name")->fetchAll();
$where="ar.is_void=0 AND ar.attendance_date BETWEEN ? AND ?";$params=[$from->format('Y-m-d'),$to->format('Y-m-d')];
if($assistant){$where.=" AND ar.assistant_id=?";$params[]=$assistant;}
$sql="SELECT sa.assistant_id,sa.student_number,sa.first_name,sa.last_name,sa.department,
 COUNT(*) records_count,
 SUM(ar.status='Present') present_count,SUM(ar.status='Late') late_count,SUM(ar.status='Absent') absent_count,SUM(ar.status='Incomplete') incomplete_count,
 SUM(CASE WHEN ar.time_in IS NOT NULL AND ar.time_out IS NOT NULL AND ar.time_out>=ar.time_in THEN TIMESTAMPDIFF(MINUTE,CONCAT(ar.attendance_date,' ',ar.time_in),CONCAT(ar.attendance_date,' ',ar.time_out)) ELSE 0 END) worked_minutes,
 SUM(CASE WHEN ar.overtime_status='Approved' THEN ar.overtime_minutes ELSE 0 END) approved_ot
 FROM attendance_records ar JOIN student_assistants sa ON sa.assistant_id=ar.assistant_id
 WHERE $where GROUP BY sa.assistant_id,sa.student_number,sa.first_name,sa.last_name,sa.department ORDER BY sa.department,sa.last_name,sa.first_name";
$q=$pdo->prepare($sql);$q->execute($params);$rows=$q->fetchAll();
$total=['worked'=>0,'ot'=>0,'present'=>0,'late'=>0,'absent'=>0,'incomplete'=>0];
foreach($rows as $r){$total['worked']+=(int)$r['worked_minutes'];$total['ot']+=(int)$r['approved_ot'];foreach(['present','late','absent','incomplete'] as $k)$total[$k]+=(int)$r[$k.'_count'];}
$fmt=static fn($m)=>sprintf('%d h %02d m',intdiv((int)$m,60),(int)$m%60);
page_start('Working Hours');?><link rel="stylesheet" href="<?=APP_BASE_URL?>/assets/css/phase5.css"><section class="card">
<div class="p4-head"><div><h1>Working Hours Summary</h1><p class="muted">Actual recorded time from clock-in to clock-out · Philippine Time (Asia/Manila).</p></div><a href="dashboard.php">Admin dashboard</a></div>
<form method="get" class="p4-inline"><label>Period</label><select name="period"><?php foreach(['day'=>'Day','week'=>'Week','month'=>'Month','year'=>'Year'] as $k=>$v):?><option value="<?=$k?>" <?=$period===$k?'selected':''?>><?=$v?></option><?php endforeach;?></select><label>Reference date</label><input type="date" name="date" value="<?=e($selected)?>" max="<?=$today->format('Y-m-d')?>"><label>Assistant</label><select name="assistant_id"><option value="0">All assistants</option><?php foreach($assistants as $a):?><option value="<?=$a['assistant_id']?>" <?=$assistant===(int)$a['assistant_id']?'selected':''?>><?=e($a['student_number'].' — '.$a['first_name'].' '.$a['last_name'])?></option><?php endforeach;?></select><button>Apply</button></form>
<p class="muted"><?=$label?> coverage: <?=e($from->format('M j, Y'))?> – <?=e($to->format('M j, Y'))?></p>
<div class="p5-stats"><div><span>Total Hours Worked</span><strong><?=e($fmt($total['worked']))?></strong></div><div><span>Approved Overtime</span><strong><?=e($fmt($total['ot']))?></strong></div><div><span>Present</span><strong><?=$total['present']?></strong></div><div><span>Late</span><strong><?=$total['late']?></strong></div><div><span>Absent</span><strong><?=$total['absent']?></strong></div><div><span>Incomplete</span><strong><?=$total['incomplete']?></strong></div></div>
<div class="table-wrap"><table class="table"><thead><tr><th>Student No.</th><th>Student Assistant</th><th>Department</th><th>Present</th><th>Late</th><th>Absent</th><th>Incomplete</th><th>Total Worked</th><th>Approved OT</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><?=e($r['student_number'])?></td><td><?=e($r['first_name'].' '.$r['last_name'])?></td><td><?=e($r['department'])?></td><td><?=$r['present_count']?></td><td><?=$r['late_count']?></td><td><?=$r['absent_count']?></td><td><?=$r['incomplete_count']?></td><td><strong><?=e($fmt($r['worked_minutes']))?></strong></td><td><?=e($fmt($r['approved_ot']))?></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="9">No completed attendance records in this period.</td></tr><?php endif;?></tbody></table></div>
<div class="notice">Working Hours are summed only for records with both time-in and time-out. Approved overtime is shown separately and is not added a second time to total worked hours. Incomplete records do not contribute hours.</div>
</section><?php page_end();?>
