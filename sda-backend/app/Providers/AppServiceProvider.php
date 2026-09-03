<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Registra automaticamente em logs_sistema todas as
        // criações, atualizações e exclusões das entidades do sistema.
        $modelosObservados = [
            \App\Models\Autor::class,
            \App\Models\Obra::class,
            \App\Models\Importacao::class,
            \App\Models\Venda::class,
            \App\Models\Apuracao::class,
            \App\Models\Royalty::class,
            \App\Models\Pagamento::class,
            \App\Models\SaldoRetido::class,
            \App\Models\Documento::class,
            \App\Models\Contrato::class,
            \App\Models\User::class,
        ];

        foreach ($modelosObservados as $modelo) {
            $modelo::observe(\App\Observers\LogSistemaObserver::class);
        }
    }
}
