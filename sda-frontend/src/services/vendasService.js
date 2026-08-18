import api from '../api'

export default {
  listar(params) { return api.get('/vendas', { params }).then(r => r.data) },
  buscar(id) { return api.get(`/vendas/${id}`).then(r => r.data) },
  criar(payload) { return api.post('/vendas', payload).then(r => r.data) },
  atualizar(id, payload) { return api.put(`/vendas/${id}`, payload).then(r => r.data) },
  excluir(id) { return api.delete(`/vendas/${id}`).then(r => r.data) },
}
