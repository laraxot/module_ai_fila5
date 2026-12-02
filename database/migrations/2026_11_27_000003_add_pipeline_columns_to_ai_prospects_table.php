<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Dati commerciali del prospect (Closer pipeline): valore del primo anno in centesimi, chiusura prevista,
 * data da cui riprovare, prossimo passo e motivo della perdita.
 */
return new class extends XotBaseMigration
{
    protected ?string $table_name = 'ai_prospects';

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('deal_value')) {
                $table->unsignedBigInteger('deal_value')->nullable();
            }
            if (! $this->hasColumn('currency')) {
                $table->char('currency', 3)->default('EUR');
            }
            if (! $this->hasColumn('expected_close_on')) {
                $table->date('expected_close_on')->nullable();
            }
            if (! $this->hasColumn('revisit_on')) {
                $table->date('revisit_on')->nullable();
            }
            if (! $this->hasColumn('next_step')) {
                $table->string('next_step')->nullable();
            }
            if (! $this->hasColumn('lost_reason')) {
                $table->string('lost_reason')->nullable();
            }
            if (! $this->hasColumn('stage_changed_at')) {
                $table->timestamp('stage_changed_at')->nullable();
            }
        });
    }
};
