<?php
require 'config/db.php';require 'includes/functions.php';
$start=date('Y-m-d',strtotime('monday this week'));$end=date('Y-m-d',strtotime('sunday this week'));
$stmt=$conn->prepare("SELECT d.day_date,COUNT(a.id) total,SUM(CASE WHEN COALESCE(l.is_completed,0)=1 THEN 1 ELSE 0 END) completed
 FROM (SELECT DATE_ADD(?, INTERVAL n DAY) day_date FROM (SELECT 0 n UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days) d
 CROSS JOIN activities a
 LEFT JOIN activity_logs l ON l.activity_id=a.id AND l.activity_date=d.day_date
 WHERE a.status='Active' GROUP BY d.day_date ORDER BY d.day_date");
$stmt->bind_param('s',$start);$stmt->execute();$rows=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$pageTitle='Weekly report';require 'includes/header.php';
?>
<section class="panel"><div class="section-title"><div><h2>This week's consistency</h2><p><?= date('M j',strtotime($start)) ?> – <?= date('M j, Y',strtotime($end)) ?></p></div></div>
<div class="report-grid"><?php foreach($rows as $r):$t=(int)$r['total'];$c=(int)$r['completed'];$p=$t?round($c/$t*100):0; ?><div class="day-card"><b><?= date('D',strtotime($r['day_date'])) ?></b><strong><?= $p ?>%</strong><span><?= $c ?> / <?= $t ?> completed</span><div class="track small"><div class="fill" style="width:<?= $p ?>%"></div></div></div><?php endforeach; ?></div>
<p class="muted report-note">A day is counted against your currently active activities. Past activity edits can affect historical totals.</p></section>
<?php require 'includes/footer.php'; ?>
