<?php
require 'config/db.php'; require 'includes/functions.php'; verify_csrf();
$id=(int)($_POST['id']??0);$completed=(int)($_POST['completed']??0);
if($id>0 && in_array($completed,[0,1],true)){log_for_today($conn,$id,$completed);}
redirect_to();
