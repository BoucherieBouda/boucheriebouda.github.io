<?php
declare(strict_types=1);
require_once __DIR__.'/config.php';
$pdo=db(); $error=''; $success='';
if(isset($_GET['logout'])){$_SESSION=[];session_destroy();header('Location: admin.php');exit;}
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['login'])){
 $q=$pdo->prepare('SELECT id,password_hash FROM admins WHERE username=? LIMIT 1');
 $q->execute([trim((string)($_POST['username']??''))]);$a=$q->fetch();
 if($a&&password_verify((string)($_POST['password']??''),$a['password_hash'])){
  session_regenerate_id(true);$_SESSION['bouda_admin_id']=(int)$a['id'];header('Location: admin.php');exit;
 } $error='اسم المستخدم أو كلمة المرور غير صحيحة.';
}
if(is_admin()&&$_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['save_prices'])){
 if(!verify_csrf())$error='انتهت صلاحية الصفحة. حدّث الصفحة وحاول مجدداً.';
 else try{
  $pdo->beginTransaction();$st=$pdo->prepare('UPDATE products SET price_dzd=? WHERE id=?');
  foreach(($_POST['prices']??[]) as $id=>$raw){
   if(!preg_match('/^[a-z][0-9]{1,2}$/',(string)$id))continue;
   $raw=trim((string)$raw);$v=$raw===''?null:filter_var($raw,FILTER_VALIDATE_INT);
   if($raw!==''&&($v===false||$v<1||$v>1000000))throw new RuntimeException('تحقق من الأسعار المدخلة.');
   $st->execute([$v,$id]);
  }
  $s=$pdo->prepare("UPDATE shop_settings SET setting_value=? WHERE setting_key='lamb_available'");
  $s->execute([isset($_POST['lamb_available'])?'1':'0']);$pdo->commit();$success='تم حفظ الأسعار بنجاح.';
 }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$error=$e instanceof RuntimeException?$e->getMessage():'تعذر الحفظ.';}
}
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
if(is_admin()){
 $products=$pdo->query("SELECT id,category,name_ar,price_dzd FROM products ORDER BY FIELD(category,'lamb','veal','grill','poultry'),id")->fetchAll();
 $lamb=$pdo->query("SELECT setting_value FROM shop_settings WHERE setting_key='lamb_available'")->fetchColumn()==='1';
}
?><!doctype html><html lang="ar" dir="rtl"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>لوحة إدارة ملحمة بودة</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f4eee5;color:#241b17;font:16px/1.7 system-ui,Arial}.wrap{max-width:900px;margin:30px auto;padding:0 15px}.panel,.head{background:#fffaf2;border:1px solid #ddcfba;border-radius:16px;padding:20px;margin-bottom:15px}.head{background:#28120f;color:#fff4e5}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:10px}.item{display:flex;justify-content:space-between;align-items:center;gap:8px;border:1px solid #e5d9c8;padding:9px;border-radius:10px}.item input{width:105px;padding:9px;border:1px solid #c9b9a4;border-radius:8px;font:inherit}.btn{padding:12px 20px;background:#971f1d;color:white;border:0;border-radius:9px;font:inherit;font-weight:bold;cursor:pointer}.notice{padding:10px;margin:10px 0;border-radius:9px;background:#e2f2e4}.err{background:#fbe3df}.muted{color:#76675b;font-size:14px}.row{display:flex;justify-content:space-between;align-items:center;gap:12px}.login{max-width:420px;margin:8vh auto}input[type=text],input[type=password]{display:block;width:100%;padding:12px;margin:6px 0 14px;border:1px solid #c9b9a4;border-radius:9px;font:inherit}.check{display:flex;gap:10px;align-items:center;margin:10px 0}.check input{width:20px;height:20px}
</style><body><main class="wrap">
<?php if(!is_admin()): ?><section class="panel login"><h1>دخول الإدارة</h1><p class="muted">ملحمة بودة — لوحة التحكم بالأسعار</p><?php if($error):?><div class="notice err"><?=h($error)?></div><?php endif;?>
<form method="post"><label>اسم المستخدم</label><input name="username" type="text" required autocomplete="username"><label>كلمة المرور</label><input name="password" type="password" required autocomplete="current-password"><button class="btn" name="login" value="1">تسجيل الدخول</button></form></section>
<?php else: ?><header class="head"><div class="row"><div><h1>لوحة أسعار ملحمة بودة</h1><div>الأسعار بالدينار الجزائري لكل كيلوغرام</div></div><a style="color:#f4d9bd" href="?logout=1">تسجيل الخروج</a></div></header>
<?php if($success):?><div class="notice"><?=h($success)?></div><?php endif;?><?php if($error):?><div class="notice err"><?=h($error)?></div><?php endif;?>
<form method="post"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><section class="panel"><label class="check"><input type="checkbox" name="lamb_available" value="1" <?=$lamb?'checked':''?>> لحم الخروف متوفر حالياً</label><p class="muted">ألغِ التحديد إذا لم يكن متوفراً حالياً.</p></section>
<?php foreach(['lamb'=>'الخروف','veal'=>'العجل','grill'=>'المرقاز','poultry'=>'الدجاج والديك الرومي'] as $cat=>$title):?><section class="panel"><h2><?=h($title)?></h2><div class="grid"><?php foreach($products as $p)if($p['category']===$cat):?><div class="item"><label for="p<?=h($p['id'])?>"><?=h($p['name_ar'])?></label><input id="p<?=h($p['id'])?>" name="prices[<?=h($p['id'])?>]" type="number" min="1" max="1000000" step="1" placeholder="السعر في المحل" value="<?=h($p['price_dzd']??'')?>"></div><?php endif;?></div></section><?php endforeach;?>
<button class="btn" name="save_prices" value="1">حفظ جميع الأسعار</button></form><?php endif;?></main></body></html>
