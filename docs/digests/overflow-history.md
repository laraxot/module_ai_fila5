---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 26 file oltre target 100.

### `00-INDEX.md` — AI Module - Documentation Index


> **Indice canonico del modulo: [index.md](./index.md).** Questo file e' un indice storico tenuto per i link esistenti; i nuovi documenti vanno registrati solo in `index.md` (audit qualita', issue #64).

# AI Module - Documentation Index

**Path**: `laravel/Modules/AI/docs/`
**Modulo**: `Modules/AI`
**Last updated**: 2026-03-26

## Documenti canonici del modulo

### Product
| File | Scopo |
|---|---|
| [PRD.md](./PRD.md) | Product requirements |
| [product_roadmap.md](./product_roadmap.md) | Roadmap |
| [product_strategy.md](./product_strategy.md) | Strategy |
| [product_launch_plan.md](./product_launch_plan.md) | Launch plan |

### Funzionalità

### `NEXT-STEPS.md` — 🎯 Ollama MCP Integration - Stato Attuale e Prossimi Passi


# 🎯 Ollama MCP Integration - Stato Attuale e Prossimi Passi

**Data**: 2026-03-11
**Status**: ✅ Setup Infrastructure COMPLETATO
**Fase**: 1/4 (Setup Infrastructure)
**Next**: Fase 2 (Implementazione Core)

---

title: "NEXT STEPS"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "NEXT STEPS"
issues: []
discussions: []
## ✅ Cosa è Stato Completato


### `assistant.md` — Assistente clienti


# Assistente clienti

Mattoni **agnostici** per costruire un assistente che risponde alle domande dei clienti
usando solo risposte ufficiali e passa a una persona tutto il resto.

Il modulo AI non conosce nessun progetto: è il **modulo principale del progetto**
(qualunque progetto che lo adotta) che chiama queste Action con la propria `collection`,
le proprie parole sensibili e, se serve, il proprio handler di presa in carico.

## Per chi parte da zero

1. **Base di conoscenza**: un elenco di coppie *domanda tipo → risposta ufficiale*,
   gestite dal pannello Filament del modulo AI (*Assistente AI → Base di conoscenza*)
   o dal modulo del progetto tramite il modello `AiKnowledgeEntry`.
2. **Risposta**: quando arriva una domanda, l'assistente cerca le voci pertinenti e chiede
   al modell

### `bmad/acquisition-epics.md` — Acquisition epics — mappa issue → epic → milestone


# Acquisition epics — mappa issue → epic → milestone

Issue esistenti: `laraxot/module_ai_fila5` #32–#43.
Issue **nuovi proposti** (da creare, numeri assegnati da GitHub): indicati come
`NEW-*`. Milestone: **P0** = sicurezza e privacy · **M1** = persistenza e import ·
**M2** = segnali, UX e qualità · **M3** = outreach, pipeline e inbound.

## Epic E0 — Sicurezza e privacy (gate P0)

Goal: nessun fetch, consenso o invio reale prima che SSRF, provenance/consenso e
proposte azione siano blindati.

| Story | Issue | Note |
|---|---|---|
| SSRF/redirect/DNS fail-closed nei site checks | #33 | P0, blocca #37 |
| Consenso, provenienza, soppressione, channel policy | #36 | P0, fondamento di tutto |
| AiActionProposal anti-replay/race/conferme | #42 | P0, pre-requisito di qualsiasi send |

## Epic

### `bmad/acquisition-research.md` — Research report — acquisizione clienti B2B nel modulo AI


# Research report — acquisizione clienti B2B nel modulo AI

