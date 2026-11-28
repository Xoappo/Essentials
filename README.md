# Essentials plugin for Altay

A utilities plugin for Altay/PocketMine-MP servers (API 5) with homes, warps, teleportation and convenience commands, with multi-language support.

## Features

### Commands

| Command | Aliases | Permission | Default | Description |
| --- | --- | --- | --- | --- |
| `/feed` | — | `essentials.command.feed` | `op` | Restores hunger to maximum. Passing any argument toggles automatic hunger restoration. |
| `/fly` | — | `essentials.command.fly` | `op` | Toggles flight mode. |
| `/gm` | — | `essentials.command.gm` | `op` | Changes gamemode: `0/s` survival, `1/c` creative, `2/a` adventure, `3/sp` spectator. |
| `/heal` | `health`, `healing` | `essentials.command.heal` | `op` | Restores health to maximum. Passing any argument toggles automatic healing. |
| `/nightVision` | `nv` | `essentials.command.nightVision` | `op` | Toggles the night vision effect. |
| `/tpa` | `tpask` | `essentials.command.tpa` | `true` | Sends, accepts and denies teleport requests. |
| `/homes` | `home` | `essentials.command.homes` | `true` | Manages personal homes. |
| `/warp` | `warps` | `essentials.command.warp` | `true` | Teleports to warps; administration requires `essentials.warps.admin`. |

`essentials.warps.admin` has `default: op` and enables `help`, `make`, `delete/rm`, `list` and `info` inside `/warp`.

### Homes (`/homes`)

- `/homes set <name>` or `/homes make <name>`: creates a home at your current location.
- `/homes delete <name>` or `/homes rm <name>`: deletes a home.
- `/homes list`: lists your homes and their count.
- `/homes <name>` or `/home <name>`: teleports to the home if its location is still valid.
- `/homes help`: shows command help.
- Limit configurable with `max_homes` in `config.yml` (default `4`).
- Homes are saved per player in `homes/<name>.json`.

### Warps (`/warp`)

- `/warp <name>`: teleports to the warp (respecting the optional permission assigned to the warp).
- `/warp make <name> [permission]`: creates a warp at your current location (admins only).
- `/warp delete <name>` / `/warp rm <name>`: deletes a warp (admins only).
- `/warp list`: lists all warps (admins only).
- `/warp info <name>`: shows location, permission, last usage and usage count (admins only).
- `/warp help`: shows command help (admins only).
- Warps are saved in `warps.json`.

### Player-to-player teleportation (TPA)

- `/tpa <player>` sends a teleport request; the target player is teleported to the sender when they accept.
- `/tpa accept [player]` accepts a pending request; `/tpa deny [player]` rejects it. The optional player name selects which request to answer.
- Each player can send at most 3 active requests at a time.
- The number of pending requests a player can receive is configurable with `tpa_max_received` (3 by default).
- Requests expire after `tpa_timeout` seconds (60 by default), tracked by `TpaRequest::getRemainingTime()` and a repeating task that decrements the counter once per second.
- When a request expires, or when either player disconnects, it is deleted from both players' sessions.
- Requests are stored in each player's `Session` (`getRequest`, `setRequest`, `getAll`) and in `TpaFactory`.

### Utilities and sessions

- One session per player tracking automatic hunger, automatic healing and night vision states.
- Session update task that re-applies hunger, health and night vision (scheduled 400 ticks after startup).
- Messages use the player's `locale` and fall back to the default language when a translation is missing.
- Console logging of loaded languages, homes and warps.

### Languages

29 languages available in `resources/languages/`, selectable from `resources/languages.yml` (`default` plus the `languages` list):

`en_US`, `en_GB`, `de_DE`, `es_ES`, `es_MX`, `fr_FR`, `fr_CA`, `it_IT`, `ja_JP`, `ko_KR`, `pt_BR`, `pt_PT`, `ru_RU`, `zh_CN`, `zh_TW`, `nl_NL`, `bg_BG`, `cs_CZ`, `da_DK`, `el_GR`, `fi_FI`, `hu_HU`, `id_ID`, `nb_NO`, `pl_PL`, `sk_SK`, `sv_SE`, `tr_TR`, `uk_UA`.

## Configuration

```yaml
# config.yml
max_homes: 4
tpa_timeout: 60
tpa_max_received: 3
```

