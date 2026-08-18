import api from '../api'

export default {
  listar(params) { return api.get('/saldos-retidos', { params }).then(r => r.data) },
  buscar(id) { return api.get(`/saldos-retidos/${id}`).then(r => r.data) },
  criar(payload) { return api.post('/saldos-retidos', payload).then(r => r.data) },
  atualizar(id, payload) { return api.put(`/saldos-retidos/${id}`, payload).then(r => r.data) },
  excluir(id) { return api.delete(`/saldos-retidos/${id}`).then(r => r.data) },
}
