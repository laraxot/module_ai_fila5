<?php

declare(strict_types=1);

namespace Modules\AI\Providers;

// ---- bases --
use Modules\AI\Adapters\AiActionHandlerRegistry;
use Modules\AI\Adapters\AssistantHandoffHandler;
use Modules\AI\Actions\Prospecting\Network\CurlHttpTransport;
use Modules\AI\Actions\Prospecting\Network\DnsHostResolver;
use Modules\AI\Console\Commands\AuditProspectHtmlCommand;
use Modules\AI\Console\Commands\DiscoverProspectsCommand;
use Modules\AI\Console\Commands\ImportProspectsCommand;
use Modules\AI\Console\Commands\ProspectAgendaCommand;
use Modules\AI\Console\Commands\ProspectForecastCommand;
use Modules\AI\Console\Commands\ResearchProspectCommand;
use Modules\AI\Contracts\HostResolverContract;
use Modules\AI\Contracts\HttpTransportContract;
use Modules\AI\Models\AiAgentMessage;
use Modules\AI\Models\AiAgentRun;
use Modules\Xot\Providers\XotBaseServiceProvider;
use NeuronAI\Chat\History\EloquentMessageStore;
use NeuronAI\Chat\History\MessageStoreInterface;
use NeuronAI\Workflow\Persistence\EloquentPersistence;
use NeuronAI\Workflow\Persistence\PersistenceInterface;

class AIServiceProvider extends XotBaseServiceProvider
{
    public string $name = 'AI'; // lower del nome

    public function register(): void
    {
        parent::register();

        $this->commands([
            ImportProspectsCommand::class,
            AuditProspectHtmlCommand::class,
            DiscoverProspectsCommand::class,
            ResearchProspectCommand::class,
            ProspectAgendaCommand::class,
            ProspectForecastCommand::class,
        ]);
        // Rete del prospecting: DNS e trasporto separati dalla policy, cosi' i test girano senza rete.
        $this->app->bind(HostResolverContract::class, DnsHostResolver::class);
        $this->app->bind(HttpTransportContract::class, CurlHttpTransport::class);

        // Agenti neuron-ai: conversazioni e run in pausa nel database del modulo, cosi' un'approvazione
        // riprende il run in una richiesta successiva (XotBaseAgent).
        $this->app->bind(MessageStoreInterface::class, static fn (): EloquentMessageStore => new EloquentMessageStore(AiAgentMessage::class));
        $this->app->bind(PersistenceInterface::class, static fn (): EloquentPersistence => new EloquentPersistence(AiAgentRun::class));

        // Handler di base del modulo; i moduli di dominio registrano i propri (e possono
        // sovrascrivere questi registrando lo stesso tipo).
        $this->app->singleton(
            AiActionHandlerRegistry::class,
            static fn (): AiActionHandlerRegistry => (new AiActionHandlerRegistry())
                ->register(new AssistantHandoffHandler()),
        );
    }
}
