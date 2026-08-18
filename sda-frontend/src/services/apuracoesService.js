import api from '../api'

export default {
  listar(params) { return api.get('/apuracoes', { params }).then(r => r.data) },
  buscar(id) { return api.get(`/apuracoes/${id}`).then(r => r.data) },
  criar(payload) { return api.post('/apuracoes', payload).then(r => r.data) },
  atualizar(id, payload) { return api.put(`/apuracoes/${id}`, payload).then(r => r.data) },
  excluir(id) { return api.delete(`/apuracoes/${id}`).then(r => r.data) },
}
