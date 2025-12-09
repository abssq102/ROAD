# 🛣️ منصة ROAD - نظام الإبلاغ عن مشاكل الطرق

## 📋 نظرة عامة

منصة إلكترونية متكاملة لإدارة ومتابعة إصلاح الطرق في منطقة الباحة. تربط المنصة بين المواطنين والمقاولين والإدارة لتسريع عملية معالجة مشاكل الطرق.

---

## ✨ المميزات الرئيسية

### 👤 للمواطنين:
- ✅ إبلاغ سريع عن مشاكل الطرق
- ✅ تحديد الموقع بدقة عبر GPS
- ✅ رفع صور للمشكلة
- ✅ متابعة حالة البلاغ
- ✅ نظام نقاط تحفيزي
- ✅ تقديم شكاوى
- ✅ مشاركة البلاغات على وسائل التواصل

### 👷 للمقاولين:
- ✅ استعراض البلاغات المتاحة
- ✅ قبول البلاغات
- ✅ رفع صور قبل وبعد الإصلاح
- ✅ نظام نقاط الأداء
- ✅ إخفاء البلاغات غير المناسبة

### ⚙️ للإدارة:
- ✅ إدارة المستخدمين
- ✅ مراقبة جميع البلاغات
- ✅ معالجة الشكاوى
- ✅ إحصائيات شاملة
- ✅ حذف/تعديل البيانات

---

## 🛠️ التقنيات المستخدمة

### Frontend:
- HTML5
- CSS3 (Glassmorphism Design)
- JavaScript (Vanilla JS)
- Cairo Font (Google Fonts)

### Backend:
- PHP 7.4+
- MySQL 5.7+
- PDO (PHP Data Objects)
- RESTful API

### الميزات الأمنية:
- Password Hashing (bcrypt)
- SQL Injection Protection (Prepared Statements)
- XSS Protection
- CORS Handling

---

## 📦 هيكل المشروع

```
ROAD-Platform/
│
├── 📄 Frontend (HTML Pages)
│   ├── index.html                  # الصفحة الرئيسية
│   ├── login.html                  # تسجيل الدخول
│   ├── register.html               # التسجيل
│   ├── citizen-dashboard.html      # لوحة المواطن
│   ├── contractor-dashboard.html   # لوحة المقاول
│   └── admin-dashboard.html        # لوحة الإدارة
│
├── 🔌 Backend API (PHP)
│   ├── config.php                  # إعدادات قاعدة البيانات
│   ├── api/
│   │   ├── auth.php                # المصادقة والمستخدمين
│   │   ├── reports.php             # إدارة البلاغات
│   │   └── complaints.php          # إدارة الشكاوى
│   └── uploads/                    # مجلد الصور (يُنشأ تلقائياً)
│
├── 💾 Database
│   └── database.sql                # قاعدة البيانات الكاملة
│
├── 🎨 Assets
│   ├── logo-main.png               # الشعار
│   └── js/
│       └── api.js                  # وحدة الاتصال بالAPI
│
└── 📖 Documentation
    ├── README.md                   # هذا الملف
    ├── INSTALLATION.md             # دليل التنصيب المفصل
    └── QUICKSTART.md               # دليل البدء السريع
```

---

## 🗄️ قاعدة البيانات

### الجداول:

#### 1. `users` - المستخدمون
```sql
- id (PK)
- user_id (UNIQUE)
- role (citizen/contractor/admin)
- fullname
- phone
- email (UNIQUE)
- password (hashed)
- company
- license
- points
- created_at
```

#### 2. `reports` - البلاغات
```sql
- id (PK)
- report_id (UNIQUE)
- citizen_id (FK)
- description
- location
- coordinates
- image
- status (pending/in-progress/completed)
- contractor_id (FK)
- before_image
- after_image
- created_at
- accepted_at
- completed_at
```

#### 3. `complaints` - الشكاوى
```sql
- id (PK)
- complaint_id (UNIQUE)
- report_id (FK)
- citizen_id (FK)
- complaint_text
- status (pending/resolved)
- created_at
- resolved_at
```

#### 4. `hidden_reports` - البلاغات المخفية
```sql
- id (PK)
- user_id (FK)
- report_id (FK)
- created_at
```

---

## 🔌 API Endpoints

### المصادقة (`api/auth.php`):
- `?action=login` - تسجيل الدخول
- `?action=register` - تسجيل حساب جديد
- `?action=get_user` - الحصول على بيانات مستخدم
- `?action=update_user` - تحديث بيانات مستخدم
- `?action=get_all_users` - جميع المستخدمين (إدارة)
- `?action=delete_user` - حذف مستخدم (إدارة)

