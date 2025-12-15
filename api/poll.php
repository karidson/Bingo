<?php
require_once 'helpers.php';
header('Content-Type: application/json');
$token=$_GET['token']??'';
$pdo=db();

$stmt=$pdo->query('SELECT d.name_id, n.nome FROM draws d JOIN names n ON d.name_id=n.id ORDER BY d.drawn_at');
$drawn=$stmt->fetchAll(PDO::FETCH_ASSOC);
$drawnIds=array_column($drawn,'name_id');

$stmt2=$pdo->prepare('SELECT items FROM cards WHERE token=? LIMIT 1');
$stmt2->execute([$token]);
$row=$stmt2->fetch(PDO::FETCH_ASSOC);
$items=$row?json_decode($row['items'],true):[];

echo json_encode(['drawn'=>$drawn,'drawnIds'=>$drawnIds,'items'=>$items]);
?>