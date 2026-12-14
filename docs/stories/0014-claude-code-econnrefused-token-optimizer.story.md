---
title: "Claude Code: ECONNREFUSED causato dalla route del proxy token-optimizer"
type: story
module: AI
slug: claude-code-econnrefused-token-optimizer
status: review
owner: AI
created: 2026-12-01
updated: 2026-12-01
issues: []
discussions: []
related:
  - ../../../../../bashscripts/ai/wiki/how-to/claude-code-econnrefused.md
---

# Story: Claude Code, "API Error: Connection refused" (ECONNREFUSED)

Fase BMAD: Analyze/Debug (bugfix brownfield). Causa prima, poi fix, poi prova.

## Sintomo

Claude Code mostra `API Error: Connection refused — a firewall or proxy may be blocking it (ECONNREFUSED)`.

## Causa radice (verificata)

1. `~/.claude/settings.json` conteneva `env.ANTHROPIC_BASE_URL=http://127.0.0.1:17094`.
2. Quella porta e' il proxy locale di `@ooples/token-optimizer-mcp`, che vive solo finche' un client MCP tiene
   su il suo processo. Quando l'ultimo client esce, Claude Code non ha piu' dove connettersi: ECONNREFUSED.
3. Chi riscriveva la route: **Cursor agent** e **Devin** avviano token-optimizer dal file
   `bashscripts/ai/.agents/mcp.json` (symlink `.cursor`/`.agents`), che **non aveva** l'opt-out
   `TOKEN_OPTIMIZER_DEFAULT_ROUTING=0`. Solo `mcp_config.json` l'aveva (fix del 2026-09-30 incompleto).
   A ogni avvio il pacchetto (`maintainDefaultRouting()`) rimette la route in `settings.json`.
4. Non e' il problema IPv6 gia' noto: `curl -4 https://api.anthropic.com/` risponde, `NODE_OPTIONS` era a posto.
   Il wrapper `~/.local/bin/claude` fa `unset ANTHROPIC_BASE_URL`, ma il blocco `env` di `settings.json` la rimetteva.

## Fix

- [x] `bashscripts/ai/.agents/mcp.json`: aggiunto `TOKEN_OPTIMIZER_DEFAULT_ROUTING=0` all'`env` di token-optimizer.
- [x] `~/.claude/settings.json`: rimossa `ANTHROPIC_BASE_URL` (backup: `settings.json.bak-before-route-removal-20261201`).
      `ENABLE_TOOL_SEARCH` lasciata: e' un'altra chiave, non causa il rifiuto.
- [ ] Riavviare le sessioni Claude Code gia' aperte: quelle avviate prima del fix hanno ancora la variabile in memoria
      e usano il proxy finche' vive. Non uccidere il proxy da dentro una di quelle sessioni.
- [ ] Riavviare Cursor agent e Devin: i loro token-optimizer in esecuzione sono partiti con la vecchia config.

## Prova

- `settings.json` JSON valido, `env` = `ENABLE_TOOL_SEARCH`, `NODE_OPTIONS`, `ANTHROPIC_MODEL`; `grep -c ANTHROPIC_BASE_URL` = 0.
- `env -u ANTHROPIC_BASE_URL ~/.local/bin/claude --model sonnet -p 'Reply OK'` -> `OK`, exit 0.
- Dopo l'avvio di `claude -p` `settings.json` e' ancora senza la route.
- Non verificato: che i token-optimizer gia' in esecuzione non la riscrivano; si vede solo dopo il loro riavvio.

## Resta fuori

- `bashscripts/ai/wiki/mcp.json` e' un template con il pacchetto `token-optimizer-mcp` (altro nome): non toccato.
- `bashscripts/` e' un repo condiviso con `base_ptvx_fila5`: il commit di `mcp.json` va fatto da chi lo possiede.

## Se torna

```bash
grep ANTHROPIC_BASE_URL ~/.claude/settings.json
ss -ltnp | grep 17094
pgrep -af token-optimizer   # e: ps -o ppid= -p <pid> per vedere quale client lo avvia
```
