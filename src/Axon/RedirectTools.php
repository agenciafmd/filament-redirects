<?php

declare(strict_types=1);

namespace Agenciafmd\Redirects\Axon;

use Agenciafmd\Axon\Tools\ResourceTools;
use Agenciafmd\Redirects\Resources\Redirects\RedirectResource;
use Agenciafmd\Redirects\Services\RedirectService;
use Illuminate\Database\Eloquent\Model;
use Override;

/**
 * O CRUD de redirecionamentos no agente (filament-axon). A origem é gravada como caminho (`/pagina-antiga`), como no
 * formulário do painel.
 */
final class RedirectTools extends ResourceTools
{
    public function resource(): string
    {
        return RedirectResource::class;
    }

    public function columns(): array
    {
        return ['id', 'is_active', 'type', 'from', 'to'];
    }

    public function writable(): array
    {
        return [
            'from' => ['type' => 'string', 'title' => __('From'), 'description' => 'Caminho deste site que redireciona (ex.: /pagina-antiga).'],
            'to' => ['type' => 'string', 'title' => __('To'), 'format' => 'uri', 'description' => 'URL completa do destino.'],
            'type' => ['type' => 'string', 'title' => __('Type'), 'enum' => ['301', '302'], 'description' => '301 permanente (padrão), 302 temporário.'],
            'is_active' => ['type' => 'boolean', 'title' => __('Is active')],
        ];
    }

    public function required(): array
    {
        return ['from', 'to'];
    }

    public function lookup(): array
    {
        return ['from', 'to'];
    }

    public function filters(): array
    {
        return ['is_active', 'type'];
    }

    public function files(): array
    {
        return [];
    }

    #[Override]
    protected function filling(Model $record, array $values): void
    {
        if (array_key_exists('from', $values)) {
            $from = $values['from'];
            $record->setAttribute('from', RedirectService::make()->normalizeFrom(is_string($from) ? $from : null));
        }

        if (! $record->exists && blank($record->getAttribute('type'))) {
            $record->setAttribute('type', '301');
        }
    }
}
