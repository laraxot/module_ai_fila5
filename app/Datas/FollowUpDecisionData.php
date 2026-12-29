<?php

declare(strict_types=1);

namespace Modules\AI\Datas;

use Carbon\CarbonImmutable;
use Modules\AI\Enums\FollowUpStateEnum;
use Modules\AI\Enums\FollowUpStopReasonEnum;
use Spatie\LaravelData\Data;

/**
 * Esito di `NextFollowUpAction`.
 *
 * `step` (1-based) e `dueAt` valgono solo per `due` e `waiting`; `stopReason` solo per `stopped`.
 * Gli altri campi restano null.
 *
 * @see FollowUpStopReasonEnum
 */
final class FollowUpDecisionData extends Data
{
    public function __construct(
        public FollowUpStateEnum $state,
        public ?int $step = null,
        public ?CarbonImmutable $dueAt = null,
        public ?FollowUpStopReasonEnum $stopReason = null,
    ) {
    }

    public static function stopped(FollowUpStopReasonEnum $stopReason): self
    {
        return new self(state: FollowUpStateEnum::STOPPED, stopReason: $stopReason);
    }
}
