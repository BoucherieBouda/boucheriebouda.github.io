<?php
declare(strict_types=1);
session_start();
const DB_HOST = 'fdb1030.awardspace.net';
const DB_NAME = 'YOUR_DATABASE_NAME';
const DB_USER = 'YOUR_DATABASE_USER';
const DB_PASS = 'YOUR_DATABASE_PASSWORD';
function db(): PDO {
 static $pdo=null;
 if ($pdo instanceof PDO) return $pdo;
 $pdo=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[
  PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES=>false
 ]);
 return $pdo;
}
function is_admin(): bool { return isset($_SESSION['bouda_admin_id']) && (int)$_SESSION['bouda_admin_id']>0; }
function csrf_token(): string {
 if(empty($_SESSION['bouda_csrf'])) $_SESSION['bouda_csrf']=bin2hex(random_bytes(32));
 return $_SESSION['bouda_csrf'];
}
function verify_csrf(): bool {
 return isset($_POST['csrf'],$_SESSION['bouda_csrf']) && hash_equals($_SESSION['bouda_csrf'],(string)$_POST['csrf']);
}
