import api from '../api'

const dashboardService = {
  getAdminData() {
    return api.get('/dashboard/admin')
  },

  getAnalistaData() {
    return api.get('/dashboard/analista')
  },

  getAutorData(autorId) {
    return api.get('/dashboard/autor', {
      params: {
        autor_id: autorId,
      },
    })
  },
}

export default dashboardService