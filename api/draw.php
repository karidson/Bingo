<?php
require_once 'helpers.php';
header('Content-Type: application/json');

$admin_key='123';
$provided=$_POST['key']??'';
if($provided!==$admin_key){ echo json_encode(['error'=>'unauthorized']); exit; }

$pdo=db();
$stmt=$pdo->query('SELECT id FROM names WHERE id NOT IN (SELECT name_id FROM draws)');
$remaining=$stmt->fetchAll(PDO::FETCH_COLUMN);
if(!$remaining){ echo json_encode(['error'=>'acabaram']); exit; }
shuffle($remaining);
$pick=$remaining[0];

$stmt2=$pdo->prepare('INSERT INTO draws (name_id) VALUES (?)');
$stmt2->execute([$pick]);

$stmt3=$pdo->prepare('SELECT nome FROM names WHERE id=?');
$stmt3->execute([$pick]);
$name=$stmt3->fetchColumn();

echo json_encode(['ok'=>true,'id'=>$pick,'nome'=>$name]);
?>