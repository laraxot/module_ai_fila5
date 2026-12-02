<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting\Network;

use Modules\AI\Contracts\HostResolverContract;

final class DnsHostResolver implements HostResolverContract
{
    /**
     * @return list<string>
     */
    public function resolve(string $host): array
    {
        set_error_handler(static fn (): bool => true);
        try {
            $records = dns_get_record($host, DNS_A | DNS_AAAA);
        } finally {
            restore_error_handler();
        }

        if (! is_array($records)) {
            return [];
        }

        $ips = [];
        foreach ($records as $record) {
            $ip = $record['ip'] ?? $record['ipv6'] ?? null;
            if (is_string($ip) && filter_var($ip, FILTER_VALIDATE_IP) !== false) {
                $ips[$ip] = $ip;
            }
        }

        return array_values($ips);
    }
}
