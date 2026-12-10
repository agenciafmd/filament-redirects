<?php

declare(strict_types=1);

namespace Agenciafmd\Redirects\Tests\Feature\Imports;

use Agenciafmd\Redirects\Imports\RedirectImporter;
use Agenciafmd\Redirects\Models\Redirect;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('imports a redirect removing the host from the origin', function (string $type, string $expectedType): void {
    RedirectImporter::test()
        ->import(['from' => 'https://www.fmd.ag/antiga/?utm=1', 'to' => 'https://fmd.ag/nova', 'type' => $type])
        ->assertImported();

    expect(Redirect::query()->sole())
        ->from->toBe('/antiga')
        ->to->toBe('https://fmd.ag/nova')
        ->type->toBe($expectedType)
        ->is_active->toBeTrue();
})->with([
    'permanent' => ['301', '301'],
    'temporary' => ['302', '302'],
    'temporary by name' => ['Temporário', '302'],
    'empty' => ['', '301'],
]);

it('updates the redirect of an origin already registered', function (): void {
    $redirect = Redirect::factory()->create(['from' => '/antiga', 'to' => 'https://fmd.ag/velha', 'type' => '302', 'is_active' => false]);
    $redirect->delete();

    RedirectImporter::test()
        ->import(['from' => 'https://www.fmd.ag/antiga', 'to' => 'https://fmd.ag/nova', 'type' => '301'])
        ->assertImported();

    expect(Redirect::query()->withTrashed()->sole())
        ->getKey()->toBe($redirect->getKey())
        ->to->toBe('https://fmd.ag/nova')
        ->type->toBe('301')
        ->is_active->toBeTrue()
        ->trashed()->toBeFalse();
});

it('rejects rows without an origin or a valid destination', function (array $row, string $field): void {
    RedirectImporter::test()
        ->import($row)
        ->assertHasErrors([$field]);

    expect(Redirect::query()->count())->toBe(0);
})->with([
    'missing origin' => [['from' => '', 'to' => 'https://fmd.ag/nova', 'type' => '301'], 'from'],
    'invalid destination' => [['from' => '/antiga', 'to' => 'nao-e-url', 'type' => '301'], 'to'],
]);
