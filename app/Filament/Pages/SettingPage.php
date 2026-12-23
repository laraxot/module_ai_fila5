<?php

declare(strict_types=1);

namespace Modules\AI\Filament\Pages;

<<<<<<< .merge_file_zZ1clT
use Filament\Forms\Components\Field;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\TagsInput;
=======
>>>>>>> .merge_file_wsOare
use Filament\Forms\Components\TextInput;
use Modules\AI\Datas\AIConfigData;
use Modules\Xot\Filament\Pages\BaseSettingPage;

/**
 * Impostazioni di AI per le chiamate dirette a un'API compatibile OpenAI: modello, temperatura, endpoint.
 * I provider delle risposte JSON con schema (OpenRouter, Groq) si configurano nel `.env`.
 *
 * La chiave API OpenAI resta in `.env` (services.openai.api_key): non è un'impostazione
 * del form, è un segreto di infrastruttura.
 *
 * @see AIConfigData
 */
class SettingPage extends BaseSettingPage
{
    /**
<<<<<<< .merge_file_zZ1clT
     * @return array<string, Field>
=======
     * @return array<string, TextInput>
>>>>>>> .merge_file_wsOare
     */
    protected function getFormSchema(): array
    {
        return [
            // nome libero: dipende dall'endpoint configurato in openai_base_url (OpenAI, OpenRouter, Groq...)
            'chat_model' => TextInput::make('chat_model')
                ->required()
                ->maxLength(120),

            'chat_temperature' => TextInput::make('chat_temperature')
                ->numeric()
                ->minValue(0.0)
                ->maxValue(2.0)
                ->step(0.1)
                ->required(),

            'timeout' => TextInput::make('timeout')
                ->numeric()
                ->integer()
                ->minValue(5)
                ->maxValue(300)
                ->required(),

            'retry_attempts' => TextInput::make('retry_attempts')
                ->numeric()
                ->integer()
                ->minValue(1)
                ->maxValue(10)
                ->required(),

            'openai_base_url' => TextInput::make('openai_base_url')
                ->url()
                ->required(),
        ];
    }
}
