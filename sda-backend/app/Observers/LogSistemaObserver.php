<?php

namespace App\Observers;

use App\Models\LogSistema;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class LogSistemaObserver
{
    /**
     * Registra automaticamente em logs_sistema toda
     * criação, atualização e exclusão do modelo observado.
     */
    public function created(Model $model): void
    {
        $this->registrar($model, 'create');
    }

    public function updated(Model $model): void
    {
        $this->registrar($model, 'update');
    }

    public function deleted(Model $model): void
    {
        $this->registrar($model, 'delete');
    }

    private function registrar(Model $model, string $acao): void
    {
        try {
            // Ao excluir um usuário, o próprio registro não pode
            // apontar para o usuário que está sendo removido (FK).
            $usuarioId = auth()->id();

            if ($model instanceof User && $acao === 'delete') {
                $usuarioId = $usuarioId === $model->id
                    ? null
                    : $usuarioId;
            }

            LogSistema::create([
                'data_hora' => Carbon::now(),
                'tabela_afetada' => $model->getTable(),
                'acao' => $acao,
                'ip' => request()?->ip() ?? '0.0.0.0',
                'users_id' => $usuarioId,
            ]);

            // Qualquer alteração de dados invalida os indicadores em cache
            Cache::forget('dashboard_admin_indicadores');
        } catch (\Throwable $e) {
            // O log não deve interromper a operação principal.
            report($e);
        }
    }
}
