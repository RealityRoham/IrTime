# شروع کار

همه‌چیز برای نصب، اجرا و تست IrTime روی سرور PocketMine-MP شما.

> نسخه‌ی انگلیسی: [Getting-Started.md](Getting-Started.md)

## پیش‌نیازها

| پیش‌نیاز | نسخه |
| --- | --- |
| PocketMine-MP | API `5.0.0` یا بالاتر |
| PHP | `8.1` یا بالاتر |
| ScoreHud (اختیاری) | `8.0.0` برای تگ‌های اسکوربورد |

## نصب

### از سورس

1. مخزن رو کلون یا دانلود کنید:
   ```bash
   git clone https://github.com/RealityRoham/IrTime.git
   ```
2. پوشه‌ی `IrTime/` رو داخل پوشه‌ی `plugins/` سرور کپی کنید:
   ```
   plugins/
   └── IrTime/
       ├── plugin.yml
       ├── resources/
       └── src/
   ```
3. سرور رو ری‌استارت کنید.

### ساخت فایل phar (پیشنهادی برای پروداکشن)

از ابزارهای ساخت phar مثل [DevTools](https://github.com/pmmp/DevTools) استفاده کنید.

## اولین اجرا

بعد از بوت سرور باید این پیام‌ها رو ببینید:

```
[Server] Real-time sync enabled: in-game day/night follows Asia/Tehran
[Server] IrTime v1.1.0 by RohaM activated
```

اگر ScoreHud نصب باشه این پیام هم اضافه می‌شه:

```
[Server] ScoreHud detected: {ir.time} and {ir.date} tags are now available
```

## تست

1. وارد سرور بشید و `/irtime` (یا `/irt`) رو بزنید.
2. فرم ساعت ایران باز می‌شه و تاریخ شمسی و ساعت تهران رو نشون می‌ده.
3. دکمه‌ی **⟳ بروزرسانی** رو بزنید — زمان باید یک ثانیه جلو بره.
4. اگر `time-sync.enabled` برابر `true` باشه، آسمان داخل بازی باید شبیه آسمان واقعی ایران باشه (شب واقعی = شب بازی، طلوع حدود ۶ صبح تهران).

## رفع اشکال سریع

| علامت | علت | راه‌حل |
| --- | --- | --- |
| پلاگین لود می‌شه ولی `/irtime` کاری نمی‌کنه | پلاگین دیگه‌ای دستور رو گرفته | `/plugins` رو چک کنید و تداخل دستورات رو پیدا کنید |
| تاریخ غلطه | سرور tzdata نداره | `tzdata` رو روی سیستم میزبان نصب/بروزرسانی کنید |
| تگ‌ها به‌صورت متن `{ir.time}` نمایش داده می‌شن | ScoreHud نصب یا فعال نیست | ScoreHud 8.0.0+ رو نصب کنید و ری‌استارت کنید |
| آسمان مدام فلر می‌زنه | `interval-seconds` خیلی کمه با دنیاهای سنگین | `time-sync.interval-seconds` رو به ۱۰ یا بیشتر برسونید |

## قدم بعدی

- تنظیم پلاگین در [Configuration.fa.md](Configuration.fa.md)
- اضافه‌کردن تگ‌های اسکوربورد با [ScoreHud-Integration.fa.md](ScoreHud-Integration.fa.md)
- استفاده از تقویم در پلاگین خودتون با [API-Reference.fa.md](API-Reference.fa.md)
