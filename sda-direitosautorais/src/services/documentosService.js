import api from '../api'

export default {
  listar(params) { return api.get('/documentos', { params }).then(r => r.data) },
  buscar(id) { return api.get(`/documentos/${id}`).then(r => r.data) },
  criar(payload) { return api.post('/documentos', payload).then(r => r.data) },
  atualizar(id, payload) { return api.put(`/documentos/${id}`, payload).then(r => r.data) },
  excluir(id) { return api.delete(`/documentos/${id}`).then(r => r.data) },
}
