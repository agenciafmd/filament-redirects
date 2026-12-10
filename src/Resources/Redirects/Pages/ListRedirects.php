<?php

declare(strict_types=1);

namespace Agenciafmd\Redirects\Resources\Redirects\Pages;

use Agenciafmd\Admix\Resources\Actions\SpreadsheetImportAction;
use Agenciafmd\Redirects\Imports\RedirectImporter;
use Agenciafmd\Redirects\Resources\Redirects\RedirectResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Override;

final class ListRedirects extends ListRecords
{
    #[Override]
    protected static string $resource = RedirectResource::class;

    #[Override]
    protected function getHeaderActions(): array
    {
        return [
            SpreadsheetImportAction::make()
                ->importer(RedirectImporter::class)
                ->authorize('import'),
            CreateAction::make(),
        ];
    }
}
