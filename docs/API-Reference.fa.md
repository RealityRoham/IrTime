# مرجع API

مرجع کامل API عمومی که پلاگین‌های دیگه می‌تونن استفاده کنن. همه‌ی متدها استاتیک هستن و بعد از فعال بودن IrTime از هر پلاگینی قابل فراخوانی هستن.

> نسخه‌ی انگلیسی: [API-Reference.md](API-Reference.md)

## کلاس

```php
RohaM\IrTime\api\IrTimeAPI
```

IrTime رو به‌عنوان وابستگی در `plugin.yml` پلاگین خودتون معرفی کنید:

```yaml
depend: ["IrTime"]       # وابستگی سخت
# یا
softdepend: ["IrTime"]   # وابستگی اختیاری
```

و در کد موجود بودنش رو چک کنید:

```php
$irTime = $this->getServer()->getPluginManager()->getPlugin("IrTime");
if ($irTime === null || !$irTime->isEnabled()) {
    return;
}
```

## متدها

### تاریخ‌ها

| متد | خروجی | مثال |
| --- | --- | --- |
| `getDate(string $separator = "/")` | `string` | `1405/09/30` |
| `getDateTime(string $separator = "/")` | `string` | `1405/09/30 - 21:34:07` |
| `getJalaliDate()` | `array{year: int, month: int, day: int}` | `["year" => 1405, ...]` |
| `getJalaliYear()` | `int` | `1405` |
| `getJalaliMonth()` | `int` | `9` |
| `getJalaliDay()` | `int` | `30` |

### زمان‌ها

| متد | خروجی | مثال |
| --- | --- | --- |
| `getTime()` | `string` (قالب `H:i:s`، تهران) | `21:34:07` |
| `getTimezoneLabel()` | `string` | `Asia/Tehran (UTC+03:30)` |
| `getGameTicksForRealTime()` | `int` | `15667` — تیک ماینکرفت متناظر با ساعت واقعی ایران |

### اسم‌ها

| متد | خروجی | مثال |
| --- | --- | --- |
| `getMonthNameEn(int $month)` | `string` | `Azar` |
| `getMonthNameFa(int $month)` | `string` | `آذر` |
| `getDayNameEn(int $isoDay)` | `string` | `Sunday` |
| `getDayNameFa(int $isoDay)` | `string` | `یکشنبه` |

نکته‌ها:

- مقدار `$month` باید بین `1` تا `12` و `$isoDay` بین `1` تا `7` باشه (طبق PHP `format("N")`: دوشنبه = ۱، یکشنبه = ۷). مقادیر خارج از بازه خروجی `Unknown` / `نامشخص` می‌دن.
- متدهای اسم فارسی به این دلیل وجود دارن که IrTime یک پلاگین *تقویم جلالی* هست — این ترجمه‌ها بخشی از داده‌های پلاگین هستن و برای سرورهای فارسی‌زبان کاربردی هستن.

## مثال: نمایش تاریخ ایران در پلاگین شما

```php
use RohaM\IrTime\api\IrTimeAPI;

public function onJoin(PlayerJoinEvent $event): void {
    $player = $event->getPlayer();
    $player->sendMessage(
        TextFormat::AQUA . "Today is " .
        TextFormat::WHITE . IrTimeAPI::getDate() .
        TextFormat::AQUA . " (" . IrTimeAPI::getDayNameEn((int) date("N")) . ")"
    );
}
```

## مثال: ساخت تگ ScoreHud خودتان با مقادیر ما

```php
use Ifera\ScoreHud\event\TagsResolveEvent;
use Ifera\ScoreHud\scoreboard\ScoreTag;
use RohaM\IrTime\api\IrTimeAPI;

public function onTagResolve(TagsResolveEvent $event): void {
    if ($event->getTag()->getName() === "myplugin.jalali") {
        $event->getTag()->setValue(IrTimeAPI::getDate());
    }
}
```

## ثابت‌ها

داده‌های تقویم در کلاس `RohaM\IrTime\utils\JalaliConverter` هم در دسترس هستن:

- `JalaliConverter::MONTH_NAMES_FA` / `MONTH_NAMES_EN` — اسم ۱۲ ماه
- `JalaliConverter::DAY_NAMES_FA` / `DAY_NAMES_EN` — اسم روزهای هفته با کلید روز ISO از `1` تا `7`

---

برگرد به [Getting-Started.fa.md](Getting-Started.fa.md) یا برو سراغ [ScoreHud-Integration.fa.md](ScoreHud-Integration.fa.md).
