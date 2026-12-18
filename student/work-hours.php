<?php
require_once __DIR__ . '/../includes/bootstrap.php';require_login();
if(($_SESSION['role']??'')!=='student_assistant'){http_response_code(403);exit('Access denied.');}
$pdo=getPDO();$aid=(int)$_SESSION['assistant_id'];$today=new DateTimeImmutable('today',new DateTimeZone('Asia/Manila'));
$period=$_GET['period']??'month';if(!in_array($period,['day','week','month','year'],true))$period='month';
$selected=$_GET['date']??$today->format('Y-m-d');$d=DateTimeImmutable::createFromFormat('!Y-m-d',$selected,new DateTimeZone('Asia/Manila'));
if(!$d||$d->format('Y-m-d')!==$selected||$d>$today){$d=$today;$selected=$today->format('Y-m-d');}
switch($period){case'day':$from=$d;$to=$d;break;case'week':$from=$d->modify('monday this week');$to=$from->modify('+6 days');break;case'year':$from=$d->setDate((int)$d->format('Y'),1,1);$to=$d->setDate((int)$d->format('Y'),12,31);break;default:$from=$d->modify('first day of this month');$to=$d->modify('last day of this month');}
if($to>$today)$to=$today;
$q=$pdo->prepare("SELECT COUNT(*) records_count,SUM(status='Present') present_count,SUM(status='Late') late_count,SUM(status='Absent') absent_count,SUM(status='Incomplete') incomplete_count,
SUM(CASE WHEN time_in IS NOT NULL AND time_out IS NOT NULL AND time_out>=time_in THEN TIMESTAMPDIFF(MINUTE,CONCAT(attendance_date,' ',time_in),CONCAT(attendance_date,' ',time_out)) ELSE 0 END) worked_minutes,
SUM(CASE WHEN overtime_status='Approved' THEN overtime_minutes ELSE 0 END) approved_ot
FROM attendance_records WHERE assistant_id=? AND is_void=0 AND attendance_date BETWEEN ? AND ?");
$q->execute([$aid,$from->format('Y-m-d'),$to->format('Y-m-d')]);$r=$q->fetch()?:[];
$fmt=static fn($m)=>sprintf('%d h %02d m',intdiv((int)$m,60),(int)$m%60);
page_start('My Working Hours');?><link rel="stylesheet" href="<?=APP_BASE_URL?>/assets/css/phase5.css"><section class="card"><div class="p4-head"><div><h1>My Working Hours</h1><p class="muted">Your recorded work duration · Philippine Time (Asia/Manila).</p></div><a href="dashboard.php">Dashboard</a></div>
<form method="get" class="p4-inline"><label>Period</label><select name="period"><?php foreach(['day'=>'Day','week'=>'Week','month'=>'Month','year'=>'Year'] as $k=>$v):?><option value="<?=$k?>" <?=$period===$k?'selected':''?>><?=$v?></option><?php endforeach;?></select><label>Reference date</label><input type="date" name="date" value="<?=e($selected)?>" max="<?=$today->format('Y-m-d')?>"><button>Apply</button></form>
<p class="muted">Coverage: <?=e($from->format('M j, Y'))?> – <?=e($to->format('M j, Y'))?></p>
<div class="p5-stats"><div><span>Total Hours Worked</span><strong><?=e($fmt($r['worked_minutes']??0))?></strong></div><div><span>Approved Overtime</span><strong><?=e($fmt($r['approved_ot']??0))?></strong></div><div><span>Present</span><strong><?=(int)($r['present_count']??0)?></strong></div><div><span>Late</span><strong><?=(int)($r['late_count']??0)?></strong></div><div><span>Absent</span><strong><?=(int)($r['absent_count']??0)?></strong></div><div><span>Incomplete</span><strong><?=(int)($r['incomplete_count']??0)?></strong></div></div>
<div class="notice">Only completed time-in/time-out pairs count as worked hours. Approved overtime is displayed separately. Incomplete records are excluded until corrected.</div></section><?php page_end();?>
