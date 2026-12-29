---
title: "Manuale utente — AI (pannello admin)"
type: user-manual
status: active
module: AI
screenshot: assets/ai-login.webp
updated: 2026-12-28
qmd: "manuale utente ai pannello filament proposte base di conoscenza completion fine-tuning impostazioni"
---

# Manuale utente — AI

> **Revisione integrità 27/12/2026:** 6/8 file dichiarati nel [manifesto](screenshots.json) corrispondono per byte e SHA-256; 2 non corrispondono. Le figure non conformi sono ritirate come evidenza, senza modificare i metadati storici. Anche le figure integre di altri ambienti non provano il HEAD attuale. Le descrizioni storiche sottostanti non attestano la resa corrente.

## Scopo

Il pannello serve a tre cose: decidere sulle azioni proposte dall'assistente, scrivere le risposte ufficiali da cui
l'assistente parla (la base di conoscenza) e tenere la coda dei clienti potenziali. Le tre resource sono riservate a
`super-admin` e `ai::admin` (policy del modulo); il solo super-admin trova anche le pagine
Completion, Fine-tuning e Impostazioni.

> **Stato al 28/12/2026.** In questa installazione il modulo non è fra quelli attivi (`laravel/modules_statuses.json`), quindi
> `/ai/admin` non si apre e le schermate non si possono rifare. Quelle qui sotto sono del 1/12/2026, da un'altra
> installazione dello stesso modulo: titoli e pulsanti possono essere cambiati.

Il modulo **AI** espone il pannello Filament `ai/admin` (etichetta «Ai · Amministrazione»). Non ha pagine di front office: tutto ciò che si documenta qui sta nel pannello.

> **Fonte degli screenshot.** Le schermate interne sono catture reali del 2026-11-25/12-01 da istanza di prova isolata con utente sintetico super-admin e tabelle vuote. Ricattura desktop/mobile dall'istanza reale `http://192.168.1.40:8080` tentata il 2026-12-25 e non riuscita (carico macchina oltre 140, browser headless senza output): le immagini integre restano storiche; i record difformi sono marcati nel manifesto e non più incorporati. Manifest: [screenshots.json](screenshots.json).
>
> **Dati.** Nessun dato di esempio: le tabelle della prova sono vuote e mostrano «Nessun risultato». Non compaiono dati reali di utenti.

## Route del pannello

Verificate con `php artisan route:list --path=ai/admin` (solo le pagine con GET documentate qui):

| Pagina | Percorso | Screenshot |
|---|---|---|
| Login | `/ai/admin/login` | [ai-login](assets/ai-login.webp) |
| Dashboard | `/ai/admin` | [ai-dashboard](assets/ai-dashboard.webp) |
| Proposte di azione: elenco | `/ai/admin/ai-action-proposals` | [ai-proposals-list](assets/ai-proposals-list.webp) |
| Proposte di azione: dettaglio | `/ai/admin/ai-action-proposals/{record}` | — |
| Base di conoscenza: elenco | `/ai/admin/ai-knowledge-entries` | ritirata, da ricatturare |
| Base di conoscenza: nuova voce | `/ai/admin/ai-knowledge-entries/create` | [ai-knowledge-create](assets/ai-knowledge-create.webp) |
| Completion | `/ai/admin/completion` | [ai-completion](assets/ai-completion.webp) |
| Fine-tuning | `/ai/admin/fine-tuning` | [ai-fine-tuning](assets/ai-fine-tuning.webp) |
| Clienti potenziali: elenco | `/ai/admin/ai-prospects` | — |
| Clienti potenziali: nuovo/dettaglio/modifica | `/ai/admin/ai-prospects/create`, `/{record}`, `/{record}/edit` | — |
| Impostazioni | `/ai/admin/setting` | ritirata, da ricatturare |

Le rotte di dettaglio/modifica esistono nel codice ma non sono state fotografate: nella prova non c'erano record. Le proposte di azione **non** hanno rotta di creazione: le crea l'assistente e un admin le conferma o le annulla (`canCreate()` è `false`).

## Accesso

Il login è quello standard di Filament sul percorso `/ai/admin/login`: campi Email e Password, opzione «Ricordami», link «Hai smarrito la password?».

![Pagina di accesso al pannello AI](assets/ai-login.webp)

*Figura 1 — Accesso al pannello AI (`/ai/admin/login`). Secondo `screenshots.json` le schermate sono state catturate su `trade.local` (2026-12-01), in un'altra installazione di questo modulo condiviso, non in Quaeris: menu, campi e pulsanti sono quelli del modulo, marchio e dati no (#1315). Ricattura desktop/mobile su Quaeris: in attesa.*

