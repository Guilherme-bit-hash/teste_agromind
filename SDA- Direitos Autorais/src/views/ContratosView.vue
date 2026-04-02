<template>
  <div class="page-content-wrapper p-4">
    <div class="page-header">
        <div>
            <h1 class="page-title">Contratos</h1>
            <p class="page-subtitle">Cadastro de contratos com envio ao SEI para assinatura</p>
        </div>
        <button class="btn btn-primary"><i class="fa-solid fa-plus"></i> Novo Contrato</button>
    </div>

    <div class="alert alert-info mb-3">
        <i class="fa-solid fa-circle-info"></i>
        <div><strong>Regra Padrão:</strong> 10% sobre o valor de venda. Caso haja um valor diferente em contrato, prevalece o valor contratual. Após criação, o contrato pode ser enviado ao SEI para assinatura do autor.</div>
    </div>

    <div class="card">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Cód.</th><th>Obra</th><th>Autor (Resp. Financeiro)</th><th>Ano</th><th>Percentual</th><th>Vigência</th><th>Status</th><th>SEI</th><th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="font-family:monospace;font-size:.8rem">C001</td>
                        <td style="font-weight:500">Inteligência Artificial na Prática</td>
                        <td style="font-size:.83rem">Ana Lima</td>
                        <td>2026</td>
                        <td>
                            <span class="badge badge-success">10%</span>
                        </td>
                        <td style="font-size:.8rem">
                            10/01/2026 <span class="text-muted">→ Indeterminado</span>
                        </td>
                        <td><span class="badge badge-success">vigente</span></td>
                        <td><span class="badge badge-warning"><i class="fa-solid fa-clock"></i> enviado</span></td>
                        <td>
                            <div style="display:flex;gap:.3rem">
                                <button class="btn btn-outline btn-sm btn-icon" title="Visualizar PDF"><i class="fa-solid fa-file-pdf"></i></button>
                                <button class="btn btn-outline btn-sm btn-icon" title="Enviar para SEI"><i class="fa-solid fa-paper-plane"></i></button>
                                <button class="btn btn-outline btn-sm btn-icon" title="Criar Aditivo"><i class="fa-solid fa-file-circle-plus"></i></button>
                                <button class="btn btn-outline btn-sm btn-icon" title="Editar"><i class="fa-solid fa-pen"></i></button>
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