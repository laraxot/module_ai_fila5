<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting;

use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Modules\AI\Enums\ProspectStageEnum;
use Modules\AI\Models\AiProspect;
use Modules\AI\Models\AiProspectConsent;
use Modules\AI\Models\AiProspectSuppression;
use Spatie\QueueableAction\QueueableAction;

/**
 * Durable do-not-contact with workspace isolation: tombstone by fingerprint (survives re-import), every consent
 * revoked, stage rejected. There is no automatic unsuppression.
 */
final class SuppressProspectAction
{
    use QueueableAction;

    public function __construct(private readonly MoveProspectStageAction $move) {}

    public function execute(string $workspace, int $id, string $reason, ?string $by = null): AiProspect
    {
        $prospect = AiProspect::query()->where('workspace', $workspace)->whereKey($id)->first();
        $reason = trim($reason);
        if (! $prospect instanceof AiProspect || $reason === '' || mb_strlen($reason) > 255) {
            throw ValidationException::withMessages(['id' => 'Prospect o motivazione non validi per il workspace.']);
        }

        AiProspectSuppression::query()->updateOrCreate(
            ['workspace' => $workspace, 'fingerprint' => $prospect->fingerprint],
            ['reason' => $reason],
        );
        AiProspectConsent::query()
            ->where('workspace', $workspace)
            ->where('fingerprint', $prospect->fingerprint)
            ->whereNull('revoked_at')
            ->update(['revoked_at' => Carbon::now(), 'revoked_reason' => $reason]);

        $prospect->is_suppressed = true;
        $prospect->save();

        return $this->move->execute($prospect, ProspectStageEnum::REJECTED, $reason, $by);
    }
}
