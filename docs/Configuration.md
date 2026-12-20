# Configuration

Every key of `resources/config.yml` explained. The file is generated automatically on first start.

> Persian version: [Configuration.fa.md](Configuration.fa.md)

## Full Reference

```yaml
time-sync:
  enabled: true
  interval-seconds: 5

scorehud:
  update-period-seconds: 1
```

### `time-sync.enabled`

- **Type:** boolean — **Default:** `true`
- Syncs the Minecraft in-game day/night clock with the real-world clock of Iran.
- When enabled, the world time is pinned so that:
  - `06:00` Tehran time → dawn (0 ticks)
  - `12:00` Tehran time → noon (6000 ticks)
  - `18:00` Tehran time → dusk (12000 ticks)
  - `00:00` Tehran time → midnight (18000 ticks)
- Set to `false` to keep vanilla Minecraft time (a full day every 20 minutes).

### `time-sync.interval-seconds`

- **Type:** integer (min `1`) — **Default:** `5`
- How often, in seconds, all loaded worlds are re-synced with real time.
- `5` is a good balance: accurate within seconds, negligible cost.
- Values below 3 rarely improve accuracy and add scheduler overhead.

### `scorehud.update-period-seconds`

- **Type:** integer (min `1`) — **Default:** `1`
- How often the `{ir.time}` and `{ir.date}` scoreboard tags are refreshed when ScoreHud is installed.
- `1` gives a live clock on the scoreboard. Raise it to `5` if you prefer less packet traffic.
- Ignored when ScoreHud is not installed.

## How the Sync Works

Minecraft encodes one full day in `24000` ticks (1000 ticks per hour, 20 ticks per second). The plugin converts the current Tehran wall-clock time into ticks:

```
ticks = ((minutes_of_day - 360) × 1000 / 60) mod 24000
```

The subtraction of 360 minutes (6 hours) is needed because Minecraft tick `0` is 06:00 in the morning, not midnight. Every `interval-seconds` the task calls `World::setTime()` for every loaded world, so the sky, mobs and sleep rules follow real Iran time.

## Examples

**Night-only server (daylight never appears):** leave `time-sync.enabled` false and force the time with another tool — IrTime keeps vanilla behavior when disabled.

**Perfect accuracy for events:** set `interval-seconds: 1` — the world clock never drifts more than one second.

---

Back to [Getting-Started.md](Getting-Started.md) or see [API-Reference.md](API-Reference.md).
