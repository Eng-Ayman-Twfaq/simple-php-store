# متجر إلكتروني بسيط — نظام إدارة متجر عبر PHP

<div dir="rtl" lang="ar" style="direction: rtl; text-align: right;">

<div align="center">

[![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)](https://developer.mozilla.org/en-US/docs/Web/HTML)
[![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)](https://developer.mozilla.org/en-US/docs/Web/CSS)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=for-the-badge)](LICENSE)

</div>

## 🎯 ملخص المشروع
**نظام متجر إلكتروني بسيط** تم تطويره بلغة PHP وقاعدة بيانات MySQL. يتيح النظام إدارة المنتجات   بشكل سهل وفعال، مع واجهة مستخدم عربية سلسة.

---

## 📋 فهرس المحتويات
- [الميزات](#-الميزات)
- [المتطلبات التقنية](#-المتطلبات-التقنية)
- [التثبيت والتشغيل](#-التثبيت-والتشغيل)
- [هيكل المشروع](#-هيكل-المشروع)
- [وظائف النظام](#-وظائف-النظام)
- [المساهمة](#-المساهمة)
- [الترخيص](#-الترخيص)
- [معلومات التواصل](#-معلومات-التواصل)

---

## ✅ الميزات
- **إدارة المنتجات**: إضافة، تعديل، حذف، وعرض المنتجات
- **إدارة العملاء**: تسجيل العملاء وإدارة بياناتهم
- **نظام المبيعات**: تسجيل عمليات البيع والفواتير
- **واجهة عربية**: تصميم متجاوب وواجهة مستخدم عربية
- **تقارير أساسية**: تقارير عن المبيعات والمنتجات
- **أمان أساسي**: حماية ضد هجمات SQL Injection

---

## 🛠️ المتطلبات التقنية
- **خادم ويب**: Apache أو Nginx
- **لغة البرمجة**: PHP 7.4 أو أحدث
- **قاعدة البيانات**: MySQL 5.7 أو أحدث
- **المتصفح**: أي متصفح حديث يدعم HTML5

---

## 🚀 التثبيت والتشغيل

### 1. استنساخ المستودع
```bash
git clone https://github.com/Eng-Ayman-Twfaq/simple-php-store.git
```

### 2. إعداد قاعدة البيانات
1. قم بإنشاء قاعدة بيانات جديدة في MySQL.
2. قم باستيراد ملف `database.sql` في قاعدة البيانات الجديدة.
3. قم بتعديل ملف `index/index.php` مع بيانات قاعدة البيانات الجديدة.

### 3. إعداد الملفات
1. قم بتعديل ملف `index/index.php` مع بيانات قاعدة البيانات الجديدة.
php
<?php
$host = 'localhost';
$dbname = 'simple_store';
$username = 'your_username';
$password = 'your_password';
?>
2. تشغيل المتجر
افتح المتصفح واذهب إلى:

text
http://localhost/simple-php-store
---





## 🛠️ وظائف النظام
⚙️ وظائف النظام
🏪 إدارة المنتجات
إضافة منتجات جديدة مع السعر والكمية

 تعديل بيانات المنتجات

حذف المنتجات

عرض كافة المنتجات المتاحة

---

## 🤝 المساهمة
مساهمتك مرحب بها! يمكنك المساعدة من خلال:

فتح Issue للإبلاغ عن أخطاء أو مقترحات تحسين

تقديم Pull Request لإضافة ميزات جديدة

تحسين الوثائق والشروحات

---
### 📄 الترخيص
المشروع مرخّص تحت رخصة MIT — راجع ملف LICENSE لمزيد من التفاصيل.

---

## 📞 معلومات التواصل
<div align="center">
<a href="mailto:ayman.tawfaq.developer@gmail.com"><img src="https://img.shields.io/badge/%F0%9F%93%A7%20%D8%A7%D9%84%D8%A8%D8%B1%D9%8A%D8%AF-ayman.tawfaq.developer@gmail.com-red?style=for-the-badge&logo=gmail&logoColor=white" alt="البريد"></a>
<a href="tel:+967770883615"><img src="https://img.shields.io/badge/%F0%9F%93%9E%20%D8%A7%D9%84%D9%87%D8%A7%D8%AA%D9%81-%2B967770883615-00897B?style=for-the-badge" alt="الهاتف"></a>
<a href="https://ayman--3w51.onrender.com" target="_blank" rel="noopener"><img src="https://img.shields.io/badge/%F0%9F%8C%90%20%D8%A7%D9%84%D9%85%D9%88%D9%82%D8%B9-ayman--3w51.onrender.com-6f42c1?style=for-the-badge" alt="الموقع"></a>
<a href="https://github.com/Eng-Ayman-Twfaq" target="_blank" rel="noopener"><img src="https://img.shields.io/badge/%F0%9F%92%BC%20GitHub-Eng--Ayman--Twfaq-181717?style=for-the-badge&logo=github&logoColor=white" alt="GitHub"></a>
</div>
<div align="center"> © 2025 أيمن توفيق للبرمجيات — تطوير حلول ويب وتطبيقات متكاملة </div></div>