<?php

declare(strict_types=1);

namespace Modules\AI\Exceptions;

use RuntimeException;

/**
 * La richiesta al modello non ha prodotto una risposta utilizzabile: chiave mancante, errore HTTP,
 * risposta vuota, JSON non valido o chiavi obbligatorie assenti. Il messaggio non contiene mai la chiave.
 */
final class AiRequestException extends RuntimeException {}
