<?php

declare(strict_types=1);

namespace Modules\AI\Enums;

use Modules\AI\Datas\FollowUpDecisionData;

/**
 * Motivo per cui la cadenza di follow-up e' interrotta, in ordine di precedenza.
 *
 * Codici stabili: la traduzione e' compito dell'UI. Non rinominare i valori.
 *
 * @see FollowUpDecisionData::$stopReason
 * @see ../../../Xot/docs/adr/0053-const-solo-come-ultima-spiaggia.md
 */
enum FollowUpStopReasonEnum: string
{
    case SUPPRESSED = 'suppressed';
    case REPLIED = 'replied';
    case MEETING_BOOKED = 'meeting_booked';
    case MAX_ATTEMPTS = 'max_attempts';
    case MAX_AGE = 'max_age';
}
