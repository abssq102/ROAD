# دليل رفع منصة ROAD على Hostinger
## خطوات التنصيب والإعداد

---

## 📋 **المتطلبات:**
- حساب Hostinger نشط
- PHP 7.4 أو أحدث
- MySQL 5.7 أو أحدث
- phpMyAdmin (متوفر في Hostinger)

---

## 🚀 **خطوات الرفع:**

### **الخطوة 1: رفع الملفات**

1. **تسجيل الدخول إلى Hostinger:**
   - اذهب إلى [hpanel.hostinger.com](https://hpanel.hostinger.com)
   - سجل دخول بحسابك

2. **الذهاب إلى File Manager:**
   - من لوحة التحكم، اضغط على "Files"
   - اختر "File Manager"

3. **رفع الملفات:**
   - اذهب إلى مجلد `public_html`
   - احذف أي ملفات موجودة (index.html مثلاً)
   - ارفع جميع ملفات المشروع:
     - `index.html`
     - `login.html`
     - `register.html`
     - `citizen-dashboard.html`
     - `contractor-dashboard.html`
     - `admin-dashboard.html`
     - `logo-main.png`
     - `config.php`
     - مجلد `api/` بكامل محتوياته
     - `database.sql`

---

### **الخطوة 2: إنشاء قاعدة البيانات**

1. **الذهاب إلى phpMyAdmin:**
   - من لوحة التحكم، اضغط على "Databases"
   - اختر "phpMyAdmin"

2. **إنشاء قاعدة البيانات:**
   - اضغط على "New" من القائمة اليسرى
   - اسم القاعدة: `road_platform`
   - Collation: `utf8mb4_unicode_ci`
   - اضغط "Create"

3. **استيراد الجداول:**
   - اختر قاعدة البيانات `road_platform`
   - اضغط على "Import"
   - اختر ملف `database.sql`
   - اضغط "Go"

---

### **الخطوة 3: تعديل ملف الإعدادات**

1. **افتح ملف `config.php`:**
   - من File Manager، افتح `config.php`

2. **عدّل إعدادات قاعدة البيانات:**
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'uXXXXXXX_road_platform'); // اسم قاعدة البيانات من Hostinger
   define('DB_USER', 'uXXXXXXX_username');      // اسم المستخدم من Hostinger
   define('DB_PASS', 'your_password');          // كلمة المرور
   ```

3. **احفظ التعديلات**

---

### **الخطوة 4: تعديل ملفات HTML**

**يجب تعديل جميع الاستدعاءات من localStorage إلى API:**

#### **في ملف `login.html`:**
ابحث عن:
```javascript
// Old localStorage code
```

استبدله بـ:
```javascript
// Login with API
fetch('api/auth.php?action=login', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({email, password})
})
.then(res => res.json())
.then(data => {
    if (data.success) {
        localStorage.setItem('currentUser', JSON.stringify(data.user));
        // Redirect based on role
    }
});
```

**ملاحظة:** سأقوم بإنشاء نسخة محدثة من ملفات HTML تستخدم API تلقائياً.

---

### **الخطوة 5: إنشاء مجلد الصور**

1. في File Manager، أنشئ مجلد جديد:
   - المسار: `public_html/uploads`
   - Permissions: 755

---

### **الخطوة 6: اختبار الموقع**

1. **افتح موقعك:**
   - `https://yourdomain.com`

2. **اختبر تسجيل الدخول:**
   - البريد: `citizen@road.sa`
   - كلمة المرور: `123456`

3. **تأكد من:**
   - ✅ ظهور الصفحة الرئيسية
   - ✅ عمل تسجيل الدخول
   - ✅ عرض البلاغات
   - ✅ رفع الصور

---

## 🔧 **حل المشاكل الشائعة:**

### **مشكلة: لا يمكن الاتصال بقاعدة البيانات**
**الحل:**
- تأكد من صحة بيانات الاتصال في `config.php`
- تأكد من أن قاعدة البيانات تم إنشاؤها
- تحقق من اسم المستخدم وكلمة المرور

### **مشكلة: لا تظهر الصور**
**الحل:**
- تأكد من وجود مجلد `uploads`
- تأكد من صلاحيات المجلد (755)
- تحقق من مسار الصور في الكود

### **مشكلة: خطأ 500**
**الحل:**
- فعّل عرض الأخطاء مؤقتاً في `config.php`:
  ```php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  ```
- تحقق من ملف error_log في Hostinger

### **مشكلة: CORS Errors**
**الحل:**
- تأكد من وجود headers في `config.php`:
  ```php
  header('Access-Control-Allow-Origin: *');
  ```

---

## 📊 **الحسابات التجريبية:**

| النوع | البريد | كلمة المرور |
|------|--------|-------------|
| مواطن | citizen@road.sa | 123456 |
| مقاول | contractor@road.sa | 123456 |
| إدارة | admin@road.sa | admin123 |

---

## 🔒 **تأمين الموقع (مهم جداً):**

1. **تغيير كلمات المرور:**
   - غيّر كلمات مرور الحسابات التجريبية من phpMyAdmin

2. **إلغاء عرض الأخطاء:**
   - احذف أسطر `error_reporting` و `ini_set` من `config.php`

3. **حماية ملف config.php:**
   - أضف `.htaccess` مع:
     ```apache
     <Files "config.php">
         Order Allow,Deny
         Deny from all
     </Files>
     ```

4. **استخدام HTTPS:**
   - فعّل SSL من لوحة تحكم Hostinger (مجاني)

---

## 📞 **الدعم:**

إذا واجهت أي مشاكل:
1. تحقق من error_log في Hostinger
2. راجع الخطوات أعلاه
3. تأكد من نسخة PHP (7.4+)

---

## ✅ **التحقق النهائي:**

- [ ] قاعدة البيانات تم إنشاؤها
- [ ] الجداول تم استيرادها
- [ ] ملف config.php معدّل
- [ ] مجلد uploads موجود
- [ ] الموقع يفتح بدون أخطاء
- [ ] تسجيل الدخول يعمل
- [ ] يمكن إنشاء بلاغ جديد
- [ ] الصور تُرفع بنجاح

---

**🎉 تهانينا! منصة ROAD جاهزة للعمل!**
