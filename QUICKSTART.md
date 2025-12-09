# 🚀 دليل البدء السريع - منصة ROAD

## ⚡ خطوات سريعة (5 دقائق):

### 1️⃣ رفع الملفات
```
1. فك ضغط ROAD-Hostinger.zip
2. ارفع جميع الملفات إلى public_html في Hostinger
```

### 2️⃣ قاعدة البيانات
```
1. افتح phpMyAdmin من Hostinger
2. أنشئ قاعدة بيانات: road_platform
3. استورد ملف: database.sql
```

### 3️⃣ إعدادات الاتصال
افتح `config.php` وعدّل:
```php
define('DB_NAME', 'uXXXX_road_platform');  // اسم قاعدة البيانات
define('DB_USER', 'uXXXX_username');       // اسم المستخدم
define('DB_PASS', 'your_password');         // كلمة المرور
```

### 4️⃣ الوصول للموقع
```
افتح: https://yourdomain.com
اختبر تسجيل الدخول:
  • البريد: citizen@road.sa
  • كلمة المرور: 123456
```

---

## 📁 هيكل الملفات:

```
public_html/
├── index.html                  ← الصفحة الرئيسية
├── login.html                  ← تسجيل الدخول
├── register.html               ← التسجيل
├── citizen-dashboard.html      ← لوحة المواطن
├── contractor-dashboard.html   ← لوحة المقاول
├── admin-dashboard.html        ← لوحة الإدارة
├── logo-main.png               ← الشعار
├── config.php                  ← إعدادات قاعدة البيانات ⚙️
├── database.sql                ← ملف قاعدة البيانات
├── INSTALLATION.md             ← دليل التنصيب الكامل
├── api/
│   ├── auth.php                ← API المصادقة
│   └── reports.php             ← API البلاغات
└── js/
    └── api.js                  ← وحدة الاتصال بالAPI
```

---

## 🔑 الحسابات التجريبية:

| النوع | البريد | كلمة المرور |
|------|--------|-------------|
| 👤 مواطن | citizen@road.sa | 123456 |
| 👷 مقاول | contractor@road.sa | 123456 |
| ⚙️ إدارة | admin@road.sa | admin123 |

---

## ✅ التحقق من العمل:

1. ✓ الصفحة الرئيسية تفتح
2. ✓ يمكنك تسجيل الدخول
3. ✓ البلاغات تظهر
4. ✓ يمكن إنشاء بلاغ جديد

---

## 🆘 مشاكل شائعة:

### ❌ "لا يمكن الاتصال بقاعدة البيانات"
**الحل:** تحقق من بيانات config.php

### ❌ "خطأ 500"
**الحل:** تأكد من رفع جميع الملفات خاصة مجلد api/

### ❌ "الصور لا ترفع"
**الحل:** أنشئ مجلد uploads/ بصلاحيات 755

---

## 📞 هل تحتاج مساعدة؟

راجع الملف الكامل: **INSTALLATION.md**

---

**🎉 بالتوفيق!**
