# 🌾 مزرعة الأمل - Smart Farm Irrigation Management System

نظام ويب متكامل لإدارة أنظمة الري الزراعية الذكية مع واجهة عربية جميلة وسهلة الاستخدام.

**اللغة:** العربية | **النوع:** Full-Stack Web Application | **الترخيص:** MIT

---

## ⭐ الميزات الرئيسية

✅ **نظام إدارة شامل:**
- إدارة المحاصيل والقطع الزراعية
- مراقبة المستشعرات (رطوبة التربة، كاشف المطر)
- التحكم بالمضخات والمحركات

✅ **نظام ذكي:**
- وضع يدوي وتلقائي
- إدارة الأسمدة والجدولة
- نظام تقارير شامل

✅ **تصميم متجاوب:**
- متوافق مع جميع الأجهزة (320px - 4K)
- قائمة hamburger على الهواتف الذكية
- تجربة سلسة على الأجهزة اللوحية وسطح المكتب

✅ **أمان متقدم:**
- مصادقة قائمة على الرموز (Token-based)
- تشفير كلمات المرور (Bcrypt)
- حماية من SQL Injection
- CORS محمية

✅ **واجهة عربية احترافية:**
- دعم كامل للعربية (RTL)
- تصميم عصري وحديث
- رموز وأيقونات واضحة

---

## 🚀 البدء السريع

### المتطلبات
- **PHP:** 7.4 أو أحدث
- **MySQL/MariaDB:** 5.7 أو أحدث
- **Apache/Nginx:** أي إصدار حديث
- **XAMPP:** (اختياري للتطوير المحلي)

### التثبيت

#### 1. استنساخ المستودع
```bash
git clone https://github.com/yourusername/farm-hope.git
cd farm-hope
```

#### 2. إعداد قاعدة البيانات

**الطريقة A - phpMyAdmin:**
```
1. افتح http://localhost/phpmyadmin
2. اضغط Import
3. اختر backend/smart_irrigation.sql
4. اضغط Go
```

**الطريقة B - Command Line:**
```bash
mysql -u root -p < backend/smart_irrigation.sql
```

#### 3. إعداد الاتصال (اختياري)

أنشئ ملف `.env` في مجلد `backend/`:
```env
DB_HOST=localhost
DB_USER=root
DB_PASS=your_password
DB_NAME=smart_irrigation
DB_PORT=3306
```

#### 4. تشغيل الموقع

- **محلي:** `http://localhost/farm-hope`
- **إنتاجي:** أرفع الملفات إلى الخادم

---

## 🔑 بيانات الدخول الافتراضية

```
👤 اسم المستخدم: admin
🔐 كلمة المرور: 123456789
```

> ⚠️ **تغيير حتمي:** غير كلمة المرور الافتراضية فوراً بعد التثبيت!

---

## 📱 دعم الأجهزة

| الحجم | الجهاز | التوافق |
|------|--------|---------|
| 320-480px | هاتف ذكي | ✅ كامل |
| 481-767px | هاتف كبير | ✅ كامل |
| 768-1023px | تابلت | ✅ كامل |
| 1024px+ | سطح المكتب | ✅ كامل |

اختبر الاستجابة: `F12` → `Ctrl + Shift + M` في المتصفح

---

## 🏗️ هيكل المشروع

```
farm-hope/
├── index.html                    # صفحة تسجيل الدخول
├── pages/
│   ├── dashboard.html           # لوحة التحكم
│   ├── fertilizers.html         # إدارة الأسمدة
│   ├── plot.html                # إدارة القطع
│   └── reports.html             # التقارير
├── assets/
│   ├── css/styles.css           # التنسيق (2984 سطر)
│   ├── js/script.js             # JavaScript (2332 سطر)
│   └── images/                  # الصور والأيقونات
├── backend/
│   ├── config/db.php            # إعدادات قاعدة البيانات
│   ├── auth/
│   │   ├── login.php            # نقطة تسجيل الدخول
│   │   └── logout.php           # تسجيل الخروج
│   ├── api/
│   │   ├── getStatus.php        # حالة الأجهزة
│   │   ├── getSensors.php       # قراءات المستشعرات
│   │   ├── motorControl.php     # التحكم بالمحرك
│   │   ├── pumpControl.php      # التحكم بالمضخة
│   │   ├── updateSensors.php    # تحديث المستشعرات
│   │   └── espCommand.php       # أوامر ESP32
│   ├── middleware/auth.php      # التحقق من الرمز
│   └── smart_irrigation.sql     # مخطط قاعدة البيانات
├── .github/copilot-instructions.md  # توجيهات المطورين
├── .gitignore                   # ملفات Git المستثناة
└── README.md                    # هذا الملف
```

---

## 🔌 API Endpoints

جميع الطلبات تتطلب رمز مصادقة: `Authorization: Bearer TOKEN`

