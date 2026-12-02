<?php

declare(strict_types=1);

namespace Modules\AI\Console\Commands;

use Illuminate\Console\Command;
use Modules\AI\Actions\Prospecting\ResearchProspectWebsiteAction;
use Throwable;

/**
 * Reads the prospect's website through the SSRF-safe fetcher, which stays off until
 * `ai.prospecting.site_fetch_enabled` is set. For a page saved by hand use `ai:prospects:audit-html`.
 */
final class ResearchProspectCommand extends Command
{
    protected $signature = 'ai:prospects:research
        {workspace : Authorized workspace identifier}
        {id : Prospect id}';

    protected $description = 'Read one public page of a prospect website and record signals and score (no contact)';

    public function handle(ResearchProspectWebsiteAction $research): int
    {
        try {
            $prospect = $research->execute((string) $this->argument('workspace'), (int) $this->argument('id'));
        } catch (Throwable $exception) {
            $this->error('Analisi rifiutata: '.$exception->getMessage());

            return self::FAILURE;
        }

        $this->info(($prospect->name ?? $prospect->domain ?? 'Prospect').': punteggio '.$prospect->score.'/100, '.count($prospect->signals ?? []).' segnali.');

        return self::SUCCESS;
    }
}