> Scopo: fondare il piano epic/story (`acquisition-epics.md`, `acquisition-stories.md`)
> sul lavoro già pianificato (issue #32–#43 su `laraxot/module_ai_fila5`) e sui
> riferimenti clonati in `/tmp/closer-skill` (MIT) e `/tmp/sellbird` (AGPL — pattern only,
> mai vendored). Studio approfondito parallelo:
> `docs/sources/2026-11-27-closer-sellbird-study.md`.

## 1. Landscape

### 1.1 Closer skill (MIT, 11 skill Claude)

Repository: `github.com/Jakeschincariol/closer-skill`. Undici skill che coprono
l'intero ciclo vendite dentro Claude, senza CRM a pagamento:

| Skill | Job | Cosa insegna al modulo |
|---|---|---|
| `record-keeper` | Log di email e call | Ogni interazione persistita e recuperabile per contatto |
| `prospector` | T

### `bmad/acquisition-stories.md` — Acquisition stories — indice sprint


# Acquisition stories — indice sprint

Stati: `done` (slice verificata) · `in_progress` · `ready` (bloccanti risolti,
può partire) · `planned` (in attesa di dipendenze) · `new` (issue da creare).

"Parallel" = può avanzare in parallelo con le altre storie dello stesso set
(file/aree disgiunti).

## Slice shipped (baseline, #32)

| ID | Titolo | Issue | Milestone | Status | Dipendenze | Parallel |
|----|--------|-------|-----------|--------|------------|----------|
| ACQ-01 | Detect website signals + normalize prospect | #32 | M1 | done | — | — |
| ACQ-02 | Suppression hashed + persistence upsert | #32 | M1 | done | — | — |
| ACQ-03 | Rank wiring + brief + draft | #32 | M1 | done | ACQ-01/02 | — |
| ACQ-04 | CLI `ai:prospect-audit` | #32 | M1 | done | ACQ-03 | — |
| ACQ-05 | Filament read-

### `bmad/prospecting-story.md` — Epic #32 — Prospect Research → Review → CRM Handoff


# Epic #32 — Prospect Research → Review → CRM Handoff

**Slice shipped:** detect, normalize, suppress, rank wiring, brief, draft, CLI, persistence, read-only Filament queue and Pest unit coverage.

**Verification:** prospect Pest slice passes (8 tests, 20 assertions); additive AI migrations run on `.env.testing`.

**Next:** host-app workspace resolver/authorization, ICP weights, provider-specific discovery adapters and full host quality gate.
title: "BMAD epic — acquisizione aziende B2B riusabile"
type: epic
status: implementation-in-progress
module: AI
created: 2026-11-27
updated: 2026-11-27
qmd: "AI prospecting Closer Sellbird B2B BMAD requirements architecture user stories ECC acceptance"
issues:
  - "https://github.com/laraxot/module_ai_fila5/issues/32"
related:
  - ../prompts/clients

### `errors.md` — Errori Comuni e Soluzioni


# Errori Comuni e Soluzioni

## Errore: Undefined array key "class" in LaravelModulesServiceProvider

### Descrizione dell'Errore
Questo errore si verifica quando Laravel Modules non riesce a trovare la configurazione corretta per l'attivatore dei moduli. L'errore specifico si verifica nel file `LaravelModulesServiceProvider.php` alla riga 92, quando tenta di accedere alla chiave 'class' nella configurazione dell'attivatore.

### Causa
L'errore si verifica perché:
1. La configurazione dell'attivatore non è definita correttamente nel file `config/modules.php`
2. La chiave 'class' manca nella configurazione dell'attivatore specificato

### Soluzione

1. Verifica che il file `config/modules.php` esista e contenga la configurazione corretta:

```php
return [
    'activator' => 'file', // o 'd

### `github-ops/wiki-pages/Convenzioni.md` — Convenzioni di sviluppo — module_ai_fila5

# Convenzioni di sviluppo — module_ai_fila5

Fonte canonica: `AGENTS.md` root del progetto ospite, `laravel/AGENTS.md`,
`laravel/CLAUDE.md` (Laravel Boost guidelines), `docs/wiki/`. Questo modulo è un
**repo Git indipendente** (`laraxot/module_ai_fila5`, branch `dev`): non è un
submodule — verificare sempre `git -C Modules/AI status` e
`rev-list --left-right --count` contro il remote.

## PHP / Laravel

- `declare(strict_types=1);` ovunque; type hints e return types espliciti;
  constructor property promotion; niente `__construct()` vuoti.
- Azioni in `app/Actions/` (pattern Actions, non Service class); contract in
  `app/Contracts/` con naming dedicato (`docs/contracts-naming.md`).
- **Mai estendere Filament diretto** — sempre XotBase/LangBase
  (`docs/concepts/xotbase-never-extend-filame

### `github-ops/wiki-pages/GitHub-ops.md` — GitHub ops — module_ai_fila5

# GitHub ops — module_ai_fila5

Repo: https://github.com/laraxot/module_ai_fila5 (public, default `dev`).
Indice canonico nel repo: `docs/github-ops/00-index.md` (aggiornato 2026-11-27).

## Superfici

| Superficie | Stato (2026-11-27) |
|---|---|
| Issues | ~35 aperte (#9–#43+). Epic prospecting **#32** con figli **#33–#43**; doc/chore #23–#31; legacy/test/coverage #8–#17 |
| Labels | `track-prospecting`, `priority-P0`, `priority-P1`, `ecc-gate`, `bmad`, `second-brain` + standard GitHub (bug, enhancement, documentation, …) |
| Milestone | **#1 P0 - sicurezza e privacy** · **#2 M1 - persistenza e import** · **#3 M2 - segnali, UX e qualita** · **#4 M3 - outreach, pipeline e inbound** |
| PRs | Dependabot bumps + PR normali su `dev` |
| Discussions | #16 (ponytail-audit sentiment), #24 (READ

### `github-ops/wiki-pages/Home.md` — laraxot/module_ai_fila5 — Wiki

# laraxot/module_ai_fila5 — Wiki

Modulo **AI** dell'ecosistema Laraxot: integrazioni LLM (Ollama locale, OpenRouter, Groq), agenti con tool via protocollo **AG-UI**, assistente clienti e — dal 2026-11 — **motore di prospecting B2B** (epic issue #32).

Repo: https://github.com/laraxot/module_ai_fila5 · branch default: `dev` · repo pubblico.

## Second brain (fonte primaria)

La documentazione operativa vive nel repo, non qui:

- `docs/` — indice completo: `docs/index.md`
- `docs/prospecting.md` — pipeline B2B prospecting (issue #32)
- `docs/bmad/prospecting-story.md` — story BMAD dello slice shipped
- `docs/roadmap/README.md` — roadmap AI toolkit
- `docs/agents.md` — agenti neuron-ai e protocollo AG-UI
- `docs/github-ops/00-index.md` — mappa delle superfici GitHub (issue/label/milestone/di

### `github-ops/wiki-pages/Modello-dati.md` — Modello dati — dominio prospecting e agenti AG-UI

# Modello dati — dominio prospecting e agenti AG-UI

Tutte le tabelle del modulo sono additive e migrate in `database/migrations/` (date 2026-11-27 per il dominio prospect).
Modelli in `app/Models/`, tutti estendono `XotBaseModel`.

## Prospecting

### `ai_prospects` — `AiProspect`

| Colonna | Note |
|---|---|
| `public_id` string(64) | identità deterministica |
| `workspace_id` string | isolamento tenant |
| `name`, `domain`, `website`, `city`, `region`, `country_code`, `industry`, `phone` | nullable |
| `source`, `source_url`, `source_at` | provenienza |
| `raw_data` json, `summary` text | dati normalizzati + sintesi |
| `status` string default `new` | → `AiProspectStatusEnum` |
| `last_reviewed_at`, `last_contact_attempt_at` | timestamp workflow |

Unique: `(workspace_id, public_id)`.

### `github-ops/wiki-pages/Prospecting.md` — Prospecting — pipeline acquisizione B2B

# Prospecting — pipeline acquisizione B2B

Epic: issue **#32** «Motore agnostico di ricerca e qualificazione prospect B2B (Closer + Sellbird)»,
etichetta `track-prospecting`, milestone **M1–M3**. Documentazione canonica: `docs/prospecting.md`,
story: `docs/bmad/prospecting-story.md`.

## Fasi target

`discover → profile → enrich → verify → write → send → reply → book → forecast`

Il modulo è **agnostico**: accetta dati già acquisiti da fonti pubbliche; gli adapter
provider-specifici (scoperta, verifica email, invio) sono responsabilità dell'app host.

## Slice shipped (issue #32, 2026-11-27)

- [x] `AiProspect` + migrazione additiva con workspace isolation e identità deterministica (`public_id`)
- [x] `AiProspectSignal` — segnali con source, confidence, score e breakdown spiegabile
- [x] `

### `github-ops/wiki-pages/References.md` — References — fonti di pattern per il prospecting

# References — fonti di pattern per il prospecting

Il motore prospecting (issue #32) è ispirato a due progetti open source studiati
come **fonti di pattern**, non come codice da copiare.

## closer-skill (MIT)

Skill bundle di vendita (11 skill: prospector, researcher, writer, …).

- Licenza **MIT** → riuso di idee e pattern ampiamente consentito.
- Mappato in `docs/prospecting.md` (tabella study map):
  - prospector audit/rank/draft → `DetectWebsiteSignalsAction` + rank
  - researcher brief → `BuildProspectBriefAction`
  - stop/suppression → `ApplyProspectSuppressionAction` + `requires_approval`
  - pipeline board → `NormalizeProspectImportAction` + rank
- Copertura delle 11 skill in adapter agnostici: issue **#35** (P2, M3).

## sellbird (AGPL-3.0)

Piattaforma open-source di outreach B

### `github-ops/wiki-pages/_Sidebar.md` — laraxot/module_ai_fila5

### laraxot/module_ai_fila5

- [[Home]]
- [[Prospecting]]
- [[Modello-dati]]
- [[Convenzioni]]
- [[GitHub-ops]]
- [[References]]

### `llama.md` — Llama Integration


# Llama Integration

## Introduzione
Integrazione con il modello Llama per l'elaborazione del linguaggio naturale.

### Caratteristiche
- Generazione testo
- Completamento frasi
- Analisi del testo
- Risposte contestuali

## Configurazione
Configurazione del modello Llama.

### Requisiti
- Hardware adeguato
- Memoria sufficiente
- GPU supportata
- Spazio disco

### `mcp.md` — Configurazione MCP (Model Context Protocol)


# Configurazione MCP (Model Context Protocol)

## Installazione

1. Installare l'estensione MCP per VS Code:
   - Aprire VS Code
   - Andare nella sezione estensioni
   - Cercare "MCP"
   - Installare l'estensione ufficiale

2. Configurare i server MCP:
   - Il file di configurazione si trova in `~/.codeium/windsurf/mcp_config.json`
   - Configurare i server necessari per il progetto

## Configurazione dei Server

Il sistema supporta tre ambienti:

### Default Server (Porta 3000)

### `prd.md` — AI Module — Product Requirements Document (BMAD)


# AI Module — Product Requirements Document (BMAD)

> Documento vivente del modulo trasversale **AI**. Non assegnare percentuali di completamento senza test o una matrice di requisiti verificati. Lo stato dipende anche dall'applicazione ospitante.

## Visione e confini

`Modules/AI` espone capacità AI riutilizzabili e controllate: integrazione provider, thread, base di conoscenza, interpretazione/suggerimento, agenti e tool, proposte di azione con conferma, estrazione da immagini, e **ricerca/qualificazione aziende B2B**. È un'infrastruttura **agnostica rispetto al dominio**. I moduli host (Restaurant, TechPlanner, Village, Ticket, ecc.) decidono business rules, offerte, customer records, accessi e azioni operative. AI non esegue decisioni finali irreversibili.

Nessun contenuto di questo

### `prompts/clients.md` — Ricerca clienti B2B nel modulo AI

studia a fondo
https://github.com/jakeschincariol/closer-skill
https://github.com/ethanplusai/sellbird
e studia come creare tutto quello che serve per la ricerca e acquisizione nuovi clienti nel modulo AI
popola/interagisci/migliora/completa/correggi
https://github.com/laraxot/module_ai_fila5/issues
https://github.com/laraxot/module_ai_fila5/issues/views
https://github.com/laraxot/module_ai_fila5/projects
https://github.com/laraxot/module_ai_fila5/milestones
https://github.com/laraxot/module_ai_fila5/labels
https://github.com/laraxot/module_ai_fila5/pulls
https://github.com/laraxot/module_ai_fila5/agents
https://github.com/laraxot/module_ai_fila5/discussions
https://github.com/laraxot/module_ai_fila5/actions
https://github.com/laraxot/module_ai_fila5/projects
https://github.com/laraxot/mod

### `queueable-actions.md` — Queueable Actions — AI Module Doctrine


# Queueable Actions — AI Module Doctrine

> The full doctrine lives in `Modules/Xot/docs/queueable-actions.md`.
> This module follows the same rules.

## Rules

1. Every class under `app/Actions/` is a [Spatie Laravel Queueable Action](https://github.com/spatie/laravel-queueable-action).
2. The only public entry point is `execute()`.
3. No repository pattern — no `*Repository` classes, no repository injection.
4. No inline `new ...Action` or `new ...Repository` in constructor default parameters.
5. Retire files by renaming with `.old` suffix; do not `rm` and do not create `archive/` directories.
6. YAGNI: reuse existing code, prefer stdlib/native Laravel, keep it minimal.

## Example

```php
<?php


### `sources/2026-11-27-closer-sellbird-study.md` — Studio: closer-skill e sellbird → modulo AI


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

### `stories/01.consolidate-aiassistant-handlers.story.md` — Extract Domain Handlers from AiAssistant into AI Module


# Extract Domain Handlers from AiAssistant into AI Module

## Objective

Eliminate duplication between AI and AiAssistant modules by extracting domain-specific handler implementations from AiAssistant into AI module's `Domain/` layer. Make AiAssistant a thin consumer of AI's abstraction rather than a parallel LLM orchestrator.

## Context

**Current State:**
- AI module: infra-only (LLM bridge, handler registry, completion abstraction)
- AiAssistant: parallel implementation of LLM orchestration, direct API calls to OpenAI/Groq
- **Duplication:** Both implement retry logic, response parsing, domain-specific completions
- **Tight Coupling:** AiAssistant imports OpenAI/Groq directly, bypassing AI's abstraction

**Problem Statement:**
- LLM logic scattered across two modules
- Adding new doma

### `stories/ai-phpstan-getformschema-fix.story.md` — PHPStan fix - AiActionProposal getFormSchema/getInfolistSchema override illegale + typo TestCase


# PHPStan fix - AiActionProposal getFormSchema/getInfolistSchema override illegale + typo TestCase

**Fase BMAD**: Build + Measure.

## Contesto

4 errori PHPStan segnalati su `Modules/AI` (config `laravel/phpstan.neon`, livello invariato,
nessuna modifica al file):

1. `AiActionProposalResource.php:23` — `method.parentMethodFinal`: `getFormSchema()`
   sovrascrive un metodo ormai `final` su `Modules\Xot\Filament\Resources\XotBaseResource`.
2. `AiActionProposalResource.php:25` — `method.staticCall`: chiamata statica a un metodo
   di istanza `AiActionProposalForm::getFormSchema()`.
3. `AiActionProposalResource/Pages/ViewAiActionProposal.php:25` — `method.staticCall`:
   chiamata statica a un metodo di istanza `AiActionProposalInfolist::getInfolistSchema()`.
4. `Modules/AI/tests/TestCase.p

### `stories/fix-missing-base-model-pivot.story.md` — fix-missing-base-model-pivot.story



### `stories/phpstan-ai-fix.md` — Problema


## Problema

PHPStan su `Modules/AI` non a zero: unione PHPDoc `Builder|Model`, `Cache::remember` tipizzato `mixed`, `preg_replace` non-string, Pest `expect()` → `method.internalClass`.

## Inventario wave (2026-11-17)

- Partenza: **36** errori (`/tmp/phpstan-wave/AI.tsv`)
- Arrivo: **0** (`./vendor/bin/phpstan analyse Modules/AI --memory-limit=-1`)

## Cause radice e fix

| Causa | Fix |
|-------|-----|
| `@method static Builder\|Model query()` sui model AI | Solo `Builder<static>` (come `AiThread`) |
| Larastan tipizza `lazyById()` come `stdClass` | Annotazione `LazyCollection<int, AiMessage>` + materializzazione `list` |
| `Cache::remember` → `mixed` | `Assert::string($result)` prima del decode/return |
| `preg_replace` → `string\|array\|null` | Guard `is_string` in `stripFence` |
| P

### `stories/xotbaseresourcetable-model-audit-batch-tenant-limesurvey-lang-ai.story.md` — XotBaseResourceTable model audit - AI/AiActionProposalsTable


# XotBaseResourceTable model audit - AI/AiActionProposalsTable

**Scope**: `app/Filament/Resources/AiActionProposalResource/Tables/AiActionProposalsTable.php` (batch cross-modulo Tenant/Limesurvey/Lang/AI, audit `protected static string $model` + colonne).

**Trovato**: il file aveva gia' `protected static string $model = AiActionProposal::class;` con `use` corretto, coerente con `protected static ?string $model = AiActionProposal::class;` nella Resource sorella `app/Filament/Resources/AiActionProposalResource.php` — nessuna correzione necessaria.

Verifica schema: la tabella `ai_action_proposals` (connessione `xot`, db `<nome progetto>_data`) non risultava presente al momento del controllo (`Schema::hasTable()` → false, verosimilmente migrazioni non ancora eseguite in questo ambiente) —
