<?php

namespace App\Console\Commands;

use App\Services\RetencaoRoyaltyService;
use Illuminate\Console\Command;

class LiberarRoyaltiesRetidos extends Command
{
    protected $signature = 'royalties:liberar-retidos';

    protected $description = 'Libera royalties retidos conforme data de liberação obrigatória (31 de janeiro)';

    public function handle(RetencaoRoyaltyService $retencaoService): int
    {
        $this->info('Processando liberação obrigatória de royalties retidos...');

        try {
            $retencaoService->liberarSaldoRetidoObrigatorio();
            $this->info('✓ Royalties retidos foram liberados com sucesso.');
            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Erro ao liberar royalties: ' . $e->getMessage());
            return self::FAILURE;
        }
    }
}