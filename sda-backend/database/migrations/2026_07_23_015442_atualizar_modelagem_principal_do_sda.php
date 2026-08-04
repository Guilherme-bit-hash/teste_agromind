<?php

use Illuminate\Database\Migrations\Migration;

/**
 * Esta migration foi dividida em 7 arquivos menores, um por seção,
 * para facilitar leitura e manutenção:
 *
 *   2026_07_23_015442_1_apuracoes_periodo.php
 *   2026_07_23_015442_2_royalties_apuracao.php
 *   2026_07_23_015442_3_apuracoes_vendas.php
 *   2026_07_23_015442_4_obras_ano_status.php
 *   2026_07_23_015442_5_obras_autores.php
 *   2026_07_23_015442_6_canal_venda.php
 *   2026_07_23_015442_7_contratos.php
 *
 * Este arquivo (a migration original) é mantido apenas como um
 * "shim" vazio, para preservar seu registro na tabela `migrations`
 * em bancos onde ela já rodou. NÃO adicione lógica aqui — qualquer
 * alteração de schema relacionada a esta seção deve ir em um dos
 * 7 arquivos acima, ou em uma nova migration.
 *
 * Em bancos novos (instalação do zero), este arquivo não faz nada;
 * quem cria as tabelas/colunas são os 7 arquivos divididos, que
 * têm timestamps logo em seguida a este e rodam na sequência certa.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Intencionalmente vazio — ver os 7 arquivos divididos acima.
    }

    public function down(): void
    {
        // Intencionalmente vazio — ver os 7 arquivos divididos acima.
    }
};
