# 🤝 دليل المساهمة - مزرعة الأمل

شكراً لاهتمامك بالمساهمة في مشروع مزرعة الأمل! نرحب بجميع المساهمات.

---

## 🚀 كيفية المساهمة

### 1. Fork المستودع

```bash
# انسخ المستودع
git clone https://github.com/yourusername/farm-hope.git
cd farm-hope
```

### 2. أنشئ فرع جديد

```bash
# انشئ فرع للميزة الجديدة
git checkout -b feature/your-feature-name

# أو للإصلاح
git checkout -b fix/bug-name
```

### 3. قم بالتغييرات

```bash
# قم بالتعديلات المطلوبة
# واختبرها محلياً
```

### 4. Commit التغييرات

```bash
# أضف الملفات
git add .

# Commit مع رسالة واضحة
git commit -m "feat: add new feature"
```

### 5. Push والفرع

```bash
# ارفع التغييرات
git push origin feature/your-feature-name
```

### 6. افتح Pull Request

- اذهب إلى المستودع الأصلي
- اضغط "New Pull Request"
- اختر الفرع الخاص بك
- اكتب وصف مفصل للتغييرات

---

## 📋 معايير المساهمة

### قواعد الكود

✅ **نعم:**
```javascript
// أسماء واضحة والتعليقات
function handleUserLogin(username, password) {
    // التحقق من المدخلات
    if (!username || !password) {
        return false;
    }
    // معالجة آمنة
}
```

❌ **لا:**
```javascript
// أسماء غير واضحة
function fn(a, b) {
    if (!a || !b) return 0;
}
```

### نمط الكود

- **JavaScript:** استخدم `camelCase` للدوال والمتغيرات
- **PHP:** استخدم `snake_case` أو `camelCase`
- **CSS:** استخدم `-` للفئات (BEM)
- **HTML:** استخدم `data-` للسمات المخصصة

### التعليقات

```javascript
// تعليقات قصيرة للأسطر
const token = generateToken(); // رمز جلسة المستخدم

/**
 * وصف الدالة
 * @param {string} username - اسم المستخدم
 * @param {string} password - كلمة المرور
 * @returns {boolean} - نتيجة التحقق
 */
function validateLogin(username, password) {
    // الكود هنا
}
```

---

## 🔒 الأمان

### قبل المساهمة

- ❌ لا تضمن كلمات مرور حقيقية
- ❌ لا تضمن مفاتيح API أو tokens
- ❌ لا تضمن بيانات شخصية
- ✅ استخدم `.env` وأضفه إلى `.gitignore`

### فحص الأمان

```bash
# تحقق من الملفات قبل الـ commit
grep -r "password" .
grep -r "token" .
grep -r "secret" .
```

---

## ✅ الاختبار

### قبل Commit

```bash
# تأكد من أن الموقع يعمل
http://localhost/farm-hope

# اختبر تسجيل الدخول
# استخدم: admin / 123456789

# افتح اختبار الاتصال
http://localhost/farm-hope/test_connection.php

# اختبر الاستجابة
# F12 → Ctrl + Shift + M
```

### الأجهزة المختلفة

- [ ] هاتف ذكي (320px)
- [ ] هاتف كبير (480px)
- [ ] تابلت (768px)
- [ ] سطح المكتب (1024px+)

---

## 📝 رسائل Commit

