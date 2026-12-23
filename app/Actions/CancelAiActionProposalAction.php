<?php

declare(strict_types=1);

namespace Modules\AI\Actions;

use Modules\AI\Enums\AiActionProposalStatusEnum;
use Modules\AI\Models\AiActionProposal;
use Spatie\QueueableAction\QueueableAction;

/**
 * Rejects (cancels) a pending `AiActionProposal` without executing it. A proposal that is
 * no longer pending (already executed, failed or rejected) is left unchanged.
 */
class CancelAiActionProposalAction
{
    use QueueableAction;

    public function execute(AiActionProposal $proposal): AiActionProposal
    {
        AiActionProposal::query()
            ->whereKey($proposal->getKey())
            ->where('status', AiActionProposalStatusEnum::PENDING->value)
            ->update(['status' => AiActionProposalStatusEnum::CANCELLED->value, 'updated_at' => now()]);
        $proposal->refresh();

        return $proposal;
    }
}
