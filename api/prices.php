<?php
declare(strict_types=1);
require_once __DIR__.'/../config.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
try {
 $pdo=db();
 if($_SERVER['REQUEST_METHOD']==='GET'){
  $rows=$pdo->query("SELECT id,price_dzd FROM products")->fetchAll();
  $prices=[]; foreach($rows as $r) $prices[$r['id']]=$r['price_dzd']===null?null:(int)$r['price_dzd'];
  $lamb=$pdo->query("SELECT setting_value FROM shop_settings WHERE setting_key='lamb_available'")->fetchColumn()==='1';
  $updated=$pdo->query("SELECT MAX(updated_at) FROM products")->fetchColumn();
  echo json_encode(['ok'=>true,'prices'=>$prices,'lamb'=>$lamb,'updatedAt'=>$updated?strtotime($updated.' UTC')*1000:null],JSON_UNESCAPED_UNICODE); exit;
 }
 if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);echo json_encode(['ok'=>false]);exit;}
 if(!is_admin()){http_response_code(401);echo json_encode(['ok'=>false,'error'=>'unauthorized']);exit;}
 $data=json_decode(file_get_contents('php://input'),true);
 if(!is_array($data)||!isset($data['prices'])||!is_array($data['prices'])){http_response_code(400);echo json_encode(['ok'=>false]);exit;}
 $pdo->beginTransaction();
 $stmt=$pdo->prepare('UPDATE products SET price_dzd=? WHERE id=?');
 foreach($data['prices'] as $id=>$v){
  if(!preg_match('/^[a-z][0-9]{1,2}$/',(string)$id)) continue;
  if($v!==null&&(!is_int($v)||$v<1||$v>1000000)) throw new InvalidArgumentException();
  $stmt->execute([$v,$id]);
 }
 $s=$pdo->prepare("UPDATE shop_settings SET setting_value=? WHERE setting_key='lamb_available'");
 $s->execute([!empty($data['lamb'])?'1':'0']);
 $pdo->commit();
 echo json_encode(['ok'=>true,'updatedAt'=>time()*1000]);
} catch(InvalidArgumentException $e){
 if(isset($pdo)&&$pdo->inTransaction())$pdo->rollBack();
 http_response_code(422);echo json_encode(['ok'=>false,'error'=>'invalid_price']);
} catch(Throwable $e){
 if(isset($pdo)&&$pdo->inTransaction())$pdo->rollBack();
 error_log('Bouda API: '.$e->getMessage());
 http_response_code(500);echo json_encode(['ok'=>false,'error'=>'server_error']);
}
