<?php
require_once 'helpers.php';
header('Content-Type: application/json');

$pdo=db();
$name_list=getAllNames();
$ids=array_column($name_list,'id');
shuffle($ids);
$N=NAMES_PER_CARD;
$pick=array_slice($ids,0,$N);

$token=bin2hex(random_bytes(8));
$stmt=$pdo->prepare('INSERT INTO cards (token, items) VALUES (?, ?)');
$stmt->execute([$token,json_encode($pick)]);

echo json_encode(['status'=>'ok','token'=>$token,'items'=>$pick]);
?>