### البلاغات (`api/reports.php`):
- `?action=create` - إنشاء بلاغ جديد
- `?action=get_all` - جميع البلاغات
- `?action=get_by_citizen` - بلاغات مواطن
- `?action=get_available` - البلاغات المتاحة (مقاولين)
- `?action=get_by_contractor` - بلاغات مقاول
- `?action=accept` - قبول بلاغ
- `?action=complete` - إتمام بلاغ
- `?action=hide` - إخفاء بلاغ
- `?action=delete` - حذف بلاغ (إدارة)

### الشكاوى (`api/complaints.php`):
- `?action=create` - إنشاء شكوى
- `?action=get_all` - جميع الشكاوى (إدارة)
- `?action=resolve` - حل شكوى (إدارة)

---

## 🚀 التنصيب والنشر

### الخطوات السريعة:

1. **فك ضغط الملفات**
2. **رفع على Hostinger** (public_html)
3. **إنشاء قاعدة بيانات** (phpMyAdmin)
4. **استيراد** `database.sql`
5. **تعديل** `config.php`
6. **الوصول للموقع**

لمزيد من التفاصيل، راجع:
- 📖 **INSTALLATION.md** - دليل كامل ومفصل
- ⚡ **QUICKSTART.md** - دليل سريع (5 دقائق)

---

## 🔐 الحسابات التجريبية

| النوع | البريد الإلكتروني | كلمة المرور |
|------|-------------------|-------------|
| 👤 مواطن | citizen@road.sa | 123456 |
| 👷 مقاول | contractor@road.sa | 123456 |
| ⚙️ مدير | admin@road.sa | admin123 |

⚠️ **مهم:** غيّر كلمات المرور بعد التنصيب!

---

## 🎨 التصميم

### الألوان:
- **الخلفية**: تدرج سماوي → كحلي
  - `#00b4d8` (Sky Blue)
  - `#0077b6` (Azure)
  - `#03045e` (Navy)

### التأثيرات:
- **Glassmorphism** (تأثير زجاجي)
- **Backdrop Blur** (ضبابية الخلفية)
- **Drop Shadows** (ظلال متدرجة)
- **Smooth Transitions** (انتقالات سلسة)

### الخطوط:
- **Cairo** (Google Fonts)
- دعم كامل للعربية

---

## 📊 الإحصائيات

المنصة تعرض إحصائيات حية:
- 📊 إجمالي البلاغات
- ✅ البلاغات المنجزة
- 🔄 قيد التنفيذ
- ⏳ قيد الانتظار

---

## 🔒 الأمان

### التدابير المطبقة:
- ✅ Password Hashing (bcrypt)
- ✅ Prepared Statements (SQL Injection Protection)
- ✅ Input Validation
- ✅ HTTPS Ready
- ✅ CORS Configuration
- ✅ File Upload Validation
- ✅ Session Management

---

## 📱 التوافقية

- ✅ **Desktop** - تصميم كامل
- ✅ **Tablet** - تصميم متجاوب
- ✅ **Mobile** - تصميم محمول

### المتصفحات المدعومة:
- Chrome / Edge (حديث)
- Firefox (حديث)
- Safari (حديث)

---

## 🐛 استكشاف الأخطاء

### مشاكل شائعة:

**❌ "لا يمكن الاتصال بقاعدة البيانات"**
- ✓ تحقق من `config.php`
- ✓ تأكد من بيانات الاتصال
- ✓ تحقق من وجود قاعدة البيانات

**❌ "خطأ 500"**
- ✓ تأكد من رفع مجلد `api/`
- ✓ تحقق من صلاحيات الملفات
- ✓ راجع error_log

**❌ "الصور لا ترفع"**
- ✓ أنشئ مجلد `uploads/`
- ✓ صلاحيات 755
- ✓ حجم الملف < 5MB

---

## 📝 الترخيص

هذا المشروع تم تطويره لمنطقة الباحة - المملكة العربية السعودية

© 2024 جميع الحقوق محفوظة

---

## 👨‍💻 التطوير

### المتطلبات للتطوير المحلي:
- XAMPP / WAMP / MAMP
- PHP 7.4+
- MySQL 5.7+
- محرر نصوص (VS Code)

### تشغيل محلي:
```bash
1. ضع الملفات في htdocs/
2. استورد database.sql
3. عدّل config.php
4. افتح localhost/road
```

---

## 🤝 المساهمة

نرحب بالمساهمات! لتحسين المشروع:
1. Fork المشروع
2. أنشئ فرع للميزة الجديدة
3. Commit التغييرات
4. Push للفرع
5. افتح Pull Request

---

## 📞 الدعم والمساعدة

للمساعدة:
1. راجع **INSTALLATION.md**
2. راجع **QUICKSTART.md**
3. تحقق من error_log
4. اتصل بالدعم الفني

---

## 🎉 شكر وتقدير

شكراً لاستخدام منصة ROAD!

نسعى لتحسين البنية التحتية في منطقة الباحة من خلال التكنولوجيا.

---

**🚀 ابدأ الآن مع ROAD!**
