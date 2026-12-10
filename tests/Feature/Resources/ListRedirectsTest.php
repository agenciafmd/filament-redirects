<?php

declare(strict_types=1);

namespace Agenciafmd\Redirects\Tests\Feature\Resources;

use Agenciafmd\Admix\Database\Factories\RoleFactory;
use Agenciafmd\Admix\Database\Factories\UserFactory;
use Agenciafmd\Admix\Permissions\PermissionRegistry;
use Agenciafmd\Redirects\Imports\RedirectImporter;
use Agenciafmd\Redirects\Resources\Redirects\Pages\ListRedirects;
use Agenciafmd\Redirects\Resources\Redirects\RedirectResource;
use Filament\Actions\ImportAction;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;
use Tests\TestCase;

use function Pest\Laravel\actingAs;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('requests a redirects import guessing the spreadsheet columns', function (): void {
    actingAs(UserFactory::new()->create()->fresh(), 'admix-web');
    $imports = ImportAction::fake();

    Livewire::test(ListRedirects::class)
        ->mountAction('import')
        ->fillForm([
            'file' => UploadedFile::fake()->createWithContent('redirects.csv', "De,Para,Tipo\nhttps://www.fmd.ag/antiga,https://fmd.ag/nova,302\n"),
        ])
        ->callMountedAction()
        ->assertHasNoFormErrors();

    $imports->assertDispatched(RedirectImporter::class, static fn (Import $import, array $columnMap): bool => $columnMap === [
        'from' => 'De',
        'to' => 'Para',
        'type' => 'Tipo',
    ]);
});

it('requests a redirects import from a xlsx spreadsheet', function (): void {
    actingAs(UserFactory::new()->create()->fresh(), 'admix-web');
    $imports = ImportAction::fake();

    $spreadsheetPath = tempnam(sys_get_temp_dir(), 'redirects') . '.xlsx';
    $writer = new Writer();
    $writer->openToFile($spreadsheetPath);
    $writer->addRows([
        Row::fromValues(['De', 'Para', 'Tipo']),
        Row::fromValues(['https://www.fmd.ag/antiga', 'https://fmd.ag/nova', 302]),
        Row::fromValues(['/outra', 'https://fmd.ag/outra-nova', 301]),
    ]);
    $writer->close();

    Livewire::test(ListRedirects::class)
        ->mountAction('import')
        ->fillForm([
            'file' => UploadedFile::fake()->createWithContent('redirects.xlsx', (string) file_get_contents($spreadsheetPath)),
        ])
        ->callMountedAction()
        ->assertHasNoFormErrors();

    $imports->assertDispatched(RedirectImporter::class, static fn (Import $import, array $columnMap): bool => $import->total_rows === 2
        && $columnMap === ['from' => 'De', 'to' => 'Para', 'type' => 'Tipo']);
});

it('hides the import from users without the import permission', function (): void {
    $user = UserFactory::new()
        ->create([
            'role_id' => RoleFactory::new()->withPermissions([
                PermissionRegistry::permissionKey(RedirectResource::class, 'view'),
                PermissionRegistry::permissionKey(RedirectResource::class, 'create'),
            ]),
        ])
        ->fresh();

    actingAs($user, 'admix-web');

    Livewire::test(ListRedirects::class)
        ->assertActionHidden('import');
});
