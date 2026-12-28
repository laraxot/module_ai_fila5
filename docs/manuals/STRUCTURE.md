---
title: Structure manuals — module_ai_fila5
updated: 2026-12-28
method: bmad + second-brain
tags: [bmad, manuals, second-brain, ai]
---

# Structure — AI manuals

## Albero atteso

```text
docs/manuals/
├── README.md                 # da mantenere allineato
├── STRUCTURE.md              # questo file
├── manuale-utente.md
├── user-manual.md
├── ruoli-e-guest.md
├── cosa-manca.md
├── screenshots.json
├── assets/                   # webp reali già presenti
└── screenshots/              # opzionale mirror PNG E2E
    └── .gitkeep
```

## Template sezioni (guide ruolo)

| # | Sezione |
|---|--------|
| 0 | Frontmatter YAML |
| 1 | Scopo e confini |
| 2 | Tracking |
| 3 | Prerequisiti |
| 4 | Flusso operativo |
| 5 | Schermate (`assets/*.webp` reali) |
| 6 | Regole e sicurezza (no auto-send prospecting, consent) |
| 7 | Errori e recovery |
| 8 | Smoke / accettazione |
| 9 | Gap aperti (`cosa-manca.md`) |
| 10 | Vedi anche |

## Policy ECC

1. Nessuno screenshot inventato — solo `assets/` catturati.
2. Prospecting: fail-closed, no invio automatico; documentare in ruoli.
3. Gap in `cosa-manca.md` con criteri di chiusura.
4. Codice con commenti lunghi → `@see docs/manuals/…` o `docs/prospecting.md`.

## Related

- @see `docs/manuals/manuale-utente.md`
- @see `docs/manuals/ruoli-e-guest.md`
- @see `docs/manuals/cosa-manca.md`
