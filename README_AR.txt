نظام أسعار ملحمة بودة - MySQL + PHP

الملفات:
database.sql       الجداول والقطع الـ26 والأسعار الابتدائية الموجودة في HTML الأصلي.
config.php         إعدادات اتصال قاعدة البيانات.
api/prices.php     واجهة قراءة الأسعار من الموقع.
admin.php          لوحة إدارة الأسعار.
setup_admin.php    إنشاء أول حساب مدير.
index_patched.html نسخة موقعك بعد ربطها بواجهة PHP.

التركيب:
1. خذ نسخة احتياطية من الموقع.
2. أنشئ قاعدة MySQL ثم استورد database.sql في phpMyAdmin.
3. عدّل DB_HOST وDB_NAME وDB_USER وDB_PASS في config.php.
4. ارفع config.php وadmin.php وsetup_admin.php ومجلد api إلى جذر الموقع.
5. افتح /setup_admin.php وأنشئ حساب المدير بكلمة مرور قوية.
6. احذف setup_admin.php فوراً بعد إنشاء الحساب.
7. استبدل ملف الصفحة الحالية بمحتوى index_patched.html (أو ارفعها باسم الصفحة الرئيسية).
8. افتح /admin.php لتعديل الأسعار.

اترك خانة السعر فارغة حتى يظهر للزوار "السعر في المحل".
الأسعار الافتراضية من ملف HTML المرسل وليست أسعار سوق مقترحة.
يلزم PHP مع PDO MySQL.
