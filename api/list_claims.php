<?php
require_once 'helpers.php';
header('Content-Type: application/json');
$pdo=db();
$stmt=$pdo->query('SELECT c.id,c.card_id,c.status,c.claim_at,ca.token FROM claims c JOIN cards ca ON c.card_id=ca.id ORDER BY c.claim_at DESC');
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>