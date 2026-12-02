<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting;

use Illuminate\Validation\ValidationException;
use Modules\AI\Enums\ProspectChannelEnum;
use Spatie\QueueableAction\QueueableAction;

/**
 * First-message draft for a person to review (Closer prospector), under 90 words, built on the strongest observed
 * signal and phrased as a question, never as a verdict on their business. The footer carries the sender's identity
 * and a plain opt-out. `send_permitted` comes from the legal gate: a draft is not permission to send.
 */
final class DraftProspectOutreachAction
{
    use QueueableAction;

    private const array OPENERS = [
        'manual_booking_only' => 'sulla vostra pagina si legge che le prenotazioni si fanno solo per telefono. Fuori orario, chi vuole prenotare come fa?',
        'manual_order_only' => 'sulla vostra pagina gli ordini passano solo dal telefono. Nei momenti di punta riuscite a rispondere a tutti?',
        'no_viewport' => 'la pagina che abbiamo visto sembra non adattarsi bene al telefono, da cui oggi arriva gran parte delle visite.',
        'no_structured_data' => 'la pagina che abbiamo visto non dà a Google i dati dell\'azienda in forma strutturata: indirizzo, orari, servizi.',
    ];

    public function __construct(
        private readonly FindActiveProspectAction $find,
        private readonly CheckProspectOutreachPermissionAction $permission,
    ) {}

    /**
     * @param  array{company?: string, name?: string, address?: string}  $sender  overrides `ai.prospecting.sender`
     * @return array{subject: string, body: string, signal: string, requires_approval: true, send_permitted: bool, permission_reason: string, missing: list<string>}
     */
    public function execute(string $workspace, int $id, string $offer, array $sender = []): array
    {
        $prospect = $this->find->execute($workspace, $id);
        $offer = trim($offer);
        if ($offer === '' || mb_strlen($offer) > 200) {
            throw ValidationException::withMessages(['offer' => 'Descrivi l\'offerta in modo breve e veritiero.']);
        }

        $company = $this->sender($sender, 'company');
        $name = $this->sender($sender, 'name');
        $address = $this->sender($sender, 'address');
        $signal = $this->strongestSignal($prospect->signals ?? []);
        $hook = self::OPENERS[$signal] ?? 'abbiamo visto il vostro sito e vorremmo capire come lavorate oggi.';

        $body = "Buongiorno,\n\n"
            .'sono '.$name.' di '.$company.': '.$hook."\n\n"
            .'Ci occupiamo di '.$offer.'. Le andrebbe una telefonata di 15 minuti per capire se può esservi utile?'
            ."\n\nCordiali saluti,\n".$name
            ."\n\n--\n".$company."\n".$address."\n"
            .'Se preferisce non ricevere altri messaggi, risponda «no grazie» e non le scriveremo più.';

        preg_match_all('/\[da completare: ([^\]]+)\]/u', $body, $matches);
        $gate = $this->permission->execute($prospect, ProspectChannelEnum::EMAIL);

        return [
            'subject' => 'Una domanda per '.mb_substr($prospect->name, 0, 80),
            'body' => $body,
            'signal' => $signal,
            'requires_approval' => true,
            'send_permitted' => $gate->permitted,
            'permission_reason' => $gate->reason,
            'missing' => array_values(array_unique($matches[1])),
        ];
    }

    /** @param  array{company?: string, name?: string, address?: string}  $sender */
    private function sender(array $sender, string $key): string
    {
        $value = $sender[$key] ?? config('ai.prospecting.sender.'.$key);

        return is_string($value) && trim($value) !== '' ? trim($value) : '[da completare: '.$key.']';
    }

    /** @param  list<array<string, mixed>>  $signals */
    private function strongestSignal(array $signals): string
    {
        $weights = config('ai.prospecting.signal_weights', []);
        $best = 'generic';
        $bestWeight = 0;
        foreach ($signals as $signal) {
            $code = $signal['code'] ?? null;
            $weight = is_string($code) && is_array($weights) && is_int($weights[$code] ?? null) ? $weights[$code] : 0;
            if (is_string($code) && isset(self::OPENERS[$code]) && $weight > $bestWeight) {
                $best = $code;
                $bestWeight = $weight;
            }
        }

        return $best;
    }
}
