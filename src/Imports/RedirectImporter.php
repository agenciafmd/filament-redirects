<?php

declare(strict_types=1);

namespace Agenciafmd\Redirects\Imports;

use Agenciafmd\Redirects\Models\Redirect;
use Agenciafmd\Redirects\Services\RedirectService;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;
use Override;

final class RedirectImporter extends Importer
{
    #[Override]
    protected static ?string $model = Redirect::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('from')
                ->label(__('From'))
                ->guesses(['de', 'origem'])
                ->example('https://fmd.ag/pagina-antiga')
                ->requiredMapping()
                ->castStateUsing(static fn (?string $state): ?string => blank($state) ? null : RedirectService::make()->normalizeFrom($state))
                ->rules(['required', 'max:255']),
            ImportColumn::make('to')
                ->label(__('To'))
                ->guesses(['para', 'destino'])
                ->example('https://fmd.ag/pagina-nova')
                ->requiredMapping()
                ->rules(['required', 'url']),
            ImportColumn::make('type')
                ->label(__('Type'))
                ->guesses(['tipo'])
                ->example('301')
                ->castStateUsing(static fn (?string $state): string => str($state ?? '')->ascii()->lower()->contains(['302', 'tempor']) ? '302' : '301')
                ->rules(['in:301,302']),
        ];
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = __('The redirects import has completed and :count rows were imported.', [
            'count' => Number::format($import->successful_rows),
        ]);

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . __(':count rows failed to import.', [
                'count' => Number::format($failedRowsCount),
            ]);
        }

        return $body;
    }

    /**
     * Busca a origem já cadastrada (inclusive na lixeira) e a deixa ativa e fora da lixeira ao salvar.
     */
    #[Override]
    public function resolveRecord(): Redirect
    {
        /** @var Redirect $redirect */
        $redirect = Redirect::query()
            ->withTrashed()
            ->firstOrNew([
                'from' => $this->data['from'],
            ]);

        return $redirect->forceFill([
            'is_active' => true,
            'deleted_at' => null,
        ]);
    }
}
