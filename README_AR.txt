ملحمة بودة — نسخة GitHub Pages + Supabase

الملفات:
index.html و app.js و style.css: واجهة عرض الأسعار.
admin.html و admin.js: لوحة دخول المدير وتحديث الأسعار.
config.js: إعدادات الاتصال.
database.sql: جداول الملحمة والمنتجات والسياسات الأمنية.

أولاً: إعداد Supabase
1. أنشئ مشروعاً في Supabase.
2. افتح SQL Editor والصق database.sql كاملاً ثم Run.
3. من Authentication > Users أنشئ مستخدماً للمدير ببريدك وكلمة مرور قوية.
4. انسخ UUID لهذا المستخدم.
5. في SQL Editor نفّذ:
   insert into public.bouda_admins(user_id) values ('ضع-UUID-هنا');

ثانياً: ربط الموقع
1. من Project Settings > API انسخ Project URL و Publishable key.
2. افتح config.js واستبدل القيم الافتراضية.
3. استخدم Publishable key فقط. لا تضع service_role أو Secret key في ملفات الموقع.

ثالثاً: GitHub Pages
1. ارفع جميع الملفات إلى جذر مستودع boucheriebouda.github.io.
2. فعّل Settings > Pages > Deploy from a branch > main > /(root).
3. افتح https://boucheriebouda.github.io/
4. لوحة الإدارة: https://boucheriebouda.github.io/admin.html

الأمان:
- لا تفعّل تسجيل المستخدمين العام من أجل الإدارة.
- لا تشارك كلمة مرور المدير أو مفاتيح Supabase السرية.
- لا تحذف سياسات RLS ولا تعطّلها.
- يمكن للزوار قراءة الأسعار فقط، أما التعديل فمسموح لحساب موجود في bouda_admins.
- أسماء الجداول تبدأ بـ bouda_ كي لا تتعارض مع OUEDY products أو stores.

تنبيه: قاعدة بيانات Supabase مستقلة عن MySQL في AwardSpace. لا تنفذ SQL هذا في قاعدة OUEDY الحالية.
