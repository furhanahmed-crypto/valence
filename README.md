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
| [docs/tasks.md](docs/tasks.md) | What's done, what's next, go-live steps |
| [docs/pages.md](docs/pages.md) | Which page shows which section, cleanup log, live checklist |

## Quick start

```bash
./zip.sh
```

Builds `valence-sections.zip` for upload (see [docs/architecture.md](docs/architecture.md#deploying-manual-no-ci)).
