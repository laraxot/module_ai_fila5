<?php

declare(strict_types=1);

namespace Modules\AI\Datas;

use Modules\AI\Actions\MakeAIRequestAction;
use Modules\AI\Filament\Pages\SettingPage;
use Modules\Xot\Datas\Concerns\MakesFromTenantConfig;
use Spatie\LaravelData\Data;

/**
 * Impostazioni di AI del tenant corrente: `config/{tenant}/ai.php`.
 *
 * Si modificano dalla SettingPage del modulo (solo super-admin). I default sono i valori che
 * prima erano scritti nelle Action: nulla cambia finche' nessuno salva. La chiave API OpenAI non
 * e' qui: resta in `.env` (`services.openai.api_key`).
 *
 * Valgono per le chiamate dirette a un'API compatibile OpenAI (MakeAIRequestAction, AIService,
 * ContextCompressorAction). Le risposte JSON con schema usano invece RequestStructuredChatAction, con
 * provider e modelli in `config/services.php` (OPENROUTER_MODEL, GROQ_MODEL).
 *
 * @see SettingPage
 * @see MakeAIRequestAction
 */
class AIConfigData extends Data
{
    use MakesFromTenantConfig;

    /** Modello chat delle chiamate dirette (nome accettato dall'endpoint di `openai_base_url`). */
    public string $chat_model = 'gpt-4o-mini';

    /** Temperatura delle chiamate dirette: bassa, servono risposte JSON stabili. */
    public float $chat_temperature = 0.3;

    /** Timeout in secondi delle richieste di MakeAIRequestAction. */
    public int $timeout = 30;

    /** Tentativi di MakeAIRequestAction prima di fallire (backoff esponenziale tra l'uno e l'altro). */
    public int $retry_attempts = 3;

    /** Base URL dell'API compatibile OpenAI usata da MakeAIRequestAction. */
    public string $openai_base_url = 'https://api.openai.com/v1';
}
