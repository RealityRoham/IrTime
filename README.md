<p align="center">
  <img src="assets/banner.png" alt="IrTime banner" width="700">
</p>

<h1 align="center">IrTime</h1>

<p align="center">
  <strong>Exact Iran time & Jalali date — inside a beautiful in-game form.</strong><br>
  A clean, optimized, zero-dependency PocketMine-MP 5 plugin by <a href="https://github.com/RealityRoham">RohaM</a>.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PocketMine--MP-API%205.0.0-6a4c93?style=flat-square&logo=minecraft&logoColor=white" alt="PocketMine API 5">
  <img src="https://img.shields.io/badge/PHP-%3E%3D8.1-777bb3?style=flat-square&logo=php&logoColor=white" alt="PHP 8.1+">
  <img src="https://img.shields.io/badge/version-1.1.0-brightgreen?style=flat-square" alt="Version">
  <img src="https://img.shields.io/badge/author-RohaM-ff69b4?style=flat-square" alt="Author">
  <img src="https://img.shields.io/badge/license-MIT-blue?style=flat-square" alt="License">
</p>

---

## Table of Contents

- [Features](#features)
- [Installation](#installation)
- [Commands & Permissions](#commands--permissions)
- [Form Preview](#form-preview)
- [Configuration](#configuration)
- [ScoreHud Integration](#scorehud-integration)
- [For Developers (API)](#for-developers-api)
- [Documentation](#documentation)
- [Contributing](#contributing)
- [License](#license)

## Features

- **`/irtime` form** — a rich, colored in-game form with a live refresh button
- **Exact Jalali date** (e.g. `1405/09/30`) with month and weekday names
- **Exact Iran clock** with second precision (`Asia/Tehran`)
- **Real-time day/night sync** — Minecraft sunrise, noon, dusk and midnight follow the real Iran clock (toggleable in config)
- **ScoreHud tags** — `{ir.time}` and `{ir.date}` on any scoreboard when [ScoreHud](https://github.com/Ifera/ScoreHud) is installed
- **Public API** — other plugins can consume the date/time through `IrTimeAPI`
- **Optimized** — no busy loops, no external dependencies, calendar math verified against reference dates
- Zero-comment, PSR-friendly codebase

## Installation

1. Drop the plugin folder (or `IrTime.phar`) into your server's `plugins/` directory.
2. Restart the server.
3. Run `/irtime` in-game.

## Commands & Permissions

| Command | Aliases | Description |
| --- | --- | --- |
| `/irtime` | `/irt`, `/iran-time`, `/tehtime` | Open the Iran time & Jalali date form |

| Permission | Default | Description |
| --- | --- | --- |
| `irtime.use` | everyone | Use the `/irtime` command |

## Form Preview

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

The form uses Minecraft color codes only — no emoji, no decorative symbols, so it renders identically on every Bedrock client and font pack.

## Configuration

`resources/config.yml`:

```yaml
time-sync:
  # Sync the Minecraft day/night clock with real Iran time.
  enabled: true

  # How often the world clock re-syncs with real time (seconds).
  interval-seconds: 5

scorehud:
  # How often {ir.time} / {ir.date} tags refresh (seconds).
  update-period-seconds: 1
```

When `time-sync.enabled` is `true`, the in-game clock is pinned to real Iran time — sunrise (06:00), noon, dusk (18:00) and midnight all match reality. Set it to `false` to keep vanilla Minecraft time.

## ScoreHud Integration

With [ScoreHud v8](https://github.com/Ifera/ScoreHud) installed, add the tags anywhere in your `scorehud.yml` board lines:

```yaml
default-board:
- "§bDate: §f{ir.date}"
- "§aTime: §f{ir.time}"
- "§dOnline: {scorehud.online}"
```

Full guide: [docs/ScoreHud-Integration.md](docs/ScoreHud-Integration.md)

## For Developers (API)

Any PocketMine plugin can use IrTime without touching its internals:

```php
use RohaM\IrTime\api\IrTimeAPI;

$date  = IrTimeAPI::getDate();        // 1405/09/30
$time  = IrTimeAPI::getTime();        // 21:34:07
$both  = IrTimeAPI::getDateTime();    // 1405/09/30 - 21:34:07
$year  = IrTimeAPI::getJalaliYear();  // 1405
$month = IrTimeAPI::getMonthNameFa(9);// آذر
$ticks = IrTimeAPI::getGameTicksForRealTime(); // Minecraft ticks for current real time
```

Full reference: [docs/API-Reference.md](docs/API-Reference.md)

## Documentation

| Document | Description |
| --- | --- |
| [Getting Started](docs/Getting-Started.md) | Install, run and verify the plugin |
| [Configuration](docs/Configuration.md) | Every config key explained |
| [API Reference](docs/API-Reference.md) | Complete `IrTimeAPI` reference |
| [ScoreHud Integration](docs/ScoreHud-Integration.md) | Scoreboard tags setup |

Every document is also available in **Persian** (`*.fa.md`).

## Contributing

Contributions are welcome — read [CONTRIBUTING.md](CONTRIBUTING.md) first. Found a bug? Open an [issue](https://github.com/RealityRoham/IrTime/issues).

## License

Released under the [MIT License](LICENSE) — Copyright (c) 2026 RohaM.

---

<p align="center">
  <sub>Crafted by <a href="https://github.com/RealityRoham">RohaM</a></sub>
</p>
