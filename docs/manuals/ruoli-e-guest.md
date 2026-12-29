# Manuali per tipo di utente — AI (`module_ai_fila5`)

> Prototipo wave9 lane-B (2026-12-28), aggiornamento **in place** di questo stesso
> file già landato wave6/7 (manuals 16/16): landing = sostituzione 1 file, **net
> +0 .md, +0 sottocartelle**, nessun duplicato. Screenshot reali nuovi: **0**
> (boot/clone non disponibili in questa lane, zorin host-key wave8 non bypassata;
> nessun mockup). Funzioni non provate = **da verificare su clone/app**, mai inventate.
> Real trading OFF/kill switch dove pertinente; nessuna credenziale in questo manuale.

Regola Marco 2026-12-26: `docs/manuals/` = manuale per ogni tipo di utente reale
più utente non loggato (guest); ogni `docs/` max **100 .md / 10 sottocartelle**
ricorsive, guard `tools/docs-limits.sh docs` (già landato wave6/7, non duplicare).

## Indice manuals esistenti (census remoto wave6, anti-duplicato)
- [indice-audit-2026-12-25.md](indice-audit-2026-12-25.md)
- [manuale-audit-2026-12-25.md](manuale-audit-2026-12-25.md)
- [manuale-utente.md](manuale-utente.md)
- [piano-screenshot-audit-2026-12-25.md](piano-screenshot-audit-2026-12-25.md)
- [user-manual.md](user-manual.md)
- [ruoli-e-guest.md](ruoli-e-guest.md) — questo file (indice ruoli/screenshot/troubleshooting)

Focus census di questo repo: prompt/model/provider, costi, privacy dati, fallback deterministico (focus census, non prova funzioni).

## Ruoli reali (evidenza codice, niente inventato)
| Ruolo | Evidenza | Manuale/superficie |
|---|---|---|
| guest (non loggato) | regola Marco + superficie pubblica `/it` (Four/base) | questo file §Guest; nessun dato personale, nessun ordine |
| `user` | `RoleSeeder` (User, guard web) | manuale utente esistente se in indice; funzioni fini da verificare |
| `admin` | `RoleSeeder` | manuale admin esistente se in indice |
| `super-admin` | `RoleSeeder`, `Gate::before` tutti i permessi web | manuale superadmin esistente se in indice |
| `moderator`, `editor` | `RoleSeeder` (condivisi fra progetti) | superficie in questo repo **da verificare** (census policy): nessun manuale dedicato finché non provata |
| operatore = ruolo pannello | `PanelRoleSeeder` (Xot): ruolo omonimo al pannello, `canAccessPanel()`; provati `trade::admin`, `user::admin` | manuale operatore in Trade/base; per altri pannelli nome/ruolo da census pannelli, non inventare |
| amministratore demo / operatore demo | `TradeDemoSeeder`: admin=`trade::admin`+`user::admin`+`super-admin`, operatore=solo `trade::admin`, dati finti, mai produzione | solo demo/screenshot |
| `UserType`: master_admin/backoffice_user/customer_user/system/technician (api) | enum User | tipi, non manuali dedicati finché superficie reale non provata |
| owner/foreman/worker | `CompanyRoleEnum` condiviso dominio ditta | **non** ruoli Trade, esclusi |

## Guest (non loggato)
Può: vedere solo superfici pubbliche provate (front `/it` dove applicabile).
Non può: dati personali, pannelli, ordini/azioni. Redirect login/403 su route
protette = comportamento atteso da catturare in S11, non un difetto da aggirare.

## Utente (`user`)
Manuale dedicato: vedi indice sopra (se assente, gap dichiarato, non colmato con
funzioni inventate). Flussi fini, permessi e route: da verificare su clone
(`route:list`, policy, pagine Folio/Volt, risorse Filament) prima di descriverli.

## Operatore (ruolo pannello)
Accesso solo con ruolo omonimo al pannello (`canAccessPanel()`). In Trade/base:
operatore demo = `trade::admin`, kill switch ON, live OFF di default, paper/demo
etichettati, approvazione Marco per primo ordine reale (capitoli 02/03 esistenti).
In questo repo: pannello/route/azioni da census; prima di modifiche lock
multi-agente + prototipo Laraxot esistente (enum/Filament/Actions, no controller).

## Admin / super-admin
`admin`/`super-admin` da `RoleSeeder`; super-admin passa `Gate::before`.
Gestione utenti/ruoli solo dove superficie provata da census. Mai segreti,
credenziali o saldi reali in manuali/screenshot; rotazione segreti = azione Marco.

