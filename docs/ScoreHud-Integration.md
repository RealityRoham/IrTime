# ScoreHud Integration

Show the exact Iran time and Jalali date on your scoreboard with two tags.

> Persian version: [ScoreHud-Integration.fa.md](ScoreHud-Integration.fa.md)

## Requirements

- IrTime **1.1.0+**
- [ScoreHud](https://github.com/Ifera/ScoreHud) **8.0.0+** — https://github.com/Ifera/ScoreHud

IrTime detects ScoreHud automatically at startup (`softdepend` guarantees the correct load order). Without ScoreHud, IrTime keeps working normally.

## Available Tags

| Tag | Value | Example |
| --- | --- | --- |
| `{ir.time}` | Exact current Iran clock (`H:i:s`) | `21:34:07` |
| `{ir.date}` | Exact current Jalali date (`Y/m/d`) | `1405/09/30` |

## Setup

Open `plugins/ScoreHud/scorehud.yml` and add the tags to any board line:

```yaml
default-board:
- ""
- "§bDate: §f{ir.date}"
- "§aTime: §f{ir.time}"
- ""
- "§dOnline: {scorehud.online}"
- "§7Website: example.com"
```

Save and restart the server. The scoreboard now shows a live Iran clock and Jalali date.

You can combine the tags with any color codes, and with all other ScoreHud tags (`{scorehud.online}`, `{eco.networth}`, ...):

```yaml
default-board:
- "§l§e⌛ Iran Time §r§8» §f{ir.time}"
- "§l§b📅 {ir.date}"
```

Multi-world boards work too — put the tags in any `scoreboards:` section.

## Refresh Rate

The tags refresh every second by default (a live clock). To change the refresh period, edit `plugins/IrTime/config.yml`:

```yaml
scorehud:
  update-period-seconds: 1
```

## Troubleshooting

| Symptom | Cause | Fix |
| --- | --- | --- |
| Tag shows as raw text `{ir.time}` | ScoreHud not installed, or IrTime loaded after it | Install ScoreHud 8.0.0+, keep IrTime 1.1.0+, restart |
| Tag shows an empty value | The line was added while the server was running | Restart the server so the board rebuilds |
| Tag never changes | Custom board not rebuilt on world switch | ScoreHud rebuilds on world change; check `line-update-mode: single` |
| Wrong values | Host clock/tzdata wrong | Verify `date` on the server shell; the plugin trusts the system timezone database |

## How It Works

1. When ScoreHud builds a scoreboard, every tag line fires a `TagsResolveEvent`. IrTime's listener fills `{ir.time}` / `{ir.date}` from `IrTimeAPI`.
2. A repeating task (default every second) fires `PlayerTagUpdateEvent` for every online player with fresh values, so the displayed clock is live.
3. If a tag is not present in a player's board, updates are ignored — no overhead for players who don't use the tags.

---

Back to [Getting-Started.md](Getting-Started.md) or see [API-Reference.md](API-Reference.md).
