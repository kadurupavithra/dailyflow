<?php
require 'config/db.php'; require 'includes/functions.php'; verify_csrf();
$name=trim($_POST['activity_name']??''); $time=$_POST['activity_time']?:null;
$category=$_POST['category']??'Other'; $priority=$_POST['priority']??'Medium';
if($name===''){flash('Activity title is required.');redirect_to();}
if(!in_array($category,['Work','Health','Study','Personal','Other'],true) || !in_array($priority,['High','Medium','Low'],true)){http_response_code(400);exit('Invalid category or priority.');}
$stmt=$conn->prepare("INSERT INTO activities (activity_name,activity_time,category,priority) VALUES (?,?,?,?)");
$stmt->bind_param('ssss',$name,$time,$category,$priority);$stmt->execute();
flash('Activity added successfully.');redirect_to();
