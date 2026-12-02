<?php

declare(strict_types=1);

namespace Modules\AI\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Modules\AI\Enums\ProspectStageEnum;

/**
 * A business-level prospect, not a personal contact. Messages are never sent from here: the module only drafts,
 * records approved activity and checks the legal basis.
 *
 * @property int $id
 * @property string $workspace
 * @property string $fingerprint
 * @property string $name
 * @property string|null $website
 * @property string|null $domain
 * @property string|null $category
 * @property string|null $city
 * @property string|null $country
 * @property string $source_provider
 * @property string $source_url
 * @property list<array<string, mixed>>|null $signals
 * @property int $score
 * @property ProspectStageEnum $stage
 * @property bool $is_suppressed
 * @property int|null $deal_value first-year value in cents
 * @property string $currency
 * @property Carbon|null $expected_close_on
 * @property Carbon|null $revisit_on
 * @property string|null $next_step
 * @property string|null $lost_reason
 * @property Carbon|null $stage_changed_at
 * @property Carbon|null $discovered_at
 * @property Carbon|null $researched_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, AiProspectActivity> $activities
 *
 * @method static Builder<static> query()
 */
class AiProspect extends BaseModel
{
    protected $table = 'ai_prospects';

    /** @var list<string> */
    protected $fillable = [
        'workspace', 'fingerprint', 'name', 'website', 'domain', 'category',
        'city', 'country', 'source_provider', 'source_url', 'signals', 'score',
        'stage', 'is_suppressed', 'discovered_at', 'researched_at',
        'deal_value', 'currency', 'expected_close_on', 'revisit_on', 'next_step', 'lost_reason', 'stage_changed_at',
    ];

    /** @var array<string, mixed> */
    protected $attributes = [
        'stage' => 'discovered',
        'score' => 0,
        'is_suppressed' => false,
        'currency' => 'EUR',
    ];

    /** @return HasMany<AiProspectActivity, $this> */
    public function activities(): HasMany
    {
        return $this->hasMany(AiProspectActivity::class, 'ai_prospect_id')->orderBy('occurred_at')->orderBy('id');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'signals' => 'array',
            'score' => 'integer',
            'stage' => ProspectStageEnum::class,
            'is_suppressed' => 'boolean',
            'deal_value' => 'integer',
            'expected_close_on' => 'date',
            'revisit_on' => 'date',
            'stage_changed_at' => 'datetime',
            'discovered_at' => 'datetime',
            'researched_at' => 'datetime',
        ];
    }
}
