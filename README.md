# IrTime

<p align="center">
  <img src="https://img.shields.io/badge/PocketMine--MP-API%205.0.0-6a4c93?style=for-the-badge&logo=minecraft&logoColor=white" alt="PocketMine API 5">
  <img src="https://img.shields.io/badge/PHP-%3E%3D8.1-777bb3?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.1+">
  <img src="https://img.shields.io/badge/سازنده-RohaM-ff69b4?style=for-the-badge" alt="Author: RohaM">
  <img src="https://img.shields.io/badge/version-1.0.0-brightgreen?style=for-the-badge" alt="Version 1.0.0">
</p>

پلاگین **IrTime** ساعت و تاریخ دقیق و لحظه‌ای ایران را با یک **فرم زیبا و رنگی** داخل بازی نشان می‌دهد؛ کاملاً بر پایه‌ی تقویم جلالی و منطقه‌ی زمانی `Asia/Tehran`.

## ✨ امکانات

- 🕰 فرم گرافیکی اختصاصی برای دستور `/irtime`
- 📅 تاریخ دقیق شمسی (مثلاً `1405/09/30`) همراه با نام ماه به فارسی و انگلیسی
- 📌 نمایش روز هفته به فارسی (شنبه، یکشنبه، ...)
- ⏰ ساعت لحظه‌ای ایران با دقت ثانیه
- 🌐 نمایش خودکار اختلاف ساعت با UTC
- ⟳ دکمه‌ی **بروزرسانی** داخل فرم برای دیدن زمان جدید بدون بستن فرم
- 🎨 رنگ‌بندی و تزئینات کامل با کدهای رنگ ماینکرفت
- ⚡ بهینه و سبک — بدون Task و بدون مصرف منابع اضافه
- ♿ پشتیبانی کامل از کنسول (خروجی متنی) و همه‌ی بازیکن‌ها
- 🔒 محاسبه‌ی تقویم بدون هیچ وابستگی خارجی

## 📥 نصب

1. فایل `IrTime.phar` یا پوشه‌ی پروژه را در پوشه‌ی `plugins/` سرور PocketMine-MP قرار دهید.
2. سرور را ری‌استارت کنید.
3. داخل بازی دستور `/irtime` را بزنید.

## 🎮 دستورات

| دستور | نام مستعار | توضیح |
| --- | --- | --- |
| `/irtime` | `/irt` · `/iran-time` · `/tehtime` | باز کردن فرم ساعت و تاریخ ایران |

## 🔑 دسترسی

| پرمیشن | پیش‌فرض | توضیح |
| --- | --- | --- |
| `irtime.use` | همه | اجازه استفاده از دستور `/irtime` |

## 🧩 ساختار پروژه

```
IrTime/
├── plugin.yml
├── src/
│   └── RohaM/
│       └── IrTime/
│           ├── Loader.php
│           ├── command/
│           │   └── IrTimeCommand.php
│           ├── form/
│           │   ├── IrTimeForm.php
│           │   └── FormResponseListener.php
│           └── utils/
│               ├── JalaliConverter.php
│               └── TimeFormatter.php
```

## 🖼 پیش‌نمایش فرم

```
╔═══════════════════════════╗
   ⌛ ساعت رسمی ایران

   📅 تاریخ: 1405/09/30
   🗓 ماه: آذر (Azar)
   📌 روز هفته: شنبه
   ⏰ ساعت: 21:34:07
   🌐 منطقه زمانی: Asia/Tehran (UTC+03:30)

   ◈ ساخته شده توسط RohaM ◈
╚═══════════════════════════╝
```

## 📃 لایسنس

این پروژه تحت لایسنس [MIT](LICENSE) منتشر شده است.

---

ساخته شده با ❤️ توسط **[RohaM](https://github.com/RealityRoham)**
