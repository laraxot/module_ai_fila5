<?php

declare(strict_types=1);

namespace Modules\AI\Actions;

use Modules\AI\Enums\AiActionProposalStatusEnum;
use Modules\AI\Models\AiActionProposal;
use Modules\AI\Models\AiThread;
use Ramsey\Uuid\Uuid;
use Spatie\QueueableAction\QueueableAction;

/**
 * Creates a new pending `AiActionProposal` for a thread.
 *
 * @see docs/contracts/create-ai-action-proposal-action.md
 *
 * @contract docs/contracts/create-ai-action-proposal-action.md
 */
class CreateAiActionProposalAction
{
    use QueueableAction;

    /**
     * @param  AiThread|null  $thread  null per le proposte di sistema (es. lavoro pianificato)
     * @param  int|string|null  $proposedByUserId  id numerico o UUID; null = proposta di sistema
     * @param  array<string, mixed>  $payload
     */
    public function execute(
<<<<<<< .merge_file_qOXPQL
        ?AiThread $thread,
=======
        AiThread $thread,
>>>>>>> .merge_file_569q46
        int|string|null $proposedByUserId,
        string $type,
        array $payload,
        ?string $preview = null,
    ): AiActionProposal {
        $proposal = new AiActionProposal();
        $proposal->fill([
            'public_id' => Uuid::uuid4()->toString(),
<<<<<<< .merge_file_qOXPQL
            'ai_thread_id' => $thread?->getKey(),
=======
            'ai_thread_id' => $thread->getKey(),
>>>>>>> .merge_file_569q46
            'proposed_by_user_id' => $proposedByUserId === null ? null : (string) $proposedByUserId,
            'type' => $type,
            'payload' => $payload,
            'preview' => $preview,
            'status' => AiActionProposalStatusEnum::PENDING,
        ]);
        $proposal->save();

        return $proposal;
    }
}
