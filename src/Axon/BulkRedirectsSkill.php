<?php

declare(strict_types=1);

namespace Agenciafmd\Redirects\Axon;

use Agenciafmd\Axon\Skills\AxonSkill;

/**
 * A criação de redirecionamentos em lote, sem duplicados, ciclos nem cadeias.
 */
final class BulkRedirectsSkill extends AxonSkill
{
    public function name(): string
    {
        return 'redirecionamentos';
    }

    public function title(): string
    {
        return 'Redirecionamentos em lote';
    }

    public function whenToUse(): string
    {
        return 'Quando o usuário enviar uma lista de URLs antigas e novas, estiver migrando um site ou quiser criar vários redirecionamentos de uma vez.';
    }

    public function tools(): array
    {
        return ['redirects_list', 'redirects_create'];
    }

    public function instructions(): string
    {
        return <<<'TXT'
            Objetivo: criar os redirecionamentos sem duplicados, ciclos nem cadeias.

            1. Monte os pares de origem e destino. Se algum par estiver incompleto ou ambíguo, pergunte antes de seguir.
            2. Padronize: from é só o caminho, começando com / e sem domínio nem barra no final. to é a URL completa, com https://. Se o destino vier só com o caminho, pergunte o domínio.
            3. Procure cada origem e o caminho de cada destino com redirects_list. A busca é por trecho: compare o valor inteiro antes de concluir que já existe.
            4. Separe os problemas:
               - duplicado: a origem já existe ou se repete na lista;
               - ciclo: A vai para B, e B volta para A, ou a origem é igual ao destino;
               - cadeia: o destino também é origem de outro. Sugira apontar direto para o destino final.
            5. Mostre uma table com origem, destino e situação, e pergunte o que fazer com os problemas.
            6. Crie os aprovados com redirects_create, um por par, na mesma resposta, para o usuário confirmar todos de uma vez.

            Regras:
            - Use 301. Use 302 só se o usuário disser que é temporário.
            - Não crie um redirecionamento a partir de "/" sem o usuário confirmar que é isso mesmo.
            - Não adivinhe destinos. Página antiga sem equivalente volta como pendência para o usuário decidir.
            TXT;
    }
}
