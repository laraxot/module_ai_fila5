<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Base giuridica per contattare un prospect su un canale: chi l'ha data, come, quando scade, quando e' stata
 * revocata. Senza una riga valida i canali che raggiungono una persona restano chiusi (vedi
 * CheckProspectOutreachPermissionAction).
 */
return new class extends XotBaseMigration
{
    protected ?string $table_name = 'ai_prospect_consents';

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();
            $table->string('workspace', 96);
            $table->char('fingerprint', 64);
            $table->string('channel', 16);
            $table->string('purpose', 64)->default('marketing');
            $table->string('basis', 32);
            $table->text('evidence');
            $table->string('recorded_by', 36)->nullable();
            $table->timestamp('granted_at');
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->string('revoked_reason')->nullable();
            $table->index(['workspace', 'fingerprint', 'channel'], 'ai_prospect_consent_lookup');
            $this->updateTimestamps($table);
        });
    }
};
