<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting;

use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Modules\AI\Enums\ProspectStageEnum;
use Modules\AI\Models\AiProspect;
use Spatie\QueueableAction\QueueableAction;

/**
 * Ingests one public HTML page whose host matches the prospect's website: signals, score, stage "researched".
 * The page comes from FetchPublicPageAction (ResearchProspectWebsiteAction) or from a file a person saved.
 */
final class ResearchProspectAction
{
    use QueueableAction;

    public function __construct(
        private readonly FindActiveProspectAction $find,
        private readonly NormalizeProspectCandidateAction $normalize,
        private readonly ExtractProspectSignalsAction $extract,
        private readonly ScoreProspectAction $score,
        private readonly MoveProspectStageAction $move,
    ) {}

    public function execute(string $workspace, int $id, string $html, string $sourceUrl): AiProspect
    {
        $prospect = $this->find->execute($workspace, $id);
        if ($prospect->domain === null) {
            throw ValidationException::withMessages(['id' => 'Il prospect non ha un sito da analizzare.']);
        }

        $source = $this->normalize->execute($workspace, [
            'name' => $prospect->name,
            'source_url' => $sourceUrl,
            'website' => $sourceUrl,
        ]);
        if ($source['domain'] !== $prospect->domain) {
            throw ValidationException::withMessages(['source_url' => 'La fonte non appartiene al dominio del prospect.']);
        }

        $signals = $this->extract->execute($html, $sourceUrl);
        $ranking = $this->score->execute($prospect->website, $signals);
        $prospect->fill([
            'signals' => $signals,
            'score' => $ranking['score'],
            'researched_at' => Carbon::now(),
        ]);
        $prospect->save();

        // A fresh audit never resets a stage chosen by a person: the move is automatic, so forward only.
        return $this->move->execute($prospect, ProspectStageEnum::RESEARCHED, automatic: true);
    }
}
