<?php
require 'config/db.php';
require 'includes/functions.php';
$date = date('Y-m-d');
$stmt = $conn->prepare("SELECT a.*, COALESCE(l.is_completed,0) AS is_completed
 FROM activities a LEFT JOIN activity_logs l ON l.activity_id=a.id AND l.activity_date=?
 WHERE a.status='Active' ORDER BY a.activity_time IS NULL, a.activity_time, a.id");
$stmt->bind_param('s',$date); $stmt->execute(); $activities=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$total=count($activities); $completed=count(array_filter($activities,fn($a)=>(int)$a['is_completed']===1));
$pending=$total-$completed; $percent=$total ? (int)round($completed/$total*100) : 0;
$status=$_GET['status']??'all'; $category=$_GET['category']??'All';
$pageTitle='Your daily overview'; require 'includes/header.php';
?>
<section class="progress-card">
 <div class="progress-head"><div><h2>Daily progress</h2><p>Small steps add up. Keep going.</p></div><strong class="percent"><?= $percent ?>%</strong></div>
 <div class="track"><div class="fill" style="width:<?= $percent ?>%"></div></div>
 <div class="stats"><div><span>Total activities</span><b><?= $total ?></b></div><div class="stat-done"><span>Completed</span><b><?= $completed ?></b></div><div class="stat-pending"><span>Pending</span><b><?= $pending ?></b></div></div>
</section>
<section class="panel" id="activity-form"><div class="section-title"><div><h2>Add an activity</h2><p>Plan what you want to accomplish today.</p></div></div>
<form action="save_activity.php" method="post" class="activity-form">
<input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
<label class="wide">Activity title *<input name="activity_name" maxlength="150" required placeholder="e.g. Practice Java for one hour"></label>
<label>Time<input type="time" name="activity_time"></label>
<label>Category<select name="category"><?php foreach(['Work','Health','Study','Personal','Other'] as $v): ?><option><?= $v ?></option><?php endforeach; ?></select></label>
<label>Priority<select name="priority"><option>Medium</option><option>High</option><option>Low</option></select></label>
<div class="form-actions"><button class="btn btn-primary">Add activity</button></div>
</form></section>
<section class="list-head"><div class="tabs">
<?php foreach(['all'=>'All','pending'=>'Pending','completed'=>'Completed'] as $key=>$label): ?><a class="<?= $status===$key?'active':'' ?>" href="?status=<?= $key ?>&category=<?= urlencode($category) ?>"><?= $label ?></a><?php endforeach; ?>
</div><form method="get"><input type="hidden" name="status" value="<?= h($status) ?>"><select name="category" onchange="this.form.submit()"><option value="All">All categories</option><?php foreach(['Work','Health','Study','Personal','Other'] as $v): ?><option <?= $category===$v?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select></form></section>
<section class="activity-list">
<?php $shown=0; foreach($activities as $a): if($status==='pending' && $a['is_completed']) continue; if($status==='completed' && !$a['is_completed']) continue; if($category!=='All' && $category!==$a['category']) continue; $shown++; ?>
<article class="activity <?= $a['is_completed']?'is-done':'' ?>">
 <form action="toggle_activity.php" method="post"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$a['id'] ?>"><input type="hidden" name="completed" value="<?= $a['is_completed']?0:1 ?>"><button class="check" aria-label="Toggle completed"><?= $a['is_completed']?'✓':'' ?></button></form>
 <div class="activity-info"><h3><?= h($a['activity_name']) ?></h3><div class="chips"><?php if($a['activity_time']): ?><span class="chip time"><?= date('g:i A',strtotime($a['activity_time'])) ?></span><?php endif; ?><span class="chip cat-<?= strtolower($a['category']) ?>"><?= h($a['category']) ?></span><span class="chip pri-<?= strtolower($a['priority']) ?>"><?= h($a['priority']) ?> priority</span></div></div>
 <div class="actions"><a href="edit_activity.php?id=<?= (int)$a['id'] ?>">Edit</a><form action="delete_activity.php" method="post" onsubmit="return confirm('Delete this activity?')"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$a['id'] ?>"><button class="link-danger">Delete</button></form></div>
</article>
<?php endforeach; if(!$shown): ?><div class="empty"><h3>No activities found</h3><p>Add an activity or change the filters.</p></div><?php endif; ?>
</section>
<?php require 'includes/footer.php'; ?>
