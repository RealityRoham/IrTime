# Getting Started

Everything you need to install, run and verify IrTime on your PocketMine-MP server.

> Persian version: [Getting-Started.fa.md](Getting-Started.fa.md)

## Requirements

| Requirement | Version |
| --- | --- |
| PocketMine-MP | API `5.0.0` or higher |
| PHP | `8.1` or higher |
| ScoreHud (optional) | `8.0.0` for the scoreboard tags |

## Installation

### From source

1. Clone or download this repository:
   ```bash
   git clone https://github.com/RealityRoham/IrTime.git
   ```
2. Copy the `IrTime/` folder into your server's `plugins/` directory:
   ```
   plugins/
   └── IrTime/
       ├── plugin.yml
       ├── resources/
       └── src/
   ```
3. Restart the server.

### Building a phar (recommended for production)

Use any PM5 phar builder (for example the [DevTools](https://github.com/pmmp/DevTools) CLI) on the plugin folder.

## First Run

When the server boots you should see:

```
[Server] Real-time sync enabled: in-game day/night follows Asia/Tehran
[Server] IrTime v1.1.0 by RohaM activated
```

If ScoreHud is installed you will also see:

```
[Server] ScoreHud detected: {ir.time} and {ir.date} tags are now available
```

## Verify

1. Join the server and run `/irtime` (or `/irt`).
2. The Iran time form opens showing the current Jalali date and Tehran clock.
3. Press **⟳ Refresh** — the time should advance by one second.
4. If `time-sync.enabled` is `true`, the sky in-game should match the real sky in Iran (night sky at real night, sunrise around 06:00 Tehran time).

## Quick Troubleshooting

| Symptom | Cause | Fix |
| --- | --- | --- |
| Plugin loads, `/irtime` does nothing | Another plugin overrides the command | Check `/plugins` and command conflicts |
| Wrong date | Server has no tzdata | Install/refresh `tzdata` on the host system |
| Scoreboard tags show as `{ir.time}` text | ScoreHud missing or not enabled | Install ScoreHud 8.0.0+ and restart |
| Sky keeps flickering | Very low `interval-seconds` with heavy worlds | Raise `time-sync.interval-seconds` to 10+ |

## Next Steps

- Tune the plugin in [Configuration.md](Configuration.md)
- Add scoreboard tags with [ScoreHud-Integration.md](ScoreHud-Integration.md)
- Integrate the calendar into your own plugin with [API-Reference.md](API-Reference.md)
