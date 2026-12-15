<?php

declare(strict_types=1);

namespace Agenciafmd\Redirects\Tests\Feature\Axon;

use Agenciafmd\Admix\Database\Factories\UserFactory;
use Agenciafmd\Admix\Models\User;
use Agenciafmd\Axon\Testing\AxonToolCaller;
use Agenciafmd\Redirects\Models\Redirect;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

beforeEach(function (): void {
    if (! class_exists(AxonToolCaller::class)) {
        $this->markTestSkipped('agenciafmd/filament-axon não está instalado no projeto.');
    }

    Storage::fake('local');
    Storage::fake('public');

    $user = UserFactory::new()->create()->fresh();
    assert($user instanceof User);
    $this->user = $user;
});

it('saves the origin as a path and redirects permanently by default', function (): void {
    $result = AxonToolCaller::call('redirects_create', ['from' => 'https://site.test/pagina-antiga/', 'to' => 'https://site.test/nova'], $this->user);

    $redirect = Redirect::query()->sole();
    expect($result->isError())->toBeFalse()
        ->and($redirect->from)->toBe('/pagina-antiga')
        ->and((string) $redirect->type)->toBe('301');
});
