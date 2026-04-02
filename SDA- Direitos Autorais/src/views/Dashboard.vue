<template>
  <div class="page-content-wrapper p-4">
    <div class="page-header">
        <div>
            <h1 class="page-title">Bem-vindo ao SDA</h1>
            <p class="page-subtitle">Sistema de Direitos Autorais – Editora SENAC</p>
        </div>
        <div class="page-header-actions">
            <button class="btn btn-outline"><i class="fa-solid fa-clock-rotate-left"></i> Ver Histórico</button>
            <button class="btn btn-primary"><i class="fa-solid fa-calculator"></i> Iniciar Apuração</button>
        </div>
    </div>

    <div class="alert alert-info mb-3">
        <i class="fa-solid fa-calendar-days"></i>
        <div>
            <strong>Ciclo Atual: 1º Trimestre 2026</strong> &nbsp;|&nbsp;
            Período: Jan - Mar &nbsp;|&nbsp;
            Status: <span class="badge badge-warning">ABERTO</span>
        </div>
    </div>

    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-icon blue"><i class="fa-solid fa-users"></i></div>
            <div class="kpi-info">
                <div class="kpi-value">142</div>
                <div class="kpi-label">Autores Ativos</div>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon green"><i class="fa-solid fa-book"></i></div>
            <div class="kpi-info">
                <div class="kpi-value">87</div>
                <div class="kpi-label">Obras Cadastradas</div>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon yellow"><i class="fa-solid fa-piggy-bank"></i></div>
            <div class="kpi-info">
                <div class="kpi-value">R$ 15.430,00</div>
                <div class="kpi-label">Saldos Retidos</div>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon green"><i class="fa-solid fa-circle-check"></i></div>
            <div class="kpi-info">
                <div class="kpi-value">R$ 18.420,00</div>
                <div class="kpi-label">Pago no Último Ciclo</div>
                <div class="kpi-delta">4º Trimestre 2025</div>
            </div>
        </div>
    </div>

    <div class="grid-2 mb-3">
        <div class="card">
            <div class="card-header-custom">
                <h3><i class="fa-solid fa-bolt" style="color:var(--accent)"></i> Ações Rápidas</h3>
            </div>
            <div class="card-body">
                <div class="quick-actions">
                    <div class="quick-action-card">
                        <div class="qa-icon kpi-icon blue"><i class="fa-solid fa-file-arrow-up"></i></div>
                        <span>Importar Vendas</span>
                    </div>
                    <div class="quick-action-card">
                        <div class="qa-icon kpi-icon green"><i class="fa-solid fa-calculator"></i></div>
                        <span>Calcular Royalties</span>
                    </div>
                    <div class="quick-action-card">
                        <div class="qa-icon kpi-icon orange"><i class="fa-solid fa-file-pdf"></i></div>
                        <span>Ver Documentos</span>
                    </div>
                    <div class="quick-action-card">
                        <div class="qa-icon kpi-icon red"><i class="fa-solid fa-user-plus"></i></div>
                        <span>Novo Autor</span>
                    </div>
                    <div class="quick-action-card">
                        <div class="qa-icon kpi-icon blue"><i class="fa-solid fa-book-medical"></i></div>
                        <span>Nova Obra</span>
                    </div>
                    <div class="quick-action-card">
                        <div class="qa-icon kpi-icon yellow"><i class="fa-solid fa-piggy-bank"></i></div>
                        <span>Saldo Retido</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header-custom">
                <h3><i class="fa-solid fa-clock-rotate-left" style="color:var(--primary)"></i> Últimas Atividades</h3>
                <button class="btn btn-ghost btn-sm">Ver tudo</button>
            </div>
            <div class="card-body" style="padding:0">
                <table>
                    <tbody>
                        <tr>
                            <td style="width:36px;padding:.6rem 0 .6rem 1rem">
                                <div class="kpi-icon blue" style="width:28px;height:28px;font-size:.75rem">
                                    <i class="fa-solid fa-upload"></i>
                                </div>
                            </td>
                            <td>
                                <div style="font-size:.83rem;font-weight:500">Importação de vendas MXM</div>
                                <div style="font-size:.75rem;color:var(--text-muted)">Ana Lima · 02/04/2026</div>
                            </td>
                        </tr>
                        <tr>
                            <td style="width:36px;padding:.6rem 0 .6rem 1rem">
                                <div class="kpi-icon green" style="width:28px;height:28px;font-size:.75rem">
                                    <i class="fa-solid fa-calculator"></i>
                                </div>
                            </td>
                            <td>
                                <div style="font-size:.83rem;font-weight:500">Cálculo de Royalties executado</div>
                                <div style="font-size:.75rem;color:var(--text-muted)">Ana Lima · 03/04/2026</div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header-custom">
            <h3><i class="fa-solid fa-chart-bar" style="color:var(--primary)"></i> Autores e Obras Ativas</h3>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Autor</th><th>CPF</th>
                            <th>Obras</th><th>Saldo Retido</th><th>Status</th><th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:.6rem">
                                    <div class="user-avatar sm">A</div>
                                    <span style="font-weight:500">Ana Lima</span>
                                </div>
                            </td>
                            <td class="text-muted" style="font-size:.82rem">123.456.789-00</td>
                            <td><span class="badge badge-primary">3 obra(s)</span></td>
                            <td class="text-money">R$ 150,00</td>
                            <td><span class="badge badge-success">ativo</span></td>
                            <td><button class="btn btn-ghost btn-sm btn-icon" title="Ver autor"><i class="fa-solid fa-arrow-right"></i></button></td>
                        </tr>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:.6rem">
                                    <div class="user-avatar sm">C</div>
                                    <span style="font-weight:500">Carlos Mendes</span>
                                </div>
                            </td>
                            <td class="text-muted" style="font-size:.82rem">987.654.321-00</td>
                            <td><span class="badge badge-primary">1 obra(s)</span></td>
                            <td class="text-money">–</td>
                            <td><span class="badge badge-success">ativo</span></td>
                            <td><button class="btn btn-ghost btn-sm btn-icon" title="Ver autor"><i class="fa-solid fa-arrow-right"></i></button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
  </div>
</template>

<script setup>
</script>