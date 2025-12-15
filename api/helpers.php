<?php
require_once __DIR__.'/../config.php';

function db(){
  static $pdo=null;
  if($pdo===null){
    $dsn='mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4';
    $pdo=new PDO($dsn,DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
  }
  return $pdo;
}

function getAllNames(){
  $pdo=db();
  $stmt=$pdo->query('SELECT id,nome FROM names ORDER BY id');
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getDrawnIds(){
  $pdo=db();
  $stmt=$pdo->query('SELECT name_id FROM draws ORDER BY drawn_at');
  return $stmt->fetchAll(PDO::FETCH_COLUMN);
}