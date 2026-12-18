<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$pdo = getPDO();
$today = date('Y-m-d');
$mode = $_GET['mode'] ?? 'daily';
if (!in_array($mode, ['daily', 'monthly', 'individual'], true)) $mode = 'daily';

$defaultFrom = date('Y-m-01');
$defaultTo = date('Y-m-d');
$dateFrom = $_GET['date_from'] ?? ($mode === 'daily' ? $today : $defaultFrom);
$dateTo = $_GET['date_to'] ?? ($mode === 'daily' ? $today : $defaultTo);
$assistantId = (int)($_GET['assistant_id'] ?? 0);
$department = trim($_GET['department'] ?? '');
$status = $_GET['status'] ?? '';

$validDate = static function(string $value): bool {
    $d = DateTime::createFromFormat('!Y-m-d', $value);
    return $d && $d->format('Y-m-d') === $value;
};
$error = '';
$rows = [];
$summary = ['Present'=>0, 'Late'=>0, 'Absent'=>0, 'Incomplete'=>0, 'overtime_minutes'=>0];
$departments = $pdo->query("SELECT DISTINCT department FROM student_assistants WHERE department<>'' ORDER BY department")->fetchAll(PDO::FETCH_COLUMN);
$assistants = $pdo->query("SELECT assistant_id,student_number,first_name,last_name FROM student_assistants ORDER BY last_name,first_name")->fetchAll(PDO::FETCH_ASSOC);

if ($mode === 'daily') $dateTo = $dateFrom;
if (!$validDate($dateFrom) || !$validDate($dateTo) || $dateFrom > $dateTo || $dateTo > $today) {
    $error = 'Choose a valid date range. Reports cannot include future dates.';
}
if ($mode === 'individual' && $assistantId < 1) {
    $error = 'Choose a student assistant for the individual report.';
}
if ($status !== '' && !in_array($status, ['Present','Late','Absent','Incomplete'], true)) $status = '';

