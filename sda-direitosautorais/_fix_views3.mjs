import fs from 'fs';

const files = [
  { file: 'CategoriasView.vue', title: 'Categorias' },
  { file: 'VendasView.vue', title: 'Vendas' },
  { file: 'PagamentosView.vue', title: 'Pagamentos' },
  { file: 'RoyaltiesView.vue', title: 'Royalties' },
  { file: 'UsuariosView.vue', title: 'Usuários' },
  { file: 'CanalVendaView.vue', title: 'Canais de Venda' },
  { file: 'ClausulasView.vue', title: 'Cláusulas Contratuais' },
];

const template = (title) => `<template>
  <div class="page-content-wrapper p-4">
    <div class="page-header">
        <div>
            <h1 class="page-title">${title}</h1>
            <p class="page-subtitle">Módulo em desenvolvimento</p>
        </div>
    <div class="card" style="padding: 3rem 2rem; text-align: center;">
        <i class="fa-solid fa-cube" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
        <h3 style="margin-bottom: 0.5rem;">Módulo em desenvolvimento</h3>
        <p style="color: var(--text-muted);">Em breve esta funcionalidade estar\u00e1 dispon\u00edvel.</p>
    </div>
</template>

<script setup>
</script>
`;

files.forEach(({ file, title }) => {
  fs.writeFileSync('src/views/' + file, template(title), 'utf8');
  console.log('OK: ' + file);
});
