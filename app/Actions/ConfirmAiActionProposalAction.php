<?php

declare(strict_types=1);

namespace Modules\AI\Actions;

use Illuminate\Support\Carbon;
use Modules\AI\Adapters\AiActionHandlerRegistry;
use Modules\AI\Enums\AiActionProposalStatusEnum;
use Modules\AI\Models\AiActionProposal;
use Spatie\QueueableAction\QueueableAction;

/**
 * Confirms a pending `AiActionProposal` and immediately executes it via the
 * handler registered in {@see AiActionHandlerRegistry} for its `type`.
 *
 * On success the proposal is marked `executed`, on failure `failed` with the
 * error message stored for audit/debugging.
 *
 * Only a `pending` proposal is executed, and the pending → confirmed step is a single
 * conditional UPDATE: two admins pressing "Confirm" together (or a double click) execute it
 * once. A proposal that is no longer pending is returned unchanged.
 */
class ConfirmAiActionProposalAction
{
    use QueueableAction;

    public function __construct(private readonly AiActionHandlerRegistry $registry) {}

    public function execute(AiActionProposal $proposal, int|string $confirmedByUserId): AiActionProposal
    {
        $now = Carbon::now();
        $claimed = AiActionProposal::query()
            ->whereKey($proposal->getKey())
            ->where('status', AiActionProposalStatusEnum::PENDING->value)
            ->update([
                'status' => AiActionProposalStatusEnum::CONFIRMED->value,
                'confirmed_by_user_id' => (string) $confirmedByUserId,
                'confirmed_at' => $now,
                'updated_at' => $now,
            ]);
        $proposal->refresh();
        if ($claimed === 0) {
            return $proposal;
        }

        $handler = $this->registry->get($proposal->type);

        if ($handler === null) {
            $proposal->forceFill([
                'status' => AiActionProposalStatusEnum::FAILED,
                'error' => "No AiActionHandler registered for type [{$proposal->type}].",
            ])->save();

            return $proposal;
        }

        try {
            $result = $handler->handle($proposal);

            $proposal->forceFill([
                'status' => AiActionProposalStatusEnum::EXECUTED,
                'executed_at' => Carbon::now(),
                'result' => $result,
            ])->save();
        } catch (\Throwable $throwable) {
            $proposal->forceFill([
                'status' => AiActionProposalStatusEnum::FAILED,
                'error' => $throwable->getMessage(),
            ])->save();
        }

        return $proposal;
    }
}
