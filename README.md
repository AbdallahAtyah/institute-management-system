# نظام إدارة المعهد — مشروع PHP + MySQL

نظام إدارة معهد عربي (RTL) بواجهة واحدة: لوحة تحكم، مجموعات جداول، شاشات جاهزة، تقارير، وقاموس بيانات.
الواجهة كلها من تصميم ملفات المشروع الأصلية (`home.html` و `financial.html` و `library_cafeteria_project`)،
والبيانات كلها في قاعدة MySQL واحدة.

## فكرة المشروع

المعهد فيه عشر مجموعات بيانات (طلاب، موظفون، مواد، امتحانات، مالية، تدريب، مباني، مكتبة، كافيتريا، مستخدمون).
لكل مجموعة **لوحة تحكم** بمؤشراتها ومخططاتها وجداولها، وكل جدول له **مستعرض كامل** (عرض، بحث، إضافة، تعديل، حذف، تصدير CSV).
وفوق كده ثلاث **شاشات جاهزة** بتبويبات: المالية، المكتبة والكافيتريا، الموظفون وهيئة التدريس.

## خريطة المجلدات

```
institute-v2/
├── index.php              نقطة الدخول وموجّه الصفحات (كل الطلبات تمر من هنا)
├── config.sample.php      نموذج الإعدادات — انسخه إلى config.php
├── includes/
│   ├── db.php             الاتصال بقاعدة البيانات + دوال مساعدة
│   ├── groups.php         تعريف مجموعات الجداول العشر
│   └── ui.php             السايدبار والهيدر والفوتر وكروت الأرقام والبطاقات
├── pages/
│   ├── dashboard.php      لوحة التحكم الرئيسية
│   ├── group.php          لوحة تحكم أي مجموعة
│   ├── table.php          مستعرض أي جدول (+ تصدير CSV)
│   ├── screen.php         الشاشات الجاهزة بتبويبات
│   ├── reports.php        التقارير
│   └── schema.php         قاموس البيانات
├── assets/
│   ├── css/app.css        كل تنسيقات الواجهة (نفس تصميم الملفات الأصلية)
│   └── js/app.js          المخططات + تأكيد الحذف + قائمة الموبايل
├── sql/
│   ├── schema.sql         إنشاء الجداول (يُستورد أولاً)
│   └── seed.sql           بيانات تجريبية (يُستورد ثانياً)
└── docs/
    └── design-notes.md    ملاحظات التصميم ومصادره
```

## التشغيل محلياً

المتطلبات: **PHP 8.0 أو أحدث** مع إضافة `pdo_mysql`، و **MySQL 5.7 / 8.0**.

1. اعمل قاعدة بيانات جديدة، مثلاً:
   ```sql
   CREATE DATABASE institute_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. استورد الجداول ثم البيانات (بالترتيب):
   ```bash
   mysql -u root -p institute_db < sql/schema.sql
   mysql -u root -p institute_db < sql/seed.sql
   ```
3. انسخ الإعدادات وعدّلها:
   ```bash
   cp config.sample.php config.php
   ```
   وغيّر `host` و `name` و `user` و `pass` في قسم `db`.
4. شغّل السيرفر المدمج من داخل مجلد المشروع:
   ```bash
   php -S localhost:8000
   ```
5. افتح `http://localhost:8000/` — هتفتح لوحة التحكم على طول.

> على استضافة عادية: ارفع محتويات المجلد كما هي (مع `config.php`) إلى مجلد الموقع.

## الجداول الافتراضية

قاعدة البيانات فيها 50 جدولاً موزّعة على عشر مجموعات:

- **الطلاب**: Student، Schedule، Schedule_Details، Attendance، Enrolls_in_Course، Participates_in
- **هيئة التدريس والموظفون**: Employee، Academic، Doctor، Teaching_Assistant، Administrative، Secretary_General، Dean، HR، Student_Affairs، Financial_Affairs، IT، Security، Responsible_for
- **المواد والأقسام**: Department، Course، Includes_in، Teaches_in، Instructs، Conducts
- **الامتحانات**: Exam، Exam_Request
- **المالية**: Financial_Transaction
- **التدريب والشهادات**: Training، Certificate، Enrolls_in_Training، Receives
- **المباني والقاعات**: Institute، Building، Classroom، Halls، Auditorium، Control، Laboratories، Workshops، Stadium، Sports_Activity
- **المكتبة**: Library، Librarian، Book، Library_Room، Book_Loan
- **الكافيتريا**: Cafeteria، Food_Drink
- **المستخدمون والصلاحيات**: User_Account

القائمة الكاملة بالأعمدة والمفاتيح موجودة في `sql/schema.sql`، وكذلك داخل المشروع في صفحة **قاموس البيانات**.

## الصفحات والمسارات

كل الصفحات بتمر من `index.php` بالمعامل `p`:

| المسار | الصفحة |
|---|---|
| `index.php` | لوحة التحكم |
| `index.php?p=group&g=students` | لوحة تحكم مجموعة (students، staff، academics، exams، finance، training، facilities، library، cafeteria، users) |
| `index.php?p=table&t=Student` | مستعرض جدول (أي اسم جدول) |
| `index.php?p=screen&s=financial` | شاشة المالية (`library` و `employees` كذلك) |
| `index.php?p=reports` | التقارير |
| `index.php?p=schema` | قاموس البيانات |

## من أين جاء التصميم

- الألوان والخطوط والبطاقات والجداول: من `home.html` (لوحة التحكم) و `financial.html` (شاشة المالية) — نفس متغيرات الألوان
  `#0ea5e9` و `#0c4a6e`، نفس الخط `Segoe UI`، نفس أشكال الكروت والجداول والوسوم.
- التبويبات بشكل الحبوب المستديرة: من `library_cafeteria_project/index.html`.
- تبويبات الموظفين وأنواعهم: من شاشة الموظفين في مشروع `Institute_API` (Flask).
- المكتبات الخارجية: Bootstrap 5.3.3 RTL، Bootstrap Icons، Chart.js 4.4.1 (من CDN).

التفاصيل في `docs/design-notes.md`.

## ملاحظات

- المشروع **بدون تسجيل دخول** — ده نسخة عرض للتصميم والبيانات. قبل ما يدخلها بيانات حقيقية لازم يتضاف نظام مستخدمين وصلاحيات.
- بيانات `seed.sql` كلها **بيانات تجريبية** (أسماء وأرقام وهواتف مولّدة) وليست بيانات أشخاص حقيقيين.
- كل الاستعلامات تستخدم Prepared Statements، وأسماء الجداول محدودة بقائمة معروفة قبل استخدامها في SQL.
- الموبايل مدعوم: السايدبار بيتحول لدرج جانبي، الكروت بتستاك، والجداول بتسكرول أفقي داخل الكارت.
