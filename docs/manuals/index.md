---
title: "Manuale AI"
type: manuals-index
status: active
module: AI
audience: utente, amministratore, super-admin, agente AI
created: 2026-12-26
updated: 2026-12-29
issues: [1337, 1290]
qmd: "manuale ai indice ingresso pannello ruoli menu problemi"
---

# Manuale AI

AI è il pannello dell'**assistente**: proposte da confermare o annullare, base di conoscenza, clienti potenziali e prove con i modelli.

## In breve

- **Stato**: **non attivo in questo repository**: `AI` non compare in `laravel/modules_statuses.json`, quindi il pannello non è disponibile finché qualcuno non attiva il modulo
- **Dove, quando è attivo**: pannello `/ai/admin`, accesso da `/ai/admin/login`
- **Per chi**: chi conferma le proposte e cura le risposte ufficiali; il super-admin per prove e impostazioni
- **Non fa**: non decide da solo: un risultato dell'AI va sempre rivisto da una persona

## Cosa vuoi fare?

| Voglio… | Vai a |
|---|---|
| Confermare o annullare una proposta | [Proposte di azione](manuale-utente.md#proposte-di-azione-ai) |
| Scrivere una risposta ufficiale | [Base di conoscenza](manuale-utente.md#base-di-conoscenza) |
| Vedere i clienti potenziali | [Clienti potenziali](manuale-utente.md#clienti-potenziali) |
| Scegliere modelli e fornitori | [Impostazioni](manuale-utente.md#impostazioni) |

## Chi può fare cosa

| Chi sei | Cosa puoi fare |
|---|---|
| Utente dell'applicazione | Riceve risultati dell'AI solo dentro un flusso di un altro modulo |
| `ai::admin` | Entra nel pannello e gestisce proposte, conoscenza e clienti potenziali |
| `super-admin` | Come sopra, più Completion, Fine-tuning e Impostazioni |

Non esistono permessi singoli per queste risorse: a chi non ha uno dei due ruoli l'accesso è negato.

## Voci del pannello

| Voce del menu | A cosa serve | Codice |
|---|---|---|
| Proposte dell'AI | Azioni proposte, da confermare o annullare | [AiActionProposalResource](../../app/Filament/Resources/AiActionProposalResource.php) |
| Base di conoscenza | Risposte ufficiali usate dall'assistente | [AiKnowledgeEntryResource](../../app/Filament/Resources/AiKnowledgeEntryResource.php) |
| Clienti potenziali | Contatti raccolti | [AiProspectResource](../../app/Filament/Resources/AiProspectResource.php) |
| Completion | Prova di un modello. Solo super-admin | [Completion](../../app/Filament/Pages/Completion.php) |
| Fine-tuning | Invia dati e file a un servizio esterno configurato. Solo super-admin | [FineTuning](../../app/Filament/Pages/FineTuning.php) |
| Impostazioni | Modelli, tempi massimi, tentativi e fornitori. Solo super-admin | [SettingPage](../../app/Filament/Pages/SettingPage.php) |

## Se qualcosa non va

| Cosa vedi | Perché | Cosa fare |
|---|---|---|
| `/ai/admin` non esiste | Il modulo non è attivo | È lo stato previsto: l'attivazione è una decisione di progetto |
| Non vedi Completion o Fine-tuning | Sono solo del super-admin | Non è un guasto |

## Limiti e stato delle prove

- Le otto schermate del manuale completo sono del 1 dicembre 2026 e di un'altra installazione; due sono da rifare.
- Nessuna pagina vista in funzione: il modulo è spento.

## Altre pagine

- [Attori e permessi](../manuale-uso-attori.md)

## Dove guardare nel codice

Percorsi dalla radice del repository, utili anche agli agenti AI.

- `laravel/modules_statuses.json`: elenco dei moduli attivi
- `laravel/Modules/AI/app/Models/Policies/AiBasePolicy.php`: permessi: eredita da `XotBasePolicy`

## PDF derivato

`manuale-utente.pdf` in questa cartella e' rigenerato il 2026-12-28 da `manuale-utente.md` con `bin/build-manuals-pdf.py` (base dev e1438cf0d791, sha256 fonte: 39ec3773e1651949a199765ff886c937f0321b88d2b85ae656ea33d5a88585a7); la fonte canonica resta il Markdown.

## Pagine confluite qui

Il 2026-12-28 (#1337) i contenuti ancora validi di `user-manual.md` sono stati riuniti in questa pagina. I testi originali si leggono con
`git show 383b461ce3:<percorso del file>`.

Il 2026-12-29 (#1314) sono state tolte le pagine modello tornate con la sincronizzazione dei moduli (nessuna schermata, ruoli di altri progetti): elenco e testi in `docs/qualita/audits/documenti-consolidati-nelle-raccolte.csv`.

---

[Tutti i manuali](../../../../../docs/manuals/index.md) · [Regole dei file Markdown](../../../../../docs/agenti-e-operazioni/rules/convenzione-file-md-rule.md)
