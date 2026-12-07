---
title: "Contratti"
type: index
tags: [contracts, actions, interfaces]
created: 2026-11-18
updated: 2026-11-26
---

# Contratti

Cosa promette la superficie pubblica di questo pacchetto: le Action che scrivono dati, chiamano servizi esterni o hanno
effetti collaterali, e le interfacce (`app/Contracts`). Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`.

## Contratto di comportamento di un'Action

Un file per Action, nome in kebab-case della classe (`create-ticket-action.md`), frontmatter `type: contract` e
`action: <FQCN>`, e queste sei sezioni nell'ordine:

```markdown
## Input
## Output
## Invarianti
## Effetti collaterali
## Errori
## Non fa
```

Ogni invariante ha un ID `AI-<OPERAZIONE>-INV-<N>` e, se esiste un test, un group Pest con lo stesso nome
(`cd laravel && vendor/bin/pest Modules/AI/tests --group=<ID>`); `— (non dimostrato)` e' debito dichiarato. Il docblock dell'Action
contiene `@see docs/contracts/<file>.md` e `@contract docs/contracts/<file>.md` (lo controlla
`Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php`). Chi cambia il comportamento aggiorna il contratto nello stesso commit.

`INDEX.md` e `index.md` sono i registri operativi previsti da `Modules/Xot/docs/adr/0012-behavioral-contract-governance.md`; questo README
resta l'indice richiesto dai test di pacchetto.

## Contratti

Le Action che scrivono dati o chiamano fornitori esterni, in ordine di rischio.

- [MakeAIRequestAction](make-ai-request-action.md) — la richiesta `chat/completions` a OpenAI (`gpt-4`) con tentativi; 5 invarianti. Scrive nei log testo del cittadino e corpo della risposta.
- [RequestAssistantCompletionAction](request-assistant-completion-action.md) — la cascata Groq → OpenRouter → OpenAI dell'assistente; 5 invarianti. L'ultima spiaggia ignora `free_models_only`.
- [OpenAiCompatibleRequestAction](open-ai-compatible-request-action.md) — il `POST` verso un fornitore compatibile OpenAI con la sua chiave; 4 invarianti, prove solo indirette.
- [ClassifyTicketAction](classify-ticket-action.md) — categoria e tag di una segnalazione via LLM, con cache di un'ora; 3 invarianti. Manda il testo del cittadino a OpenAI.
- [SuggestSolutionsAction](suggest-solutions-action.md) — soluzioni per una segnalazione via LLM, con cache di 30 minuti; 3 invarianti.
- [ConfirmAiActionProposalAction](confirm-ai-action-proposal-action.md) — conferma ed esegue una proposta tramite il registry di handler; 5 invarianti. Non controlla lo stato di partenza.
- [CreateAiActionProposalAction](create-ai-action-proposal-action.md) — registra una proposta `pending` in attesa di conferma umana; 3 invarianti.
- [CancelAiActionProposalAction](cancel-ai-action-proposal-action.md) — porta una proposta a `cancelled` senza eseguirla; 2 invarianti. Non registra chi annulla.
- [AppendAiMessageAction](append-ai-message-action.md) — aggiunge un messaggio a una conversazione e ne aggiorna l'ultima attivita'; 2 invarianti. Nessuna scadenza di conservazione.
- [CreateAiThreadAction](create-ai-thread-action.md) — apre una conversazione (anche anonima); 3 invarianti.
- [SaveKnowledgeEntryAction](save-knowledge-entry-action.md) — crea o aggiorna una voce della base di conoscenza di una collection; 4 invarianti.
- [GeneratePredictionsAction](generate-predictions-action.md) — genera una previsione via OpenAI; legacy di un altro progetto, senza chiamanti; 4 invarianti.

## Stato di copertura (2026-11-26)

| Misura | Valore |
|---|---|
| Contratti completi (sei sezioni, `action` esistente, `@contract` nel docblock) | 12 |
| Invarianti dichiarate | 43 |
| Con group Pest e test che le esercita | 17 |
| Non dimostrate | 26 |
| Action che scrivono o chiamano servizi esterni senza contratto (audit) | 2, entrambe duplicati morti (vedi sotto) |

I 17 group sono stati assegnati leggendo i test, non eseguendoli (Pest non gira in questa sessione): il test e' la prova solo se e' verde.
Il file `tests/Unit/Actions/GeneratePredictionsActionTest.pest.php` ha un suffisso che Pest probabilmente non raccoglie per cartella.

## Backlog contract

- `Support\MakeAIRequestAction` e `Support\RequestChatCompletionAction`: duplicati morti di `MakeAIRequestAction` (stesso `POST` a OpenAI), senza
  chiamanti nel repository. Da cancellare o da fondere: decisione umana, e finche' esistono sono un secondo percorso verso OpenAI.
- `Assistant\AnswerQuestionAction`: orchestra l'assistente (guardrail, ricerca, modello, messaggi, proposta `assistant_handoff`); scrive
  messaggi e proposte e chiama `RequestAssistantCompletionAction`. E' il prossimo contratto da scrivere, perche' e' il flusso intero.
- `Vision\ExtractStructuredDataFromImagesAction` e `Vision\EditImageAction`: mandano immagini a OpenRouter o Groq; privacy delle immagini da dichiarare.
- `Agent\StreamAgentRunAction`: endpoint AG-UI in streaming (SSE) che fa girare un agente; superficie esposta, da contrattualizzare con l'autorizzazione dei thread.
- `Ollama\ChatOllamaAction`, `Ollama\GenerateOllamaAction`, `Ds4\ChatDs4Action`, `Ds4\GenerateDs4Action`, `CompletionAction`: chiamate a server locali; rischio piu' basso (nessun terzo), da fare dopo.
- `Predict\GeneratePredictionDraftsAction`: bozze di previsione, legacy dello stesso progetto di `GeneratePredictionsAction`.

## Backlog test

Invarianti senza prova, in ordine di rischio:

- `AI-CONFIRM-INV-5` e il controllo dello stato di partenza (oggi assente): un test che riconfermi una proposta `executed` e chiuda il punto sul codice.
- `AI-ASSIST-INV-5`: un fornitore con modello a pagamento e `free_models_only` attivo non viene chiamato (l'ADR 0002 lo dava per provato).
- `AI-REQUEST-INV-5`, `AI-CLASSIFY-INV-1`/`3`, `AI-SUGGEST-INV-1`/`3`: cache, risposta vuota e ripiego su `DEFAULTS`.
- `AI-HTTP-INV-1`…`4`: test diretti su `OpenAiCompatibleRequestAction` (oggi solo prove indirette dalla visione).
- `AI-PROPOSE-*`, `AI-CANCEL-*`, `AI-THREAD-*`, `AI-MESSAGE-*`, `AI-KNOWLEDGE-INV-2`…`4`: servono tabelle `ai_*` e un database di prova (le migrazioni stanno su un'altra connessione).
- `AI-PREDICT-INV-3`/`4`: prima va chiarito se `execute()` arriva in fondo (ricorsione `PredictionData::from()` segnalata nel test).

Difetti trovati leggendo il codice (non corretti: sono codice, non docs): dati personali nei log di `MakeAIRequestAction`, `gpt-4` a pagamento fisso
usato da Classify e Suggest e come ultima spiaggia dell'assistente, nessun controllo di stato in Confirm e Cancel, `GeneratePredictionsAction` senza chiamanti
e con possibile ricorsione. Dettaglio nei «Limiti noti» dei singoli contratti.

<!-- harness:owner-map:v1 -->
## Harness — behavioral contracts e prove

Owner: **Modules/AI** (repository Git potenzialmente indipendente). [Decisione root](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [Xot ADR harness 0018](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot governance 0012](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [#95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [Indice gemello](../adr/README.md).

Per Action che persistono, chiamano servizi o producono side effect: `docs/contracts/<action>.md` con sei sezioni Input/Output/Invarianti/Effetti collaterali/Errori/Non fa, docblock `@see` + `@contract`, ID invarianti stabili e `->group('<ID>')` in Pest. Per un tema presentation-only usare solo contratti UI fondati sul codice; non creare Action fittizie.

I contratti AI esistenti documentano Action con provider esterni, dati personali e invarianti ancora non dimostrate; non inferire che la prospezione clienti sia implementata solo perché la documentazione esiste.

**Task contract:** Story BMAD dell'owner, con `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi. **Verifica documentale:** `php .harness/bin/verify` dal repository base; **prova funzionale:** test Pest dell'owner e browser E2E, indipendenti. Assenza di gruppo Pest oppure suite non eseguita = **NON DIMOSTRATO**, mai PASS presunto.
