<?php
require_once 'helpers.php';
header('Content-Type: application/json');
$input=json_decode(file_get_contents('php://input'),true);
if(ADMIN_KEY===''||!hash_equals(ADMIN_KEY,(string)($input['key']??''))){ echo json_encode(['error'=>'unauthorized']); exit; }

$id=intval($input['id']);
$ok=$input['ok']?'validated':'rejected';
$pdo=db();
$stmt=$pdo->prepare('UPDATE claims SET status=? WHERE id=?');
$stmt->execute([$ok,$id]);
echo json_encode(['message'=>'Atualizado']);
?>