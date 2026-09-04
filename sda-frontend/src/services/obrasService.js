import api from '../api'

export default {
  listar(params, config = {}) { return api.get('/obras', { params, ...config }).then(r => r.data) },
  buscar(id) { return api.get(`/obras/${id}`).then(r => r.data) },
  criar(payload) { return api.post('/obras', payload).then(r => r.data) },
  atualizar(id, payload) { return api.put(`/obras/${id}`, payload).then(r => r.data) },
  excluir(id) { return api.delete(`/obras/${id}`).then(r => r.data) },
}
