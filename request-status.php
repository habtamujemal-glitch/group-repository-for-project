<?php
require 'includes/db.php'; require 'includes/functions.php'; require_login();
if(current_user()['role']!=='landlord'){ http_response_code(403); exit('Forbidden'); }
$id=(int)($_GET['id']??0); $status=$_GET['status']??'';
if(!in_array($status,['accepted','rejected'],true)) exit('Invalid status');
$s=$pdo->prepare("UPDATE rental_requests rr JOIN properties p ON rr.property_id=p.id SET rr.status=? WHERE rr.id=? AND p.landlord_id=? AND rr.status='pending'");
$s->execute([$status,$id,current_user()['id']]);
header('Location: dashboard.php'); exit;
