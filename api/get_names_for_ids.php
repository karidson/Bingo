<?php
require_once 'helpers.php';
header('Content-Type: application/json');
$ids=json_decode($_GET['ids'],true);
if(!is_array($ids)){ echo json_encode([]); exit; }
$in=implode(',',array_map('intval',$ids));
$pdo=db();
$stmt=$pdo->query("SELECT id,nome FROM names WHERE id IN ($in)");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>