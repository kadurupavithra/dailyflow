<?php
require 'config/db.php'; require 'includes/functions.php';
$id=(int)($_GET['id']??0);$stmt=$conn->prepare("SELECT * FROM activities WHERE id=?");$stmt->bind_param('i',$id);$stmt->execute();$activity=$stmt->get_result()->fetch_assoc();
if(!$activity){http_response_code(404);exit('Activity not found.');}
$pageTitle='Edit activity';require 'includes/header.php';
?>
<section class="panel"><form action="update_activity.php" method="post" class="activity-form">
<input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $id ?>">
<label class="wide">Activity title *<input name="activity_name" required maxlength="150" value="<?= h($activity['activity_name']) ?>"></label>
<label>Time<input type="time" name="activity_time" value="<?= h($activity['activity_time']) ?>"></label>
<label>Category<select name="category"><?php foreach(['Work','Health','Study','Personal','Other'] as $v): ?><option <?= $activity['category']===$v?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select></label>
<label>Priority<select name="priority"><?php foreach(['High','Medium','Low'] as $v): ?><option <?= $activity['priority']===$v?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select></label>
<div class="form-actions"><a class="btn btn-light" href="index.php">Cancel</a><button class="btn btn-primary">Save changes</button></div>
</form></section>
<?php require 'includes/footer.php'; ?>
