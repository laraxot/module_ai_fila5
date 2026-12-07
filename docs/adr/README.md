# ADR — modulo AI

<!-- harness:owner-map:v1 -->
## Harness — decisioni owner-local e prove

Owner: **Modules/AI** (repository Git potenzialmente indipendente). [Decisione root](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [Xot ADR harness 0018](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot governance 0012](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [#95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [Indice gemello](../contracts/README.md).

Elencare scelte difficili da invertire in ADR MADR con Contesto, Driver, Alternative, Decisione, Conseguenze, Conferma. Non sostituire le ADR esistenti.

I contratti AI esistenti documentano Action con provider esterni, dati personali e invarianti ancora non dimostrate; non inferire che la prospezione clienti sia implementata solo perché la documentazione esiste.

**Task contract:** Story BMAD dell'owner, con `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi. **Verifica documentale:** `php .harness/bin/verify` dal repository base; **prova funzionale:** test Pest dell'owner e browser E2E, indipendenti. Assenza di gruppo Pest oppure suite non eseguita = **NON DIMOSTRATO**, mai PASS presunto.
