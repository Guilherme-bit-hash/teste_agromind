import api from '../api'

export default {
  listar(params) { return api.get('/retencoes', { params }).then(r => r.data) },
  buscar(id) { return api.get(`/retencoes/${id}`).then(r => r.data) },
  saldosPorAutor(autorId) { return api.get(`/retencoes/autor/${autorId}`).then(r => r.data) },
  obterResumo(params) { return api.get('/retencoes/resumo', { params }).then(r => r.data) },
  liberarObrigatorio() { return api.post('/retencoes/liberar-obrigatorio').then(r => r.data) },
}