### المصادقة
| الطريقة | النقطة | الوصف |
|--------|--------|-------|
| POST | `/backend/auth/login.php` | تسجيل الدخول |
| GET | `/backend/auth/logout.php` | تسجيل الخروج |

### البيانات
| الطريقة | النقطة | الوصف |
|--------|--------|-------|
| GET | `/backend/api/getStatus.php` | حالة الأجهزة |
| GET | `/backend/api/getSensors.php` | قراءات المستشعرات |
| POST | `/backend/api/updateSensors.php` | تحديث المستشعرات |

### التحكم
| الطريقة | النقطة | الوصف |
|--------|--------|-------|
| POST | `/backend/api/motorControl.php` | التحكم بالمحرك |
| POST | `/backend/api/pumpControl.php` | التحكم بالمضخة |
| POST | `/backend/api/espCommand.php` | أوامر ESP32 |

---

## 🧪 الاختبار

### اختبار تسجيل الدخول
```bash
curl -X POST http://localhost/farm-hope/backend/auth/login.php \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"123456789"}'
```

### اختبار الاتصال
افتح: `http://localhost/farm-hope/test_connection.php`

---

## 🔒 الأمان

✅ **تم تطبيق:**
- مصادقة قائمة على الرموز
- تشفير كلمات المرور
- معالجة آمنة للمدخلات
- حماية من SQL Injection
- CORS محمية

⚠️ **يجب القيام به:**
- [ ] تغيير كلمة المرور الافتراضية
- [ ] تفعيل HTTPS في الإنتاج
- [ ] تحديث قاعدة المستخدمين
- [ ] إضافة معدل تحديد الطلبات (Rate Limiting)

---

## 📚 التوثيق

- [📖 دليل البدء السريع](START_HERE.md)
- [⚡ تعليمات الإصلاع السريع](QUICK_FIX.md)
- [📱 دليل الاستجابة](RESPONSIVE_TESTING.md)
- [🤖 توجيهات المطورين](.github/copilot-instructions.md)

---

## 🛠️ المتغيرات البيئية

أنشئ ملف `.env` في `backend/`:

```env
# قاعدة البيانات
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=smart_irrigation
DB_PORT=3306

# الخادم (اختياري)
SERVER_HOST=localhost
SERVER_PORT=80
```

---

## 🤝 المساهمة

نرحب بالمساهمات! للمساهمة:

1. Fork المستودع
2. أنشئ فرع للميزة (`git checkout -b feature/amazing-feature`)
3. Commit التغييرات (`git commit -m 'Add amazing feature'`)
4. Push للفرع (`git push origin feature/amazing-feature`)
5. افتح Pull Request

---

## 📊 الإحصائيات

| المقياس | القيمة |
|---------|--------|
| **سطور الكود** | ~5,000 |
| **ملفات HTML** | 5 |
| **ملفات PHP** | 12 |
| **جداول قاعدة البيانات** | 7 |
| **Endpoints API** | 8 |
| **استجابة الجهاز** | 4 breakpoints |
| **توافق المتصفح** | آخر إصدارين |

---

## 🐛 الأخطاء والمشاكل

للإبلاغ عن مشكلة:

1. افتح [Issues](../../issues)
2. اختر قالب المشكلة
3. وصف المشكلة بالتفصيل
4. أرفق لقطات شاشة

---

## 📞 الدعم

إذا واجهت مشاكل:

1. **تحقق من:** [QUICK_FIX.md](QUICK_FIX.md)
2. **اختبر الاتصال:** `test_connection.php`
3. **افتح مركز المساعدة:** `help.html`
4. **اقرأ التوثيق:** [START_HERE.md](START_HERE.md)

---

## 📝 السجل

### v1.0.0 (2026-01-31)
- ✅ إطلاق النسخة الأولى
- ✅ نظام إدارة شامل
- ✅ تصميم متجاوب
- ✅ أمان متقدم
- ✅ توثيق كامل

---

## 📄 الترخيص

هذا المشروع مرخص تحت [MIT License](LICENSE) - انظر ملف LICENSE للمزيد من التفاصيل.

---

## 👨‍💼 المؤلف

**مزرعة الأمل**
- 🌐 الموقع: [farm-hope.local](http://localhost/farm-hope)
- 📧 البريد: support@farm-hope.local
- 🔗 GitHub: [@yourusername](https://github.com/yourusername)

---

## 🙏 شكر وتقدير

شكر خاص إلى:
- فريق المطورين
- المساهمين
- المستخدمين الذين اختبروا النظام

---

## 🌟 دعم المشروع

إذا أعجبك المشروع، يرجى:
- ⭐ إضافته إلى المفضلة
- 🔀 نسخه (Fork)
- 🐦 مشاركته على وسائل التواصل

---

**صُنع بـ ❤️ لـ إدارة الأنظمة الزراعية الذكية**

🌾 **مزرعة الأمل** 🌾
