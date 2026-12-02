<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting;

use Illuminate\Validation\ValidationException;
use Modules\AI\Models\AiProspect;
use Modules\AI\Models\AiProspectSuppression;
use Spatie\QueueableAction\QueueableAction;

/**
 * The one gate every prospect operation goes through: the prospect must belong to the workspace and must not be
 * suppressed, whether by its own flag or by a tombstone left from an earlier import.
 */
final class FindActiveProspectAction
{
    use QueueableAction;

    public function execute(string $workspace, int $id): AiProspect
    {
        $prospect = AiProspect::query()->where('workspace', $workspace)->whereKey($id)->first();

        if (! $prospect instanceof AiProspect || $prospect->is_suppressed || $this->isSuppressed($workspace, $prospect->fingerprint)) {
            throw ValidationException::withMessages(['id' => 'Prospect non disponibile in questo workspace.']);
        }

        return $prospect;
    }

    public function isSuppressed(string $workspace, string $fingerprint): bool
    {
        return AiProspectSuppression::query()
            ->where('workspace', $workspace)
            ->where('fingerprint', $fingerprint)
            ->exists();
    }
}