if ($error === '') {
    $where = ['ar.is_void=0', 'ar.attendance_date BETWEEN ? AND ?'];
    $params = [$dateFrom, $dateTo];
    if ($assistantId > 0) { $where[] = 'ar.assistant_id = ?'; $params[] = $assistantId; }
    if ($department !== '') { $where[] = 'sa.department = ?'; $params[] = $department; }
    if ($status !== '') { $where[] = 'ar.status = ?'; $params[] = $status; }
    $whereSql = implode(' AND ', $where);

    if ($mode === 'monthly') {
        $sql = "SELECT sa.assistant_id, sa.student_number, sa.first_name, sa.last_name, sa.department,
                       COUNT(*) AS total_records,
                       SUM(ar.status='Present') AS present_count,
                       SUM(ar.status='Late') AS late_count,
                       SUM(ar.status='Absent') AS absent_count,
                       SUM(ar.status='Incomplete') AS incomplete_count,
                       SUM(CASE WHEN ar.overtime_status='Approved' THEN ar.overtime_minutes ELSE 0 END) AS approved_overtime_minutes
                FROM attendance_records ar
                JOIN student_assistants sa ON sa.assistant_id=ar.assistant_id
                WHERE $whereSql
                GROUP BY sa.assistant_id, sa.student_number, sa.first_name, sa.last_name, sa.department
                ORDER BY sa.department, sa.last_name, sa.first_name";
    } else {
        $sql = "SELECT ar.attendance_id, ar.attendance_date, ar.time_in, ar.time_out, ar.status, ar.remarks,
                       ar.overtime_minutes, ar.overtime_status, ar.verification_method, ar.manual_reason,
                       CASE WHEN ar.time_in < s.scheduled_start_time THEN 1 ELSE 0 END AS early_in_flag,
                       CASE WHEN ar.time_out < s.scheduled_end_time THEN 1 ELSE 0 END AS early_out_flag,
                       sa.assistant_id, sa.student_number, sa.first_name, sa.last_name, sa.department,
                       s.day_of_week, s.scheduled_start_time, s.scheduled_end_time, s.grace_period,
                       CASE WHEN ar.time_in IS NOT NULL AND ar.time_out IS NOT NULL AND ar.time_out>=ar.time_in THEN TIMESTAMPDIFF(MINUTE,CONCAT(ar.attendance_date,' ',ar.time_in),CONCAT(ar.attendance_date,' ',ar.time_out)) ELSE 0 END AS worked_minutes
                FROM attendance_records ar
                JOIN student_assistants sa ON sa.assistant_id=ar.assistant_id
                JOIN schedules s ON s.schedule_id=ar.schedule_id
                WHERE $whereSql
                ORDER BY ar.attendance_date, sa.last_name, sa.first_name, s.scheduled_start_time";
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($mode !== 'monthly') {
        foreach ($rows as $row) {
            $summary[$row['status']]++;
            if (($row['overtime_status'] ?? '') === 'Approved') $summary['overtime_minutes'] += (int)$row['overtime_minutes'];
        }
    } else {
        foreach ($rows as $row) {
            foreach (['Present'=>'present_count','Late'=>'late_count','Absent'=>'absent_count','Incomplete'=>'incomplete_count'] as $key=>$field) $summary[$key] += (int)$row[$field];
            $summary['overtime_minutes'] += (int)$row['approved_overtime_minutes'];
        }
    }

    if (($_GET['export'] ?? '') === 'csv') {
        $filename = 'attendance-report-' . $mode . '-' . $dateFrom . '-to-' . $dateTo . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        if ($mode === 'monthly') {
            fputcsv($out, ['Student Number','Student Assistant','Department','Total Records','Present','Late','Absent','Incomplete','Approved Overtime (hours)']);
            foreach ($rows as $r) fputcsv($out, [$r['student_number'], $r['first_name'].' '.$r['last_name'], $r['department'], $r['total_records'], $r['present_count'], $r['late_count'], $r['absent_count'], $r['incomplete_count'], number_format(((int)$r['approved_overtime_minutes'])/60, 2, '.', '')]);
        } else {
            fputcsv($out, ['Date','Student Number','Student Assistant','Department','Day','Scheduled Start','Scheduled End','Time In','Time Out','Status','Worked Minutes','Verification','Early In','Early Out','Overtime Minutes','Overtime Approval','Admin Reason/Remarks']);
            foreach ($rows as $r) fputcsv($out, [$r['attendance_date'], $r['student_number'], $r['first_name'].' '.$r['last_name'], $r['department'], $r['day_of_week'], $r['scheduled_start_time'], $r['scheduled_end_time'], $r['time_in'], $r['time_out'], $r['status'], $r['worked_minutes'], $r['verification_method'], $r['early_in_flag'] ? 'Yes' : 'No', $r['early_out_flag'] ? 'Yes' : 'No', $r['overtime_minutes'], $r['overtime_status'], $r['manual_reason'] ?: $r['remarks']]);
        }
        fclose($out);
        exit;
    }
}

$reportTitle = ['daily'=>'Daily Attendance Report','monthly'=>'Monthly Attendance Summary','individual'=>'Individual Student Assistant Report'][$mode];
$query = $_GET;
unset($query['export']);
$csvQuery = http_build_query(array_merge($query, ['export'=>'csv']));
page_start('Attendance Reports');
?>
<link rel="stylesheet" href="<?=APP_BASE_URL?>/assets/css/phase5.css">
<style>
.report-toolbar{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin:16px 0}
.report-filters{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;align-items:end}
.report-filters label{display:block;font-weight:600;margin-bottom:5px}
.report-filters input,.report-filters select{width:100%;box-sizing:border-box}
.report-summary{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:10px;margin:18px 0}
.report-summary>div{background:#f4f6f9;border-radius:10px;padding:13px}
.report-summary span{display:block;color:#596579;font-size:.9rem}
.report-summary strong{display:block;font-size:1.5rem;margin-top:4px}
.report-meta{color:#596579;font-size:.92rem}
@media print{
 body{background:#fff!important}.wrap{max-width:none!important;margin:0!important;padding:0!important}
 header,.no-print,button{display:none!important}.card{box-shadow:none!important;border:0!important;padding:0!important}
 .report-summary>div{border:1px solid #bbb;background:#fff}
 table{font-size:10pt!important}thead{display:table-header-group}tr{break-inside:avoid}
}
</style>
<section class="card">
<div class="p4-head"><div><h1>Attendance Reports</h1><p class="muted">Generate printable and downloadable reports from saved attendance records.</p></div><a class="no-print" href="dashboard.php">Admin dashboard</a></div>
<?php if($error):?><div class="notice error"><?=e($error)?></div><?php endif;?>
<nav class="report-toolbar no-print">
<a class="button <?= $mode==='daily'?'':'secondary' ?>" href="?mode=daily">Daily Report</a>
<a class="button <?= $mode==='monthly'?'':'secondary' ?>" href="?mode=monthly">Monthly Summary</a>
<a class="button <?= $mode==='individual'?'':'secondary' ?>" href="?mode=individual">Individual Report</a>
</nav>
<form method="get" class="report-filters no-print">
<input type="hidden" name="mode" value="<?=e($mode)?>">
<div><label for="date_from"><?=$mode==='daily'?'Attendance date':'Date from'?></label><input id="date_from" type="date" name="date_from" max="<?=$today?>" value="<?=e($dateFrom)?>" required></div>
<?php if($mode!=='daily'):?><div><label for="date_to">Date to</label><input id="date_to" type="date" name="date_to" max="<?=$today?>" value="<?=e($dateTo)?>" required></div><?php endif;?>
<div><label for="assistant_id">Student assistant</label><select id="assistant_id" name="assistant_id"><option value="0">All assistants</option><?php foreach($assistants as $a):?><option value="<?=(int)$a['assistant_id']?>" <?= $assistantId===(int)$a['assistant_id']?'selected':''?>><?=e($a['student_number'].' — '.$a['first_name'].' '.$a['last_name'])?></option><?php endforeach;?></select></div>
<?php if($mode==='individual' && !$assistantId):?><div class="notice error">Select one assistant before generating this report.</div><?php endif;?>
<div><label for="department">Department</label><select id="department" name="department"><option value="">All departments</option><?php foreach($departments as $dep):?><option value="<?=e($dep)?>" <?= $department===$dep?'selected':''?>><?=e($dep)?></option><?php endforeach;?></select></div>
<div><label for="status">Attendance status</label><select id="status" name="status"><option value="">All statuses</option><?php foreach(['Present','Late','Absent','Incomplete'] as $st):?><option value="<?=$st?>" <?=$status===$st?'selected':''?>><?=$st?></option><?php endforeach;?></select></div>
<div><button type="submit">Generate report</button></div>
</form>
<?php if($error===''):?>
<div class="report-toolbar no-print"><a class="button secondary" href="?<?=e($csvQuery)?>">Export CSV</a><button type="button" onclick="window.print()">Print Report</button></div>
<div id="print-report">
<h2><?=e($reportTitle)?></h2>
<p class="report-meta">Coverage: <?=e(date('F j, Y',strtotime($dateFrom)))?><?= $dateFrom!==$dateTo?' to '.e(date('F j, Y',strtotime($dateTo))):''?> · Generated <?=e(date('F j, Y g:i A'))?> (Philippine Time)</p>
<div class="report-summary">
<div><span>Present</span><strong><?=number_format($summary['Present'])?></strong></div>
<div><span>Late</span><strong><?=number_format($summary['Late'])?></strong></div>
<div><span>Absent</span><strong><?=number_format($summary['Absent'])?></strong></div>
<div><span>Incomplete</span><strong><?=number_format($summary['Incomplete'])?></strong></div>
<div><span>Approved overtime</span><strong><?=number_format($summary['overtime_minutes']/60,2)?> hrs</strong></div>
</div>
<div class="table-wrap"><table class="table">
<thead>
<?php if($mode==='monthly'):?><tr><th>Student No.</th><th>Student Assistant</th><th>Department</th><th>Total</th><th>Present</th><th>Late</th><th>Absent</th><th>Incomplete</th><th>Approved OT (hrs)</th></tr>
<?php else:?><tr><th>Date</th><th>Student No.</th><th>Student Assistant</th><th>Department</th><th>Schedule</th><th>Time In</th><th>Time Out</th><th>Status</th><th>Worked Duration</th><th>Early In / Out</th><th>Verification</th><th>Overtime</th><th>Admin Note</th></tr><?php endif;?>
</thead><tbody>
<?php foreach($rows as $r):?>
<?php if($mode==='monthly'):?><tr><td><?=e($r['student_number'])?></td><td><?=e($r['first_name'].' '.$r['last_name'])?></td><td><?=e($r['department'])?></td><td><?=(int)$r['total_records']?></td><td><?=(int)$r['present_count']?></td><td><?=(int)$r['late_count']?></td><td><?=(int)$r['absent_count']?></td><td><?=(int)$r['incomplete_count']?></td><td><?=number_format(((int)$r['approved_overtime_minutes'])/60,2)?></td></tr>
<?php else:?><tr><td><?=e(date('M j, Y',strtotime($r['attendance_date'])))?></td><td><?=e($r['student_number'])?></td><td><?=e($r['first_name'].' '.$r['last_name'])?></td><td><?=e($r['department'])?></td><td><?=e($r['day_of_week'].' '.date('g:i A',strtotime($r['scheduled_start_time'])).'–'.date('g:i A',strtotime($r['scheduled_end_time'])))?></td><td><?=e($r['time_in']?date('g:i A',strtotime($r['time_in'])):'—')?></td><td><?=e($r['time_out']?date('g:i A',strtotime($r['time_out'])):'—')?></td><td><?=e($r['status'])?></td><td><?=e(intdiv((int)$r['worked_minutes'],60).'h '.((int)$r['worked_minutes']%60).'m')?></td><td><?=($r['time_in'] && $r['time_in']<$r['scheduled_start_time']?'Early In':'')?><?=($r['time_out'] && $r['time_out']<$r['scheduled_end_time']?' · Early Out — review':'')?></td><td><?=e($r['verification_method'])?></td><td><?=(int)$r['overtime_minutes']?> min (<?=e($r['overtime_status'])?>)</td><td><?=e($r['manual_reason'] ?: ($r['remarks'] ?: '—'))?></td></tr><?php endif;?>
<?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="<?=$mode==='monthly'?9:13?>">No saved attendance records match the selected filters.</td></tr><?php endif;?>
</tbody></table></div>
<?php if($mode!=='monthly' && $rows):?><p class="report-meta">Administrator corrections are identified by Admin verification. Detailed correction reasons remain available in Attendance and the audit history.</p><?php endif;?>
<p class="report-meta">Prepared by: ________________________________ &nbsp;&nbsp; Reviewed by: ________________________________</p>
</div>
<?php endif;?>
</section>
<?php page_end(); ?>
