<template>
  <div class="page-content-wrapper p-4">
    <div class="page-header">
        <div>
            <h1 class="page-title">Autores</h1>
            <p class="page-subtitle">Cadastro e gestão de autores e dados bancários</p>
        </div>
        <button class="btn btn-primary"><i class="fa-solid fa-plus"></i> Novo Autor</button>
    </div>

    <div class="card mb-2">
        <div class="card-header-custom">
            <div class="search-bar">
                <i class="fa-solid fa-search"></i>
                <input type="text" placeholder="Buscar por nome ou CPF...">
            </div>
            <div class="filter-chips">
                <span class="filter-chip active">Todos</span>
                <span class="filter-chip">Ativos</span>
                <span class="filter-chip">Inativos</span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Nome</th><th>CPF/CNPJ</th><th>Banco</th><th>Agência/Conta</th>
                        <th>Obras</th><th>Saldo Retido</th><th>Consentimento</th><th>Status</th><th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:.65rem">
                                <div class="user-avatar sm">A</div>
                                <div>
                                    <div style="font-weight:500">Ana Lima</div>
                                    <div style="font-size:.75rem;color:var(--text-muted)">ana.lima@exemplo.com</div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:.83rem">123.456.789-00</td>
                        <td style="font-size:.83rem">Banco do Brasil</td>
                        <td style="font-size:.83rem">1234 / 56789-0</td>
                        <td><span class="badge badge-primary">3</span></td>
                        <td class="text-money">R$ 150,00</td>
                        <td><span class="badge badge-success">Dado</span></td>
                        <td><span class="badge badge-success">ativo</span></td>
                        <td>
                            <div style="display:flex;gap:.3rem">
                                <button class="btn btn-outline btn-sm btn-icon" title="Editar"><i class="fa-solid fa-pen"></i></button>
                                <button class="btn btn-outline btn-sm btn-icon" title="Ver obras"><i class="fa-solid fa-book"></i></button>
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