<?php
require 'config/db.php';require 'includes/functions.php';
$month=$_GET['month']??date('Y-m');if(!preg_match('/^\d{4}-\d{2}$/',$month))$month=date('Y-m');
$start=$month.'-01';$days=(int)date('t',strtotime($start));$end=date('Y-m-t',strtotime($start));
$stmt=$conn->prepare("SELECT COUNT(*) total, SUM(is_completed=1) completed FROM activity_logs WHERE activity_date BETWEEN ? AND ?");
$stmt->bind_param('ss',$start,$end);$stmt->execute();$summary=$stmt->get_result()->fetch_assoc();
$total=(int)$summary['total'];$completed=(int)$summary['completed'];$percent=$total?round($completed/$total*100):0;
$stmt=$conn->prepare("SELECT activity_date,COUNT(*) total,SUM(is_completed=1) completed FROM activity_logs WHERE activity_date BETWEEN ? AND ? GROUP BY activity_date ORDER BY activity_date");
$stmt->bind_param('ss',$start,$end);$stmt->execute();$rows=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);$byDate=[];foreach($rows as $r)$byDate[$r['activity_date']]=$r;
$pageTitle='Monthly report';require 'includes/header.php';
?>
<section class="panel"><div class="section-title"><div><h2>Monthly performance</h2><p>Activity completion history</p></div><form method="get"><input type="month" name="month" value="<?= h($month) ?>"><button class="btn btn-light">View</button></form></div>
<div class="stats report-stats"><div><span>Logged tasks</span><b><?= $total ?></b></div><div class="stat-done"><span>Completed</span><b><?= $completed ?></b></div><div><span>Completion rate</span><b><?= $percent ?>%</b></div></div>
<div class="calendar"><?php for($i=1;$i<=$days;$i++):$d=$month.'-'.str_pad((string)$i,2,'0',STR_PAD_LEFT);$r=$byDate[$d]??null;$p=$r&&$r['total']?round($r['completed']/$r['total']*100):0; ?><div class="calendar-day <?= $r?'has-data':'' ?>"><span><?= $i ?></span><?php if($r): ?><b><?= $p ?>%</b><small><?= (int)$r['completed'] ?>/<?= (int)$r['total'] ?></small><?php else: ?><small>—</small><?php endif; ?></div><?php endfor; ?></div>
<p class="muted report-note">Monthly figures are based on completion records saved on each date.</p></section>
<?php require 'includes/footer.php'; ?>
