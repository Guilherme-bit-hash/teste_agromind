import api from '../api'

export default {
  listar(params) { return api.get('/autores', { params }).then(r => r.data) },
  buscar(id) { return api.get(`/autores/${id}`).then(r => r.data) },
  criar(payload) { return api.post('/autores', payload).then(r => r.data) },
  atualizar(id, payload) { return api.put(`/autores/${id}`, payload).then(r => r.data) },
  excluir(id) { return api.delete(`/autores/${id}`).then(r => r.data) },
}
