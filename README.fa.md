<p align="center">
  <img src="assets/banner.png" alt="IrTime banner" width="700">
</p>

<h1 align="center">IrTime</h1>

<p align="center">
  <strong>ساعت دقیق ایران و تاریخ شمسی — داخل یک فرم زیبا در بازی.</strong><br>
  پلاگین بهینه و بدون وابستگی برای PocketMine-MP 5 — ساخته‌ی <a href="https://github.com/RealityRoham">RohaM</a>.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PocketMine--MP-API%205.0.0-6a4c93?style=flat-square&logo=minecraft&logoColor=white" alt="PocketMine API 5">
  <img src="https://img.shields.io/badge/PHP-%3E%3D8.1-777bb3?style=flat-square&logo=php&logoColor=white" alt="PHP 8.1+">
  <img src="https://img.shields.io/badge/version-1.1.0-brightgreen?style=flat-square" alt="Version">
  <img src="https://img.shields.io/badge/سازنده-RohaM-ff69b4?style=flat-square" alt="Author">
  <img src="https://img.shields.io/badge/لایسنس-MIT-blue?style=flat-square" alt="License">
</p>

> این سند به **[انگلیسی](README.md)** هم موجود هست.

---

## فهرست مطالب

- [امکانات](#امکانات)
- [نصب](#نصب)
- [دستورات و دسترسی‌ها](#دستورات-و-دسترسیها)
- [پیش‌نمایش فرم](#پیشنمایش-فرم)
- [تنظیمات](#تنظیمات)
- [اتصال به ScoreHud](#اتصال-به-scorehud)
- [برای توسعه‌دهنده‌ها (API)](#برای-توسعهدهندهها-api)
- [مستندات](#مستندات)
- [مشارکت](#مشارکت)
- [لایسنس](#لایسنس)

## امکانات

- **فرم `/irtime`** — فرم رنگی و زیبا داخل بازی با دکمه‌ی بروزرسانی زنده
- **تاریخ دقیق شمسی** (مثلاً `1405/09/30`) همراه با نام ماه و روز هفته
- **ساعت دقیق ایران** با دقت ثانیه (`Asia/Tehran`)
- **هم‌زمانی شب و روز با دنیای واقعی** — طلوع، ظهر، غروب و نیمه‌شب بازی دقیقاً با ساعت ایران یکی می‌شه (قابل خاموش/روشن در تنظیمات)
- **تگ‌های ScoreHud** — تگ‌های `{ir.time}` و `{ir.date}` روی اسکوربورد وقتی [ScoreHud](https://github.com/Ifera/ScoreHud) نصب باشه
- **API عمومی** — پلاگین‌های دیگه می‌تونن از طریق `IrTimeAPI` از تاریخ و ساعت استفاده کنن
- **بهینه** — بدون حلقه‌های سنگین، بدون وابستگی خارجی، الگوریتم تقویم با تاریخ‌های مرجع تست شده
- کدنویسی تمیز و بدون کامنت

## نصب

1. پوشه‌ی پلاگین (یا فایل `IrTime.phar`) رو داخل پوشه‌ی `plugins/` سرور قرار بدید.
2. سرور رو ری‌استارت کنید.
3. داخل بازی دستور `/irtime` رو بزنید.

## دستورات و دسترسی‌ها

| دستور | نام مستعار | توضیح |
| --- | --- | --- |
| `/irtime` | `/irt`، `/iran-time`، `/tehtime` | باز کردن فرم ساعت و تاریخ ایران |

| دسترسی | پیش‌فرض | توضیح |
| --- | --- | --- |
| `irtime.use` | همه | استفاده از دستور `/irtime` |

## پیش‌نمایش فرم

```
+---------------------------------+
|                                 |
|       Official Iran Time        |
|                                 |
|   Date: 1405/09/30              |
|   Month: Azar                   |
|   Weekday: Sunday               |
|   Time: 21:34:07                |
|   Timezone: Asia/Tehran         |
|      (UTC+03:30)                |
|                                 |
|        Crafted by RohaM         |
|                                 |
|   [ Refresh ]   [ Close ]       |
|                                 |
+---------------------------------+
```

فرم فقط از کدهای رنگ ماینکرفت و متن ساده استفاده می‌کنه — بدون ایموجی و علائم تزئینی — تا روی هر کلاینت بدراک و هر فونت‌پکی یکسان نمایش داده بشه.

## تنظیمات

`resources/config.yml`:

```yaml
time-sync:
  # هم‌زمانی ساعت شب و روز بازی با ساعت واقعی ایران
  enabled: true

  # فاصله‌ی هر بار هم‌زمانی با زمان واقعی (ثانیه)
  interval-seconds: 5

scorehud:
  # فاصله‌ی بروزرسانی تگ‌های {ir.time} و {ir.date} (ثانیه)
  update-period-seconds: 1
```

وقتی `time-sync.enabled` برابر `true` باشه، ساعت داخل بازی قفل روی ساعت واقعی ایران می‌شه — طلوع (۶ صبح)، ظهر، غروب (۱۸) و نیمه‌شب همه با واقعیت یکی هستن. برای ساعت عادی ماینکرفت، مقدار رو `false` کنید.

## اتصال به ScoreHud

با نصب [ScoreHud v8](https://github.com/Ifera/ScoreHud)، تگ‌ها رو در هر خط از `scorehud.yml` اضافه کنید:

```yaml
default-board:
- "§bDate: §f{ir.date}"
- "§aTime: §f{ir.time}"
- "§dOnline: {scorehud.online}"
```

راهنمای کامل: [docs/ScoreHud-Integration.fa.md](docs/ScoreHud-Integration.fa.md)

## برای توسعه‌دهنده‌ها (API)

هر پلاگین PocketMine می‌تونه بدون دست‌زدن به بخش‌های داخلی از IrTime استفاده کنه:

```php
use RohaM\IrTime\api\IrTimeAPI;

$date  = IrTimeAPI::getDate();        // 1405/09/30
$time  = IrTimeAPI::getTime();        // 21:34:07
$both  = IrTimeAPI::getDateTime();    // 1405/09/30 - 21:34:07
$year  = IrTimeAPI::getJalaliYear();  // 1405
$month = IrTimeAPI::getMonthNameFa(9);// آذر
$ticks = IrTimeAPI::getGameTicksForRealTime(); // تیک فعلی ماینکرفت بر اساس ساعت واقعی
```

مرجع کامل: [docs/API-Reference.fa.md](docs/API-Reference.fa.md)

## مستندات

| سند | توضیح |
| --- | --- |
| [شروع کار](docs/Getting-Started.fa.md) | نصب، اجرا و تست پلاگین |
| [تنظیمات](docs/Configuration.fa.md) | توضیح تمام کلیدهای تنظیمات |
| [مرجع API](docs/API-Reference.fa.md) | مرجع کامل `IrTimeAPI` |
| [اتصال به ScoreHud](docs/ScoreHud-Integration.fa.md) | راه‌اندازی تگ‌های اسکوربورد |

نسخه‌ی **انگلیسی** هر سند هم موجود هست (`*.md`).

## مشارکت

مشارکت‌ها خوش‌آمد هستن — اول [CONTRIBUTING.fa.md](CONTRIBUTING.fa.md) رو بخونید. باگ پیدا کردید؟ یک [ایسو](https://github.com/RealityRoham/IrTime/issues) باز کنید.

## لایسنس

منتشر شده تحت [لایسنس MIT](LICENSE) — Copyright (c) 2026 RohaM.

---

<p align="center">
  <sub>ساخته شده توسط <a href="https://github.com/RealityRoham">RohaM</a></sub>
</p>
