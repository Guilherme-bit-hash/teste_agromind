import api from '../api'

export default {
  listar(params) { return api.get('/royalties', { params }).then(r => r.data) },
  buscar(id) { return api.get(`/royalties/${id}`).then(r => r.data) },
  criar(payload) { return api.post('/royalties', payload).then(r => r.data) },
  atualizar(id, payload) { return api.put(`/royalties/${id}`, payload).then(r => r.data) },
  excluir(id) { return api.delete(`/royalties/${id}`).then(r => r.data) },
}
