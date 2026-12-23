<?php

declare(strict_types=1);

namespace Modules\AI\Providers;

// ---- bases --
use Modules\AI\Adapters\AiActionHandlerRegistry;
use Modules\AI\Adapters\Handlers\McpToolProposalHandler;
use Modules\Xot\Providers\XotBaseServiceProvider;

class AIServiceProvider extends XotBaseServiceProvider
{
    public string $name = 'AI'; // lower del nome

    // Senza, module_dir restava la cartella di Xot: il modulo cercava comandi e migrazioni di Xot col proprio
    // namespace (classi inesistenti, migrazioni caricate due volte). Audit di rilascio 17/11/2026.
    protected string $module_dir = __DIR__;

    public function register(): void
    {
        parent::register();

        // L'agente in chat propone i tool MCP che cambiano dati: dopo la conferma li esegue questo handler
        $this->app->singleton(AiActionHandlerRegistry::class, static fn (): AiActionHandlerRegistry => (new AiActionHandlerRegistry)->register(new McpToolProposalHandler));
    }
}