استخدم نمط [Conventional Commits](https://www.conventionalcommits.org/):

```bash
# ميزة جديدة
git commit -m "feat: add new dashboard widget"

# إصلاح خطأ
git commit -m "fix: resolve login validation bug"

# تحسين الأداء
git commit -m "perf: optimize database queries"

# توثيق
git commit -m "docs: update README"

# تنسيق
git commit -m "style: format CSS code"

# اختبارات
git commit -m "test: add login tests"

# إعادة هيكلة
git commit -m "refactor: reorganize API structure"
```

---

## 📦 الملفات الهامة

لا تعدل هذه الملفات بدون إذن:

```
⚠️ backend/config/db.php - إعدادات الاتصال
⚠️ backend/smart_irrigation.sql - مخطط قاعدة البيانات
⚠️ .gitignore - ملفات Git
```

يمكنك تعديل:

```
✅ assets/css/styles.css - CSS
✅ assets/js/script.js - JavaScript
✅ pages/*.html - صفحات HTML
✅ backend/api/*.php - API endpoints
```

---

## 🐛 الإبلاغ عن الأخطاء

### افتح Issue

1. اذهب إلى [Issues](../../issues)
2. اضغط "New Issue"
3. اختر القالب المناسب

### معلومات كاملة

```markdown
**الوصف:**
[وصف واضح للمشكلة]

**خطوات التكرار:**
1. اذهب إلى...
2. اضغط على...
3. سترى...

**السلوك المتوقع:**
[ما يجب أن يحدث]

**السلوك الفعلي:**
[ما يحدث فعلاً]

**لقطات شاشة:**
[إن أمكن]

**البيئة:**
- المتصفح: Chrome 90
- النظام: Windows 10
- الجهاز: جهاز سطح مكتب
```

---

## 💡 اقتراحات التحسينات

### افتح Discussion

1. اذهب إلى [Discussions](../../discussions)
2. ابدأ نقاشاً جديداً
3. اشرح الفكرة بالتفصيل

---

## 📚 معلومات إضافية

### التطوير المحلي

```bash
# تثبيت الملفات
git clone https://github.com/yourusername/farm-hope.git
cd farm-hope

# تشغيل XAMPP محلياً
# ابدأ Apache و MySQL

# استيراد قاعدة البيانات
mysql -u root < backend/smart_irrigation.sql

# افتح الموقع
http://localhost/farm-hope
```

### الهيكل

```
farm-hope/
├── pages/         # صفحات HTML
├── assets/        # CSS و JavaScript
├── backend/       # PHP و قاعدة البيانات
└── README.md      # هذا الملف
```

---

## ⭐ قوائم التحقق

### قبل تقديم Pull Request

- [ ] الكود يعمل محلياً
- [ ] لا توجد أخطاء في Console
- [ ] الاستجابة تعمل على جميع الأجهزة
- [ ] لا توجد بيانات حساسة
- [ ] التعليقات واضحة
- [ ] الرسالة واضحة ومحددة

### المراجع

- [ ] لا يوجد conflicts
- [ ] الكود يتبع معايير المشروع
- [ ] الاختبارات تمر
- [ ] التوثيق محدثة

---

## 🎯 أولويات المساهمة

### عالية الأولوية 🔴
- تحسينات الأمان
- إصلاح الأخطاء الحرجة
- تحسينات الأداء

### متوسطة الأولوية 🟡
- ميزات جديدة
- تحسينات الواجهة
- توثيق محسّن

### منخفضة الأولوية 🟢
- تحسينات التنسيق
- تعليقات بديلة
- أمثلة إضافية

---

## 🏆 أفضل الممارسات

### الكود النظيف

```javascript
// ✅ جيد
function authenticateUser(email, password) {
    // تحقق من المدخلات
    // سجل في قاعدة البيانات
    // أرجع النتيجة
}

// ❌ سيء
function fn(e, p) {
    // معالجة معقدة
}
```

### الأداء

- استخدم `async/await` بدلاً من callbacks
- تجنب الحلقات غير الضرورية
- استخدم `let` و `const` بدلاً من `var`

### الاختبار

```bash
# اختبر محلياً قبل الـ Push
# استخدم Lighthouse للأداء
# تحقق من WCAG للنسبة المئوية
```

---

## 🤝 الدعم المجتمعي

- 🔗 شارك الأسئلة في [Discussions](../../discussions)
- 🐛 أبلغ عن الأخطاء في [Issues](../../issues)
- ⭐ أضف النجم إذا أعجبك المشروع

---

## 📞 التواصل

- 📧 البريد: support@farm-hope.local
- 🔗 GitHub: [@yourusername](https://github.com/yourusername)
- 🌐 الموقع: [farm-hope.local](http://localhost/farm-hope)

---

## 🎉 شكراً!

شكراً لمساهمتك في تحسين مزرعة الأمل!

**تذكر:** كل مساهمة مهمة، بغض النظر عن حجمها.

---

**Happy Contributing! 🚀**
