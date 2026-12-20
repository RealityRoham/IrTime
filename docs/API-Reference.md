# API Reference

Complete reference of the public API other plugins can consume. All methods are static and safe to call from any plugin once IrTime is enabled.

> Persian version: [API-Reference.fa.md](API-Reference.fa.md)

## Class

```php
RohaM\IrTime\api\IrTimeAPI
```

Declare IrTime as a dependency in your `plugin.yml`:

```yaml
depend: ["IrTime"]       # hard dependency
# or
softdepend: ["IrTime"]   # optional dependency
```

And check availability in code:

```php
$irTime = $this->getServer()->getPluginManager()->getPlugin("IrTime");
if ($irTime === null || !$irTime->isEnabled()) {
    return;
}
```

## Methods

### Dates

| Method | Returns | Example |
| --- | --- | --- |
| `getDate(string $separator = "/")` | `string` | `1405/09/30` |
| `getDateTime(string $separator = "/")` | `string` | `1405/09/30 - 21:34:07` |
| `getJalaliDate()` | `array{year: int, month: int, day: int}` | `["year" => 1405, ...]` |
| `getJalaliYear()` | `int` | `1405` |
| `getJalaliMonth()` | `int` | `9` |
| `getJalaliDay()` | `int` | `30` |

### Times

| Method | Returns | Example |
| --- | --- | --- |
| `getTime()` | `string` (`H:i:s`, Asia/Tehran) | `21:34:07` |
| `getTimezoneLabel()` | `string` | `Asia/Tehran (UTC+03:30)` |
| `getGameTicksForRealTime()` | `int` | `15667` — the Minecraft ticks matching the current real Iran time |

### Names

| Method | Returns | Example |
| --- | --- | --- |
| `getMonthNameEn(int $month)` | `string` | `Azar` |
| `getMonthNameFa(int $month)` | `string` | `آذر` |
| `getDayNameEn(int $isoDay)` | `string` | `Sunday` |
| `getDayNameFa(int $isoDay)` | `string` | `یکشنبه` |

Notes:

- `$month` must be `1..12`, `$isoDay` must be `1..7` (PHP `format("N")`: Monday = 1, Sunday = 7). Out-of-range values return `Unknown` / `نامشخص`.
- The Persian name lookups exist because IrTime is a *Jalali* calendar plugin — the translations are part of its data and useful for Persian-language servers.

## Example: showing Iran date in your plugin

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

## Example: registering your own ScoreHud tag with our values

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

## Constants

The underlying calendar data also lives in `RohaM\IrTime\utils\JalaliConverter`:

- `JalaliConverter::MONTH_NAMES_FA` / `MONTH_NAMES_EN` — the 12 month names
- `JalaliConverter::DAY_NAMES_FA` / `DAY_NAMES_EN` — weekday names keyed by ISO day `1..7`

---

Back to [Getting-Started.md](Getting-Started.md) or see [ScoreHud-Integration.md](ScoreHud-Integration.md).
