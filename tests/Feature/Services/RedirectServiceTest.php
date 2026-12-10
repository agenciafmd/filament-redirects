<?php

declare(strict_types=1);

namespace Agenciafmd\Redirects\Tests\Feature\Services;

use Agenciafmd\Redirects\Services\RedirectService;
use Tests\TestCase;

pest()->extend(TestCase::class);

it('removes the host from the origin', function (?string $from, string $expected): void {
    expect(RedirectService::make()->normalizeFrom($from))->toBe($expected);
})->with([
    'full url' => ['https://www.fmd.ag/antiga/pagina/?utm=1', '/antiga/pagina'],
    'url without path' => ['https://www.fmd.ag', '/'],
    'path' => ['antiga/pagina/', '/antiga/pagina'],
    'wildcard' => ['https://www.fmd.ag/antigo-blog/*', '/antigo-blog/*'],
    'empty' => [null, '/'],
]);
