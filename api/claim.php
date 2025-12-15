<?php
require_once 'helpers.php';
header('Content-Type: application/json');
$input=json_decode(file_get_contents('php://input'),true);
$token=$input['token']??'';
$pdo=db();

$stmt=$pdo->prepare('SELECT id, items FROM cards WHERE token=?');
$stmt->execute([$token]);
$card=$stmt->fetch(PDO::FETCH_ASSOC);
if(!$card){ echo json_encode(['error'=>'cartela nao encontrada']); exit; }
$items=json_decode($card['items'],true);

$stmt2=$pdo->query('SELECT name_id FROM draws');
$drawn=$stmt2->fetchAll(PDO::FETCH_COLUMN);

$matches=count(array_intersect($items,$drawn));
if($matches>=MATCHES_TO_WIN){
  $stmt3=$pdo->prepare('INSERT INTO claims (card_id,status) VALUES (?, "pending")');
  $stmt3->execute([$card['id']]);
  echo json_encode(['ok'=>true,'message'=>'Reivindicação enviada. Você tem '.$matches.' marcados.']);
}else{
  echo json_encode(['ok'=>false,'message'=>'Você tem '.$matches.' marcados. São necessários '.MATCHES_TO_WIN.' para reivindicar.']);
}
?>