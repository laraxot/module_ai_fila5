<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting;

use Illuminate\Validation\ValidationException;
use Modules\AI\Models\AiProspect;
use Spatie\QueueableAction\QueueableAction;

/**
 * Fetches the prospect's declared website through the SSRF-safe fetcher (off by default) and researches it.
 * One public page per site; a redirect to another domain is refused by ResearchProspectAction.
 */
final class ResearchProspectWebsiteAction
{
    use QueueableAction;

    public function __construct(
        private readonly FindActiveProspectAction $find,
        private readonly FetchPublicPageAction $fetch,
        private readonly ResearchProspectAction $research,
    ) {}

    public function execute(string $workspace, int $id): AiProspect
    {
        $prospect = $this->find->execute($workspace, $id);
        if ($prospect->website === null) {
            throw ValidationException::withMessages(['id' => 'Il prospect non ha un sito da analizzare.']);
        }

        $page = $this->fetch->execute($prospect->website);

        return $this->research->execute($workspace, $id, $page->html, $page->finalUrl);
    }
}
