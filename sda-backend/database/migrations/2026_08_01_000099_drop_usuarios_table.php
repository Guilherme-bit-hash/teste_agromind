<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Remove a tabela `usuarios`, que foi substituída por `users`.
     *
     * IMPORTANTE: só rode esta migration depois de confirmar que:
     *   - `apuracoes` já referencia `users.id` (não mais `usuarios_id_usuarios`)
     *   - `documentos`, `notificacoes`, `logs_sistema` e `importacoes`
     *     já referenciam `users.id` via coluna `user_id` / `users_id`
     *   - o model `App\Models\Usuario` e o `UsuarioController` foram
     *     removidos ou não são mais usados em nenhuma rota
     *
     * Se qualquer uma dessas referências ainda existir, este `dropIfExists`
     * vai falhar (ou pior, quebrar silenciosamente uma foreign key).
     */
    public function up(): void
    {
        Schema::dropIfExists('usuarios');
    }

    public function down(): void
    {
        // Não recriamos automaticamente para evitar perda de dados.
        // Se precisar reverter, rode a migration
        // 2026_06_03_201329_create_usuarios_table novamente.
    }
};
