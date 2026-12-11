# Valence

Code for the Valence Asta Sports WordPress site (vascricket.com).
All custom sections live in one plugin, `valence-sections/`. Edit locally, test on
http://valence.local, then upload the plugin zip to live by hand. No CI/CD.

## Docs

| Doc | Read it for |
|---|---|
| [docs/architecture.md](docs/architecture.md) | How the site is built, folder layout, loading order, local setup, deploying |
| [docs/design.md](docs/design.md) | Colours, surfaces, type, layout, buttons, shared pieces, motion |
| [docs/rules.md](docs/rules.md) | Rules for every change (structure, styling, motion, PHP, live site, git) |
| [docs/go-live.md](docs/go-live.md) | **Putting the site live**: owner decisions, step-by-step runbook, checks, undo |
| [docs/tasks.md](docs/tasks.md) | What's done, what's next |
| [docs/pages.md](docs/pages.md) | Which page shows which section, page titles, cleanup log |

## Quick start

```bash
./zip.sh
```

Builds `valence-sections.zip` for upload. First time live: follow [docs/go-live.md](docs/go-live.md).
