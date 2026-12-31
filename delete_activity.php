<?php
require 'config/db.php'; require 'includes/functions.php'; verify_csrf();
$id=(int)($_POST['id']??0);$stmt=$conn->prepare("DELETE FROM activities WHERE id=?");$stmt->bind_param('i',$id);$stmt->execute();
flash('Activity deleted.');redirect_to();
