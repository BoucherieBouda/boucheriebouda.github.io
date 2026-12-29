<?php
declare(strict_types=1);
require_once __DIR__.'/config.php';
$pdo=db();$count=(int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'&&$count===0){
 $u=trim((string)($_POST['username']??''));$p=(string)($_POST['password']??'');
 if(!preg_match('/^[A-Za-z0-9_.-]{4,60}$/',$u)||strlen($p)<10)$msg='اسم المستخدم 4 أحرف على الأقل وكلمة المرور 10 أحرف على الأقل.';
 else{$s=$pdo->prepare('INSERT INTO admins(username,password_hash) VALUES(?,?)');$s->execute([$u,password_hash($p,PASSWORD_DEFAULT)]);$msg='تم إنشاء المدير. احذف setup_admin.php الآن ثم افتح admin.php.';$count=1;}
}
?><!doctype html><html lang="ar" dir="rtl"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>إنشاء المدير</title><style>body{font:16px system-ui;background:#f4eee5;padding:25px}.box{max-width:430px;margin:8vh auto;background:white;padding:24px;border-radius:15px}input,button{display:block;width:100%;padding:12px;margin:10px 0;font:inherit;box-sizing:border-box}button{background:#971f1d;color:white;border:0;border-radius:8px}</style><div class="box"><h2>إنشاء حساب المدير الأول</h2><?php if($msg):?><p><?=htmlspecialchars($msg,ENT_QUOTES,'UTF-8')?></p><?php elseif($count):?><p>يوجد مدير بالفعل. احذف هذا الملف من الاستضافة.</p><?php else:?><form method="post"><label>اسم المستخدم</label><input name="username" required minlength="4"><label>كلمة المرور (10 أحرف على الأقل)</label><input name="password" type="password" required minlength="10"><button>إنشاء المدير</button></form><?php endif;?></div></html>
