<?php
/**
 * الملف: config.sample.php
 * الوظيفة: نموذج إعدادات المشروع — انسخه إلى config.php وعدّل بيانات قاعدة البيانات.
 * الجداول: لا يتعامل مع جداول (إعدادات فقط).
 *
 * خطوات التشغيل:
 *   1) انسخ الملف ده باسم config.php   (cp config.sample.php config.php)
 *   2) غيّر host و name و user و pass ببيانات قاعدة البيانات عندك
 *   3) استورد sql/schema.sql ثم sql/seed.sql
 */

return [
    'app' => [
        'title'   => 'نظام إدارة المعهد',
        'name'    => 'المعهد العالي للهندسة والتكنولوجيا',
        'version' => '1.0',
    ],

    'db' => [
        'host' => 'localhost',        // عنوان سيرفر MySQL
        'name' => 'institute_db',     // اسم قاعدة البيانات
        'user' => 'root',             // اسم المستخدم
        'pass' => 'CHANGE_ME',        // كلمة المرور
    ],
];
