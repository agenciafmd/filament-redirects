<?php

declare(strict_types=1);

namespace Agenciafmd\Redirects\Services;

final class RedirectService
{
    public static function make(): static
    {
        return resolve(self::class);
    }

    /**
     * Remove o host (e a query string) e deixa o caminho com uma barra no início e nenhuma no fim.
     */
    public function normalizeFrom(?string $from): string
    {
        $from = mb_trim($from ?? '');
        if (parse_url($from, PHP_URL_HOST) !== null) {
            $from = (string) parse_url($from, PHP_URL_PATH);
        }

        return '/' . mb_trim($from, '/');
    }
}
