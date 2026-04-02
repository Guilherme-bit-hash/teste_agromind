<template>
  <div class="page-content-wrapper p-4">
    <div class="page-header">
        <div>
            <h1 class="page-title">Obras</h1>
            <p class="page-subtitle">Cadastro de livros com responsável financeiro único</p>
        </div>
        <button class="btn btn-primary"><i class="fa-solid fa-plus"></i> Nova Obra</button>
    </div>

    <div class="card mb-2">
        <div class="card-header-custom">
            <div class="search-bar">
                <i class="fa-solid fa-search"></i>
                <input type="text" placeholder="Buscar por título ou ISBN...">
            </div>
            <div class="filter-chips">
                <span class="filter-chip active">Todas</span>
                <span class="filter-chip">Ativas</span>
                <span class="filter-chip">Inativas</span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Título</th><th>ISBN</th><th>Ano</th><th>Responsável Financeiro</th><th>Contrato</th><th>Status</th><th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div style="font-weight:500">Inteligência Artificial na Prática</div>
                            <div style="font-size:.75rem;color:var(--text-muted)">Editora SENAC</div>
                        </td>
                        <td style="font-size:.82rem;font-family:monospace">978-85-000000-0-0</td>
                        <td>2026</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:.5rem">
                                <div class="user-avatar sm">A</div>
                                <span style="font-size:.85rem">Ana Lima</span>
                            </div>
                        </td>
                        <td><span class="badge badge-success">10%</span></td>
                        <td><span class="badge badge-success">ativo</span></td>
                        <td>
                            <div style="display:flex;gap:.3rem">
                                <button class="btn btn-outline btn-sm btn-icon" title="Editar"><i class="fa-solid fa-pen"></i></button>
                                <button class="btn btn-outline btn-sm btn-icon" title="Ver Contrato"><i class="fa-solid fa-file-contract"></i></button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
  </div>
</template>

<script setup>
</script>