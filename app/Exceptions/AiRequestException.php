<?php

declare(strict_types=1);

namespace Modules\AI\Exceptions;

use RuntimeException;

/**
<<<<<<< .merge_file_ue7Kyz
 * Richiesta al fornitore AI fallita (rete, HTTP, risposta vuota o non conforme allo schema).
 * Il codice e' lo stato HTTP quando c'e' (429 = troppe richieste: riprovare piu' tardi), altrimenti 0.
 */
final class AiRequestException extends RuntimeException
{
    public function isRateLimited(): bool
    {
        return $this->getCode() === 429;
    }
}
=======
 * La richiesta al modello non ha prodotto una risposta utilizzabile: chiave mancante, errore HTTP,
 * risposta vuota, JSON non valido o chiavi obbligatorie assenti. Il messaggio non contiene mai la chiave.
 */
final class AiRequestException extends RuntimeException {}
>>>>>>> .merge_file_Ro1mJz
