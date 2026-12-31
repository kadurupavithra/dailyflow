<?php
require 'config/db.php'; require 'includes/functions.php'; verify_csrf();
$id=(int)($_POST['id']??0);$name=trim($_POST['activity_name']??'');$time=$_POST['activity_time']?:null;$category=$_POST['category']??'Other';$priority=$_POST['priority']??'Medium';
if(!$id||!$name||!in_array($category,['Work','Health','Study','Personal','Other'],true)||!in_array($priority,['High','Medium','Low'],true)){flash('Please check the activity details.');redirect_to();}
$stmt=$conn->prepare("UPDATE activities SET activity_name=?,activity_time=?,category=?,priority=? WHERE id=?");$stmt->bind_param('ssssi',$name,$time,$category,$priority,$id);$stmt->execute();
flash('Activity updated successfully.');redirect_to();
