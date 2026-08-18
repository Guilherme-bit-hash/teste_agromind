<template>
    <div class="page-content-wrapper">
        <div class="page-header">
            <div>
                <h1 class="page-title">Meus Extratos</h1>
                <p class="page-subtitle">Histórico de pagamentos e detalhamento de repasses</p>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="dashboard-card-body" style="padding:0">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Ciclo de Apuração</th>
                            <th>Data do Pagamento</th>
                            <th>Status</th>
                            <th>Valor Repassado</th>
                            <th>Comprovante</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>4º Trimestre / 2025</strong></td>
                            <td>15/10/2025</td>
                            <td><span class="badge badge-success">Pago</span></td>
                            <td class="text-money">R$ 1.250,00</td>
                            <td><button class="btn btn-ghost"><i class="fa-solid fa-download"></i> PDF</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<style scoped>
.page-content-wrapper { padding: 24px; background-color: #f1f5f9; min-height: calc(100vh - 64px); font-family: 'Inter', sans-serif; }
.page-header { margin-bottom: 24px; }
.page-title { font-size: 24px; font-weight: 700; color: #0f172a; margin: 0; }
.page-subtitle { color: #64748b; font-size: 14px; margin-top: 4px; margin-left: 2px; }
.dashboard-card { background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); overflow: hidden; }
.data-table { width: 100%; border-collapse: collapse; }
.data-table th { background-color: #f8fafc; color: #64748b; font-size: 12px; padding: 16px 24px; text-align: left; border-bottom: 1px solid #e2e8f0; }
.data-table td { padding: 16px 24px; font-size: 14px; color: #334155; border-bottom: 1px solid #f1f5f9; }
.badge { padding: 6px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
.badge-success { background-color: #dcfce7; color: #166534; }
.text-money { font-weight: 700; color: #0f172a; }
.btn { cursor: pointer; padding: 6px 12px; border-radius: 4px; font-weight: 600; font-size: 13px; }
.btn-ghost { background: transparent; color: #2563eb; border: 1px solid #bfdbfe; transition: 0.2s; }
.btn-ghost:hover { background: #eff6ff; }
</style>