---
title: "Manuale d'uso per attori — AI"
module: AI
type: manuale-uso
updated: 2026-12-25
---

# Manuale d'uso per attori — AI

## Scopo e perimetro

AI fornisce assistenza nel pannello `ai/admin` (proposte di azione, base di
conoscenza, clienti potenziali, completion, fine-tuning, impostazioni). In
questa installazione il modulo non è attivo (`laravel/modules_statuses.json`):
il pannello non si apre. Le rotte API in `routes/api.php` sono commentate e
spente: nessuna API AI è esposta. Non autorizza da solo nessuna azione: le
proposte restano in attesa finché una persona le conferma o le annulla.

## Attori e capacità effettive

| Attore | Capacità verificata nel codice |
|---|---|
| Ospite | Nessuna nel pannello: `ai/admin` richiede autenticazione. Vede solo la pagina di accesso. |
| Utente autenticato | Nessuna abilità sulle resource AI: le policy negano tutto fuori da `ai::admin` e `super-admin`. |
| Gruppo/ruolo | Nessun permesso granulare è previsto dalle policy AI; il solo login non concede nulla. |
| Admin (`ai::admin`) | Supera le policy del modulo AI e gestisce proposte, base di conoscenza e clienti potenziali. |
| Super-admin | Supera le policy e governa Completion, Fine-tuning e Impostazioni (`SettingPage`), riservate a lui. |

## Flussi operativi

1. L'assistente crea una **proposta di azione**; nell'elenco si vedono tipo,
   stato e anteprima. Un admin la **conferma** o la **annulla**: le proposte
   non si creano né si modificano a mano (`AiActionProposalResource::canCreate()`
   è `false`, pagine solo elenco e dettaglio).
2. La **base di conoscenza** contiene domanda tipo e risposta ufficiale per
   raccolta: è il testo da correggere quando una risposta è sbagliata.
3. I **clienti potenziali** sono una coda di prospect: l'eventuale contatto
   resta una bozza approvata da una persona, mai un invio automatico.
4. **Completion** e **Fine-tuning** inviano dati a servizi esterni
   configurati: usarli solo con contenuti autorizzati.

## Limiti

- Un risultato AI non è un'autorizzazione né un dato definitivo senza
  revisione umana.
- La chiave API del provider non sta nel pannello: resta nella
  configurazione del server (`.env`).
- Le API (`routes/api.php`) sono commentate e spente: il controller citato
  non esiste nel modulo e nessuna rotta AI è registrata.

## Fonti verificabili

- [Manuale utente con screenshot](manuals/manuale-utente.md)
- `app/Filament/Resources/AiActionProposalResource.php` — solo elenco/dettaglio, badge proposte in attesa.
- `app/Filament/Resources/AiKnowledgeEntryResource.php` — base di conoscenza.
- `app/Filament/Resources/AiProspectResource.php` — coda prospect, contatto solo con approvazione umana.
- `app/Filament/Pages/SettingPage.php` — impostazioni e provider, chiave API fuori dal pannello.
- `routes/api.php` — rotte commentate, nessuna API attiva.
