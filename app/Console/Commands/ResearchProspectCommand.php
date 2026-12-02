<?php

declare(strict_types=1);

namespace Modules\AI\Console\Commands;

use Illuminate\Console\Command;
use Modules\AI\Actions\Prospecting\ResearchProspectAction;
use Modules\AI\Actions\Prospecting\ResearchProspectWebsiteAction;
use Throwable;

/**
 * Research one prospect: from a saved HTML file (--html with --source-url) or from its website through the
 * SSRF-safe fetcher, which stays off until `ai.prospecting.fetch.enabled` is set.
 */
final class ResearchProspectCommand extends Command
{
    protected $signature = 'ai:prospects:research
        {workspace : Authorized workspace identifier}
        {id : Prospect id}
        {--html= : Local HTML file of the public page}
        {--source-url= : Public URL the HTML file was saved from}';

    protected $description = 'Read one public page of a prospect and record its signals and score (no contact)';

    public function handle(ResearchProspectAction $research, ResearchProspectWebsiteAction $website): int
    {
        $workspace = (string) $this->argument('workspace');
        $id = (int) $this->argument('id');
        $html = $this->option('html');

        try {
            if (is_string($html) && $html !== '') {
                $source = $this->option('source-url');
                if (! is_string($source) || $source === '' || ! is_file($html) || filesize($html) > 524288) {
                    $this->error('Serve un file HTML leggibile (massimo 512 KB) e --source-url.');

                    return self::FAILURE;
                }
                $prospect = $research->execute($workspace, $id, (string) file_get_contents($html), $source);
            } else {
                $prospect = $website->execute($workspace, $id);
            }
        } catch (Throwable $exception) {
            $this->error('Analisi rifiutata: '.$exception->getMessage());

            return self::FAILURE;
        }

        $this->info($prospect->name.': punteggio '.$prospect->score.'/100, '.count($prospect->signals ?? []).' segnali.');

        return self::SUCCESS;
    }
}
