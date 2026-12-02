<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting;

use Spatie\QueueableAction\QueueableAction;

/**
 * One-page brief before a call (Closer researcher): only what the public source and the examined page show, each
 * signal with its source, and questions to ask instead of claims. Markdown, safe to paste in notes.
 */
final class BuildProspectBriefAction
{
    use QueueableAction;

    private const array QUESTIONS = [
        'manual_booking_only' => 'Come gestite oggi le prenotazioni fuori orario?',
        'manual_order_only' => 'Quanti ordini arrivano per telefono nei momenti di punta?',
        'no_viewport' => 'Quanta parte dei vostri visitatori arriva dal telefono?',
        'no_structured_data' => 'Come vi trovano oggi i nuovi clienti su Google?',
        'no_analytics_tag' => 'Misurate da dove arrivano le richieste dal sito?',
    ];

    public function __construct(private readonly FindActiveProspectAction $find) {}

    public function execute(string $workspace, int $id): string
    {
        $prospect = $this->find->execute($workspace, $id);

        $lines = [
            '# Scheda azienda — '.$this->plain($prospect->name),
            '',
            '- Settore: '.$this->plain($prospect->category ?? 'non noto'),
            '- Località: '.$this->plain($prospect->city ?? 'non nota'),
            '- Sito: '.$this->plain($prospect->website ?? 'non disponibile'),
            '- Fonte originale: '.$this->plain($prospect->source_url),
            '- Punteggio indicativo: '.$prospect->score.'/100 (non è una probabilità di acquisto)',
            '- Fase: '.$prospect->stage->getLabel(),
            '',
            '## Cosa abbiamo visto (indizi, da verificare)',
        ];

        $questions = [];
        $signals = $prospect->signals ?? [];
        if ($signals === []) {
            $lines[] = '- Nessun segnale registrato: non dedurre che manchi qualcosa.';
        }
        foreach ($signals as $signal) {
            $code = is_string($signal['code'] ?? null) ? $signal['code'] : 'sconosciuto';
            $evidence = is_string($signal['evidence'] ?? null) ? $signal['evidence'] : '';
            $url = is_string($signal['source_url'] ?? null) ? $signal['source_url'] : $prospect->source_url;
            $lines[] = '- **'.$this->plain($code).'**: '.$this->plain($evidence).' — fonte: '.$this->plain($url);
            if (isset(self::QUESTIONS[$code])) {
                $questions[] = self::QUESTIONS[$code];
            }
        }

        $lines[] = '';
        $lines[] = '## Domande per il colloquio';
        foreach ([...array_unique($questions), 'Qual è oggi il principale collo di bottiglia?', 'Quali strumenti usate già e cosa vorreste che facessero meglio?'] as $question) {
            $lines[] = '- '.$question;
        }
        $lines[] = '';
        $lines[] = '> Fonte pubblica: non prova un bisogno né dà consenso a messaggi promozionali. Verifica a mano prima di usarla.';

        return implode("\n", $lines)."\n";
    }

    private function plain(string $value): string
    {
        return trim(str_replace(["\r", "\n", '|', '<', '>', '*', '`', '[', ']'], ' ', mb_substr($value, 0, 500)));
    }
}