## Screenshot reali — piano S01–S12 per ruolo (stato: 0 nuovi)
Regole: app vera da clone, seed demo (`TradeDemoSeeder` dove applicabile), dati
sintetici etichettati `DEMO DATA`, kill switch ON visibile dove pertinente,
PNG in `docs/manuals/screenshots/` (sottocartella da conteggiare nel cap: crearla
solo a consolidamento/cattura, non in questo pacchetto), didascalia route/data/ruolo.
Route non note = da census `php artisan route:list`, mai inventate.
| ID | Ruolo | Route/stato | Viewport | File | Stato |
|---|---|---|---|---|---|
| S01 | guest | route pubblica da census (front /it se tema Four/base) | desktop 1440x1000 | `screenshots/s01-guest-front-desktop.png` | DA CATTURARE |
| S02 | guest | stessa route S01 | mobile 390x844 | `screenshots/s02-guest-front-mobile.png` | DA CATTURARE |
| S03 | guest→login | route login da census route:list | desktop | `screenshots/s03-login-desktop.png` | DA CATTURARE |
| S04 | user | superficie utente da census (se esiste; altrimenti N/A motivato) | desktop | `screenshots/s04-user-desktop.png` | DA CATTURARE |
| S05 | user | dettaglio modulo da census, dati sintetici DEMO | mobile | `screenshots/s05-user-dettaglio-mobile.png` | DA CATTURARE |
| S06 | operatore (ruolo pannello) | pannello Filament da census, lista principale | desktop | `screenshots/s06-operatore-lista-desktop.png` | DA CATTURARE |
| S07 | operatore | dettaglio/modifica demo, nessun dato reale | desktop | `screenshots/s07-operatore-dettaglio-desktop.png` | DA CATTURARE |
| S08 | admin | pannello admin da census | desktop | `screenshots/s08-admin-desktop.png` | DA CATTURARE |
| S09 | super-admin | ruoli/permessi se superficie esiste, altrimenti N/A motivato | desktop | `screenshots/s09-super-admin-ruoli-desktop.png` | DA CATTURARE |
| S10 | operatore/admin | stato vuoto (nessun record demo) | desktop | `screenshots/s10-stato-vuoto-desktop.png` | DA CATTURARE |
| S11 | guest/user senza permesso | accesso negato 403/redirect login su route protetta | desktop | `screenshots/s11-accesso-negato-desktop.png` | DA CATTURARE |
| S12 | operatore | pannello mobile + stato errore/loading se riproducibile | mobile | `screenshots/s12-operatore-mobile.png` | DA CATTURARE |

## Troubleshooting (azioni sicure)
| Sintomo | Causa nota/da verificare | Azione sicura |
|---|---|---|
| 403 su pannello | ruolo pannello assente (`canAccessPanel`) | assegnare ruolo omonimo da admin, non bypassare policy |
| Guest vede dati/azioni | superficie pubblica troppo aperta | stop, census policy/route, fix + test prima di screenshot |
| Manuale descrive funzione assente | docs non allineati al codice | marcare da-verificare/rimuovere affermazione, census clone |
| Screenshot mancanti | boot/clone assenti in lane | piano S01–S12 sopra, niente mockup |
| Docs sopra cap | census sotto | consolidamento lossless, guard rosso finché >100/10 |
| GitHub 429 | lane parallele | stop duro GitHub, lavoro locale, ripresa sfalsata |
| Live/ordine bloccato (Trade/base) | kill switch ON / live OFF default | non forzare; gate+approvazione Marco |
| Focus specifico repo | prompt/model/provider, costi, privacy dati, fallback deterministico (focus census, non prova funzioni) | census mirato clone, test prima di affermare |

## Limiti docs e consolidamento (non cancellare in questo pacchetto)
Census wave6 (2026-12-26): **98 .md, 33 sottocartelle**
in `docs/` (+1 .md `ruoli-e-guest.md` landato wave6/7 ⇒ almeno 99;
ricontare da clone al landing): **FUORI LIMITE al census wave6: consolidamento necessario**.
Guard: `tools/docs-limits.sh docs` exit 1 sopra 100/10 (già presente, non duplicare).
Consolidamento BMAD+second brain lossless: tassonomia `manuals/`,
`manuals/screenshots/`, `wiki/`, `adr/`, `contracts/` (5 sottocartelle); merge
contenuto utile in pagine canoniche con indice/link corretti e grep termini chiave
prima di qualunque cancellazione; cancellazioni solo batch da clone (push snapshot
non cancella), mai perdere conoscenza per il numero. Questo pacchetto non cancella nulla.

Completezza prototipo wave9: Sviluppo 65% / Verificato 20% (rubrica lane-B:
indice/ruoli/utente-operatore-admin/piano screenshot/troubleshooting/cap/evidenza;
screenshot reali 0 e boot assente cappano Verificato). Rat-Man 🐀
