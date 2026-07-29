import api from '../api'

export default {
  listar(params) { return api.get('/clausulas-contratuais', { params }).then(r => r.data) },
  buscar(id) { return api.get(`/clausulas-contratuais/${id}`).then(r => r.data) },
  criar(payload) { return api.post('/clausulas-contratuais', payload).then(r => r.data) },
  atualizar(id, payload) { return api.put(`/clausulas-contratuais/${id}`, payload).then(r => r.data) },
  excluir(id) { return api.delete(`/clausulas-contratuais/${id}`).then(r => r.data) },
}