Nella prova l'accesso è stato verificato solo con un account super-admin sintetico. Nel codice le resource negano
ogni abilità fuori da `super-admin` e `ai::admin`, e Completion, Fine-tuning e Impostazioni sono solo per il
super-admin; il collaudo a video per ruolo non è stato fatto.

## Navigazione

La barra laterale raggruppa le voci così (gruppo «Assistente AI» e «Configurazione»):

- **Assistente AI**: Completion, Fine Tuning, Proposte di azione AI, Base di conoscenza.
- **Clienti potenziali**: elenco prospect (gruppo omonimo, `lang/it/ai_prospect.php`). Nella schermata storica del
  1/12/2026 la voce mostra ancora la chiave grezza `ai prospect.navigation`: nel codice attuale l'etichetta è
  «Clienti potenziali», ma la resa non è ricatturata.
- **Configurazione**: Impostazioni.
- In fondo: «Pannello principale» per tornare al pannello generale.

La voce «Dashboard» è in cima alla barra laterale, sopra il gruppo «Assistente AI» (vedi «Difetti noti», punto 2).

## Dashboard

![Dashboard AI](assets/ai-dashboard.webp)

*Figura — Dashboard AI. Cattura 2026-12-01, rotta `/ai/admin` (http://trade.local/ai/admin), sha256 verificato 2026-12-27 da screenshots.json (base dev 99eb2d4714).*

Nella schermata storica la pagina ha solo il titolo «Dashboard» e nessun contenuto. Nel codice attuale
`Modules\AI\Filament\Pages\Dashboard` estende `XotBaseDashboard`, che registra `PanelOverviewWidget` (le sezioni
del pannello): la dashboard non è più vuota nel codice, ma con il modulo spento la resa attuale non è provata.

## Proposte di azione AI

Le proposte sono azioni che l'assistente propone e che un utente deve confermare o annullare (le etichette degli stati vengono da `AiActionProposalStatusEnum`).

Colonne dell'elenco (`AiActionProposalsTable.php`): «Anteprima» (prima colonna, a capo), «Stato», «Tipo»,
«Creata il». La colonna «Conversazione» (`thread.public_id`) è nascosta di default. Filtri: «Stato» e «Tipo»
(scelta multipla).

![Elenco proposte di azione](assets/ai-proposals-list.webp)

*Figura — Elenco proposte di azione. Cattura 2026-12-01, rotta `/ai/admin/ai-action-proposals` (http://trade.local/ai/admin/ai-action-proposals), sha256 verificato 2026-12-27 da screenshots.json (base dev 99eb2d4714).*

Stati previsti: In attesa, Annullata, Confermata, Eseguita, Fallita. Le azioni di riga «Conferma» e «Annulla» compaiono solo negli stati che le consentono (`canBeConfirmed()`, `canBeCancelled()`); non sono state provate perché la lista è vuota.

Non esiste un form di creazione manuale: la risorsa espone solo elenco e dettaglio, perché creare o modificare una proposta a mano falserebbe il registro delle decisioni. Nel menu, un badge giallo conta le proposte in attesa di decisione. 

## Base di conoscenza

È il testo ufficiale da cui l'assistente risponde: le risposte si scrivono e si correggono qui.

Colonne dell'elenco (`AiKnowledgeEntriesTable.php`): `id`, «Raccolta», «Domanda», «Attiva», «Aggiornata il». La colonna «Risposta» è nascosta di default.

> **Figura ritirata come evidenza:** Elenco base di conoscenza. I byte e SHA-256 dell'asset corrente non coincidono con il manifesto storico; conservato in Git, da ricatturare. [Manifesto](screenshots.json).

Form di creazione (`AiKnowledgeEntryForm.php`):

| Campo | Obbligatorio | Note |
|---|---|---|
| Raccolta | sì | massimo 255 caratteri; identifica il progetto o il cliente |
| Attiva | no | attiva di default |
| Domanda tipo | sì | testo |
| Risposta ufficiale | sì | testo, 6 righe |
| Parole chiave | no | campo a tag |

![Nuova voce della base di conoscenza](assets/ai-knowledge-create.webp)

*Figura — Nuova voce della base di conoscenza. Cattura 2026-12-01, rotta `/ai/admin/ai-knowledge-entries/create` (http://trade.local/ai/admin/ai-knowledge-entries/create), sha256 verificato 2026-12-27 da screenshots.json (base dev 99eb2d4714).*

## Clienti potenziali

Coda dei prospect (`AiProspectResource`, etichetta «Clienti potenziali»):
elenco, creazione, dettaglio e modifica. Colonne dell'elenco
(`AiProspectsTable.php`): id, «Azienda» (name, ricercabile), «Settore»
(industry, badge), «Città» (city, ricercabile), stato e fonte (badge), data
della fonte; filtro per stato. L'eventuale contatto resta una bozza che una
persona deve approvare: il modulo non invia messaggi in automatico.

## Completion

Pagina solo per il super-admin, con un solo campo, «Prompt» (obbligatorio), e due pulsanti: «Genera completamento»
e «Analizza il sentiment». Inviano il testo a un servizio LLM esterno: nella documentazione non sono stati premuti,
quindi la risposta del modello non è descritta.

![Completion](assets/ai-completion.webp)

*Figura — Completion. Cattura 2026-12-01, rotta `/ai/admin/completion` (http://trade.local/ai/admin/completion), sha256 verificato 2026-12-27 da screenshots.json (base dev 99eb2d4714).*

## Fine-tuning

Campi del form (`Modules/AI/app/Filament/Pages/FineTuning.php`):

| Campo | Default | Vincoli |
|---|---|---|
| Tasso di apprendimento | 0.001 | obbligatorio, numero, minimo 0 |
| Dimensione del batch | 32 | obbligatorio, numero, minimo 1 |
| Epoche | 10 | obbligatorio, numero, minimo 1 |
| Dataset | Dataset 1 | obbligatorio; scelte «Dataset 1», «Dataset 2» |
| File del dataset | — | obbligatorio, caricamento file |

Il pulsante «Avvia fine-tuning» invia i dati e il file all'endpoint configurato in `ai.backend_api.fine_tuning_url` (servizio esterno). Non è stato premuto. Esito atteso: notifica di successo o di errore.

![Fine-tuning](assets/ai-fine-tuning.webp)

*Figura — Fine-tuning. Cattura 2026-12-01, rotta `/ai/admin/fine-tuning` (http://trade.local/ai/admin/fine-tuning), sha256 verificato 2026-12-27 da screenshots.json (base dev 99eb2d4714).*

## Impostazioni

Pagina `SettingPage.php` (`/ai/admin/setting`), solo per il super-admin. Campi del form, come da codice a
`cfb2f05989`: `chat_model` (obbligatorio, max 120 caratteri; predefinito `gpt-4o-mini`), `chat_temperature`
(0–2, predefinita 0.3), `timeout` (5–300 s, predefinito 30), `retry_attempts` (1–10, predefinito 3),
`openai_base_url` (URL obbligatorio, predefinito `https://api.openai.com/v1`), `free_models_only` (interruttore,
attivo di predefinito), provider e modelli per visione e assistente (`vision_providers`, `vision_models`,
`vision_timeout` 10–600 s, `image_model`, `assistant_providers`, `assistant_models`, `assistant_timeout` 5–120 s).
I vecchi campi `model`, `temperature` e `max_tokens` non esistono più nel form.

La chiave API OpenAI non è un campo del form: resta in `.env` (`services.openai.api_key`), come dichiarato nel docblock di `SettingPage.php`.

> **Figura ritirata come evidenza:** Impostazioni AI. I byte e SHA-256 dell'asset corrente non coincidono con il manifesto storico; conservato in Git, da ricatturare. [Manifesto](screenshots.json).

La descrizione storica del form (modelli a tendina, `max_tokens` 1500) non vale più: i campi correnti sono quelli
elencati sopra, da verificare a video quando il modulo sarà attivo.

## Difetti noti

1. **Dashboard vuota nella schermata storica, non più nel codice.** `XotBaseDashboard` registra ora
   `PanelOverviewWidget`; resta nel modulo la vista `resources/views/filament/pages/dashboard.blade.php` (solo
   `<x-filament::page>` vuoto), che la classe `Dashboard` non usa: da rimuovere o tornare a usare. Resa attuale
   non provata (modulo spento). Evidenza storica: [ai-dashboard](assets/ai-dashboard.webp).
2. **Gruppo grezzo per la Dashboard (corretto da un'altra modifica nella stessa sessione).** La sidebar mostrava la chiave «.navigation» (poi «dashboard.navigation»): `GetTransKeyAction` per `Modules\AI\Filament\Pages\Dashboard` restituiva `ai::` e il runtime di Xot scriveva nei file di lingua un segnaposto con il nome della chiave. Ora `Dashboard` estende `XotBaseDashboard`: la voce è in cima alla barra laterale, senza gruppo, e la route è `/ai/admin` (prima `/ai/admin/dashboard`, ora 404). Evidenza: [ai-dashboard](assets/ai-dashboard.webp). Il file spurio `lang/it/.php` non è presente a `cfb2f05989`. Resta il rischio che la scrittura automatica di Xot
(`AutoLabelAction.php`) ricrei segnaposto per le chiavi mancanti: controllare i file di lingua prima di ogni commit.
3. **Impostazioni: falso positivo dello strumento di cattura (risolto).** La regex dei campi «segreti» di `bashscripts/tools/docs/manual-screenshots.mjs` conteneva `token`, quindi `form.max_tokens` (numero di token massimi, non un segreto) faceva fallire la cattura. Ora `token` non vale se seguito da `s` e i campi numerici sono esclusi: la pagina è stata fotografata. Nella stessa cattura il testo d'aiuto «Casualita'» (apostrofo al posto di «à») è stato corretto in `lang/it/setting.php`.
4. **Titoli in maiuscole.** Il titolo delle pagine applica il title case all'italiano: «Nuovo Voce Della Base Di Conoscenza», «Proposte Di Azione AI». Evidenza: [ai-knowledge-create](assets/ai-knowledge-create.webp), [ai-proposals-list](assets/ai-proposals-list.webp). Causa probabile in Xot (`Str::title` sul titolo della pagina), non nel modulo.
5. **Doppio pulsante «Nuovo» nelle liste.** Compare sia come «+ Nuovo» in testata sia come «Nuovo» nella toolbar. Comportamento condiviso da tutte le liste Xot (`HasXotTable::getTableHeaderActions` e `XotBaseListRecords::getHeaderActions`), non specifico di AI.
6. **Etichette di form e tabelle.** Corrette in questa sessione aggiungendo `lang/it/ai_action_proposal_form.php`, `lang/it/ai_knowledge_entry_form.php`, `lang/it/ai_knowledge_entries.php` e sistemando i segnaposto di `ai_action_proposals.php`, `ai_action_proposal.php`, `completion.php`, `fine_tuning.php`. Resta un problema di fondo in Xot: `Modules/Xot/app/Actions/Filament/AutoLabelAction.php` (righe 68–90) scrive a runtime nei file di lingua segnaposto per le chiavi mancanti (il nome del campo, es. `type`, `create`), e riapplica l'etichetta solo se la chiave esiste già. Dopo le correzioni i file sono stati riscritti dal runtime con nuove chiavi segnaposto (`fine_tuning.php`, `ai_knowledge_entries.php`, `ai_action_proposal.php`): da controllare prima di ogni commit.
7. **Commento del form Base di conoscenza non allineato.** Il docblock di `AiKnowledgeEntryForm.php` dice che le etichette vengono da `ai::ai_knowledge_entry.fields.*`, ma la chiave effettiva è `ai::ai_knowledge_entry_form` (verificato con `GetTransKeyAction`). Non modificato: è un commento, e il file PHP non è stato toccato.
8. **Pulsanti che chiamano servizi esterni.** «Genera completamento», «Analizza il sentiment» e «Avvia fine-tuning» inviano dati a servizi LLM/backend esterni. Non sono stati premuti durante la documentazione; il loro comportamento reale non è verificato qui.

## Fonti

- `laravel/Modules/AI/app/Filament/Resources/AiActionProposalResource.php` e relativi `Schemas/` e `Tables/`
- `laravel/Modules/AI/app/Filament/Resources/AiKnowledgeEntryResource.php` e relativi `Schemas/` e `Tables/`
- `laravel/Modules/AI/app/Filament/Resources/AiProspectResource.php` e relativi `Schemas/` e `Tables/`
- `laravel/Modules/AI/app/Filament/Pages/` (Completion, FineTuning, SettingPage, Dashboard)
- `laravel/Modules/AI/lang/it/` (etichette)
- `php artisan route:list --path=ai/admin --json`
- Screenshot e manifest in `assets/` e [screenshots.json](screenshots.json)

## Riferimenti semantici per gli agenti AI (@see)

@see laravel/Modules/AI/app/Filament/Resources/AiActionProposalResource.php
@see laravel/Modules/AI/app/Filament/Resources/AiKnowledgeEntryResource.php
@see laravel/Modules/AI/app/Filament/Pages/Completion.php
@see laravel/Modules/AI/app/Filament/Pages/FineTuning.php
@see laravel/Modules/AI/app/Filament/Pages/SettingPage.php
@see laravel/Modules/AI/app/Filament/Pages/Dashboard.php
@see laravel/Modules/AI/lang/it/ai_action_proposal_form.php
@see laravel/Modules/AI/lang/it/ai_knowledge_entry_form.php
@see laravel/Modules/AI/lang/it/ai_knowledge_entries.php
@see laravel/Modules/AI/lang/it/setting.php
@see laravel/Modules/AI/docs/manuals/screenshots.json
@see laravel/Modules/Xot/app/Actions/Filament/AutoLabelAction.php
