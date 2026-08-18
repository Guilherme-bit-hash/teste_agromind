import api from '../api'

export default {
  listar(params) { return api.get('/categorias', { params }).then(r => r.data) },
  buscar(id) { return api.get(`/categorias/${id}`).then(r => r.data) },
  criar(payload) { return api.post('/categorias', payload).then(r => r.data) },
  atualizar(id, payload) { return api.put(`/categorias/${id}`, payload).then(r => r.data) },
  excluir(id) { return api.delete(`/categorias/${id}`).then(r => r.data) },
}
