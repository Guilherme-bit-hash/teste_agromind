import api from '../api'

export default {
  listar(params) { return api.get('/pagamentos', { params }).then(r => r.data) },
  buscar(id) { return api.get(`/pagamentos/${id}`).then(r => r.data) },
  criar(payload) { return api.post('/pagamentos', payload).then(r => r.data) },
  atualizar(id, payload) { return api.put(`/pagamentos/${id}`, payload).then(r => r.data) },
  excluir(id) { return api.delete(`/pagamentos/${id}`).then(r => r.data) },
}
