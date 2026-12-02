<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting;

use Illuminate\Validation\ValidationException;
use Spatie\QueueableAction\QueueableAction;

/**
 * Offline analysis of supplied public HTML. No HTTP requests and no LLM guesses.
 * Two kinds of signal: `observed_hint` (something stated or linked on the page) and `absent_on_page` (a technical
 * marker not found on THIS page). An absence is a question to ask, never a claim: online booking is deliberately
 * not detected by absence, it is wrong too often (Sellbird measured about half).
 */
final class ExtractProspectSignalsAction
{
    use QueueableAction;

    /**
     * @return list<array{code: string, status: string, evidence: string, source_url: string, confidence: float}>
     */
    public function execute(string $html, string $sourceUrl): array
    {
        if (strlen($html) > 524288 || trim($sourceUrl) === '') {
            throw ValidationException::withMessages(['html' => 'Pagina troppo grande o fonte mancante.']);
        }

        $plain = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
        $patterns = [
            'manual_booking_only' => '/(?:prenotazion[ei]|booking|reservations?)\s+(?:possibili?\s+)?solo\s+(?:per|al|via)\s+telefon[oa]/iu',
            'manual_order_only' => '/(?:ordinazion[ei]|ordini|orders?)\s+(?:possibili?\s+)?solo\s+(?:per|al|via)\s+telefon[oa]/iu',
        ];

        $signals = [];
        foreach ($patterns as $code => $pattern) {
            if (preg_match($pattern, $plain, $match, PREG_OFFSET_CAPTURE) !== 1) {
                continue;
            }

            $signals[] = [
                'code' => $code,
                'status' => 'observed_hint',
                'evidence' => mb_substr($match[0][0], 0, 160),
                'source_url' => $sourceUrl,
                'confidence' => 0.8,
            ];
        }

        foreach ([
            'booking_link' => '/<a\b[^>]*>\s*(?:<[^>]+>\s*)*(?:prenota|book\s+now|reserve\s+(?:a\s+)?table)/iu',
            'catalogue_link' => '/<a\b[^>]*>\s*(?:<[^>]+>\s*)*(?:men[uù]|catalogo|our\s+menu)/iu',
            'ordering_link' => '/<a\b[^>]*>\s*(?:<[^>]+>\s*)*(?:ordina|order\s+online)/iu',
        ] as $code => $pattern) {
            if (preg_match($pattern, $html) !== 1) {
                continue;
            }

            $signals[] = [
                'code' => $code,
                'status' => 'observed_hint',
                'evidence' => 'Link con etichetta pertinente osservato nella pagina; verifica manuale necessaria.',
                'source_url' => $sourceUrl,
                'confidence' => 0.65,
            ];
        }

        foreach ([
            'no_viewport' => ['/<meta[^>]+name=["\']viewport["\']/i', 'Nessun meta viewport: la pagina potrebbe non adattarsi al telefono.'],
            'no_structured_data' => ['/"@type"\s*:\s*"(?:Organization|LocalBusiness|ProfessionalService|Restaurant|Store|MedicalBusiness|Dentist|[A-Za-z]+Business)"|schema\.org\/(?:Organization|LocalBusiness)/i', 'Nessun dato strutturato Organization/LocalBusiness: Google legge meno informazioni sull\'azienda.'],
            'no_analytics_tag' => ['/gtag\(|googletagmanager\.com|google-analytics\.com|GTM-[A-Z0-9]+|fbq\(|plausible\.io|matomo/i', 'Nessun tag di misurazione comune sulla pagina.'],
        ] as $code => [$pattern, $evidence]) {
            if (preg_match($pattern, $html) === 1) {
                continue;
            }
            $signals[] = [
                'code' => $code,
                'status' => 'absent_on_page',
                'evidence' => $evidence.' Da verificare: e\' solo la pagina esaminata.',
                'source_url' => $sourceUrl,
                'confidence' => 0.6,
            ];
        }

        return $signals;
    }
}
