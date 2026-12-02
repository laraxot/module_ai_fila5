<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting\Network;

use CurlHandle;
use Modules\AI\Contracts\HttpTransportContract;
use RuntimeException;

/**
 * One GET, connection pinned with CURLOPT_RESOLVE to the IP validated by the caller,
 * no proxy (a proxy would re-resolve the host and defeat the pinning), no redirects, no cookies.
 */
final class CurlHttpTransport implements HttpTransportContract
{
    private const int CONNECT_TIMEOUT = 5;

    /**
     * @return array{status: int, headers: array<string, string>, body: string, seconds: float}
     */
    public function get(string $url, string $host, int $port, string $ip, int $maxBytes, int $timeout, string $userAgent): array
    {
        if (! function_exists('curl_init')) {
            throw new RuntimeException('Recupero pagina non disponibile: estensione curl mancante.');
        }

        $handle = curl_init();
        if ($handle === false) {
            throw new RuntimeException('Recupero pagina non riuscito: impossibile inizializzare curl.');
        }

        $pinnedIp = str_contains($ip, ':') ? '['.$ip.']' : $ip;
        /** @var array<string, string> $headers */
        $headers = [];
        $body = '';
        $tooLarge = false;

        curl_setopt_array($handle, [
            CURLOPT_URL => $url,
            CURLOPT_RESOLVE => [$host.':'.$port.':'.$pinnedIp],
            CURLOPT_PROXY => '',
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_HTTPGET => true,
            CURLOPT_CONNECTTIMEOUT => min(self::CONNECT_TIMEOUT, $timeout),
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_ENCODING => '',
            CURLOPT_USERAGENT => $userAgent,
            CURLOPT_HTTPHEADER => ['Accept: text/html, application/xhtml+xml;q=0.9'],
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_HEADERFUNCTION => static function (CurlHandle $ch, string $line) use (&$headers, &$tooLarge, $maxBytes): int {
                if (str_starts_with($line, 'HTTP/')) {
                    $headers = [];

                    return strlen($line);
                }
                $separator = strpos($line, ':');
                if ($separator !== false) {
                    $name = strtolower(trim(substr($line, 0, $separator)));
                    $value = trim(substr($line, $separator + 1));
                    $headers[$name] = $value;
                    if ($name === 'content-length' && ctype_digit($value) && (int) $value > $maxBytes) {
                        $tooLarge = true;

                        return 0;
                    }
                }

                return strlen($line);
            },
            CURLOPT_WRITEFUNCTION => static function (CurlHandle $ch, string $chunk) use (&$body, &$tooLarge, $maxBytes): int {
                if (strlen($body) + strlen($chunk) > $maxBytes) {
                    $tooLarge = true;

                    return 0;
                }
                $body .= $chunk;

                return strlen($chunk);
            },
        ]);

        $ok = curl_exec($handle);
        if ($tooLarge) {
            throw new RuntimeException('Pagina troppo grande: superato il limite di byte consentito.');
        }
        if ($ok === false) {
            throw new RuntimeException('Recupero pagina non riuscito (errore di rete curl '.curl_errno($handle).').');
        }

        $status = curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
        $seconds = curl_getinfo($handle, CURLINFO_TOTAL_TIME);

        return [
            'status' => is_int($status) ? $status : 0,
            'headers' => $headers,
            'body' => $body,
            'seconds' => is_float($seconds) ? $seconds : 0.0,
        ];
    }
}
