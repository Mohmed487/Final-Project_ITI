# 🎯 مشروع Job Board - جاهز للتشغيل!

## الملفات الجاهزة

### ✅ قاعدة البيانات
- **database/job_board.sql** - ملف SQL كامل للاستيراد
- يحتوي على: 3 جداول + 5 مستخدمين + 3 وظائف
- كلمة المرور لجميع الحسابات: **password123**

### ✅ إعدادات Laravel
- ملف `.env` مُعدّ للعمل مع MySQL
- النماذج (Models) مُحدّثة
- المتحكمات (Controllers) جاهزة
- المسارات (Routes) مُعدّة
- العروض (Views) مُصممة

## خطوات التشغيل

### 1. قاعدة البيانات
```
1. تشغيل XAMPP (Apache + MySQL)
2. فتح phpMyAdmin: http://localhost/phpmyadmin
3. استيراد: database/job_board.sql
```

### 2. تشغيل الخادم
```bash
cd "D:\WorkStation\ITI_Final\job-board"
C:\xampp\php\php.exe artisan serve
```

### 3. زيارة الموقع
```
http://localhost:8000
```

## اختبار الإعداد
```bash
# اختبار سريع للإعداد
C:\xampp\php\php.exe test_setup.php
```

## الحسابات التجريبية
- **Admin**: admin@jobboard.com / password123
- **Employer**: employer@techsolutions.com / password123  
- **Candidate**: candidate@example.com / password123

---
## 🚀 المشروع جاهز تماماً!

**غداً نكمل تطوير الميزات المتقدمة والواجهات.**

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
