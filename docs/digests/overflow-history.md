---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 6 file oltre target 100.

### `bmad/acquisition-research.md` — Research report — acquisizione clienti B2B nel modulo AI


# Research report — acquisizione clienti B2B nel modulo AI

> Scopo: fondare il piano epic/story (`acquisition-epics.md`, `acquisition-stories.md`)
> sul lavoro già pianificato (issue #32–#43 su `laraxot/module_ai_fila5`) e sui
> riferimenti clonati in `/tmp/closer-skill` (MIT) e `/tmp/sellbird` (AGPL — pattern only,
> mai vendored). Studio approfondito parallelo:
> `docs/sources/closer-sellbird-study.md`.

## 1. Landscape

### 1.1 Closer skill (MIT, 11 skill Claude)

Repository: `github.com/Jakeschincariol/closer-skill`. Undici skill che coprono
l'intero ciclo vendite dentro Claude, senza CRM a pagamento:

| Skill | Job | Cosa insegna al modulo |
|---|---|---|
| `record-keeper` | Log di email e call | Ogni interazione persistita e recuperabile per contatto |
| `prospector` | Trovare busi

### `sources/closer-sellbird-study.md` — Studio: closer-skill e sellbird → modulo AI


# Studio: closer-skill e sellbird → modulo AI

Nota di studio delle due repo di riferimento (`/tmp/closer-skill`, `/tmp/sellbird`),
mappata sulle primitive già presenti nel modulo AI. **Solo pattern e idee**:
`closer-skill` è MIT, `sellbird` è **AGPL-3.0** — niente codice vendored, niente
copia testuale di prompt o regex.

## 1. I due progetti

### closer-skill (MIT)

Plugin Claude Code con 11 skill vendibili come "CRM in un JSON file"
(`/tmp/closer-skill/README.md`). Ogni skill è `SKILL.md` + un helper Python
stdlib-only che legge/scrive `closer/pipeline.json`. Nessun invio autonomo:
ogni messaggio passa da un **yes esplicito dell'utente**, word-for-word
(`pipeline/deals.py:67-82` — `parse_yes`: solo "yes"/"y" come prima parola,
mai "ok", mai "yes to all", mai una domanda).

| Skill | Co

### `stories/3.3.phpstan-ai-9-errors.story.md` — Story 3.3 — PHPStan AI Module: 9 Errors


# Story 3.3 — PHPStan AI Module: 9 Errors

## Problem

PHPStan analysis on Modules/AI reports 9 errors.

## Error Details

```
tests/Unit/Actions/ContextCompressorActionTest.php
  58  Call to undefined method Pest\PendingCalls\TestCall::assertLessThanOrEqual()
  59  Call to undefined method Pest\PendingCalls\TestCall::assertStringStartsWith()
  60  Call to undefined method Pest\PendingCalls\TestCall::assertMatchesRegularExpression()
  68  Call to undefined method Pest\PendingCalls\TestCall::assertSame()
```

## Root Cause

Test file uses `assert*()` methods directly on Pest pending call instead of using `expect()` pattern.

### `stories/ai-mixed-type-reduction.story.md` — Reduce mixed type usage - AI module


# Reduce mixed type usage - AI module

**Trovato**: 74 occorrenze di `mixed` in 33 file `.php` del modulo (73 reali: una era un falso positivo, la parola "mixed" dentro una stringa di fixture di test, non un tipo). La maggior parte erano gia' l'uso corretto — cast scalari generici, colonne JSON Eloquent, `definition()` di factory, payload JSON/HTTP esterni con shape non stabile — ma due cluster avevano una shape evidente e stabile mai dichiarata: gli analyzer di sentiment (4 implementazioni + 1 contract, tutti con lo stesso `return ['label' => ..., 'score' => ..., 'warning' => ...]`) e i template di fallback delle prediction (array letterale hardcoded con chiavi fisse).

**Fatto**: sostituito `array<string, mixed>` con `array{label: string, score: int|float, warning: string}` in `app/Cont

### `stories/ai-root-md-txt-hygiene.story.md` — AI root .md/.txt hygiene


# AI root .md/.txt hygiene

## Problema

Regola standing order (`bashscripts/docs/prompts/03-quality-gates.md`, sezione "Igiene root
modulo/tema"): la root di ogni modulo ha al massimo 6 file `.md` e zero file `.txt`. La root
di `Modules/AI/` aveva 3 file `.md` (sotto soglia, OK) ma 3 file `.txt` (output effimeri di
tool: PHPMD, Pest, un incident report), non ammessi in root.

## File spostati

| Vecchio percorso | Nuovo percorso | Natura |
|---|---|---|
| `AI_phpmd.txt` | `docs/root-txt-files/AI_phpmd.txt` | output grezzo PHPMD |
| `AI_CLOSURE_REPORT.txt` | `docs/root-txt-files/AI_CLOSURE_REPORT.txt` | incident report testuale (2026-09-06, workflow di chiusura bloccato) |
| `AI_pest.txt` | `docs/root-txt-files/AI_pest.txt` | output grezzo Pest (run con colori ANSI) |

Spostati con `git m

### `stories/services-to-actions-ai.story.md` — [STORY] AI: Services eliminati, const ripristinate a enum


# [STORY] AI: Services eliminati, const ripristinate a enum

## Richiesta

Epic standard di codice (2026-10-08): niente `app/Services`, `mixed` ultima spiaggia, `const` di classe in tipi adatti.
Perimetro: i 5 Services di AI (`AIService`, `AIChatCompletionClient`, `AIServiceJsonDecoder`, `AIServicePromptBuilder`,
`AIServicePromptTemplates`) e le 20 `const` di classe del modulo.

## Analisi: lo scopo, non il messaggio

### Causa comune: un merge ha riesumato lavoro gia' fatto

Il modulo era gia' in regola due volte: il 2026-07-16 i Services erano stati ritirati (vedi
[ai-services-support-to-actions](../wiki/concepts/ai-services-support-to-actions.md)) e il 2026-10-06/07 le `const` di stato erano
diventate enum (commit `9c9bfdc`, [story](./0003-phpstan-cleanup-ai.story.md)). Nel working tree tro
