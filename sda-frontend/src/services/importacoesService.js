import api from '../api'

const obterNomeArquivo = (
  contentDisposition,
  nomePadrao = 'relatorio-erros.csv',
) => {
  if (!contentDisposition) {
    return nomePadrao
  }

  const utf8Match = contentDisposition.match(
    /filename\*=UTF-8''([^;]+)/i,
  )

  if (utf8Match?.[1]) {
    return decodeURIComponent(utf8Match[1])
  }

  const filenameMatch = contentDisposition.match(
    /filename="?([^"]+)"?/i,
  )

  return filenameMatch?.[1] || nomePadrao
}

export default {
  async listar(params = {}) {
    const response = await api.get('/importacoes', {
      params,
    })

    return response.data
  },

  async buscar(id) {
    if (!id) {
      throw new Error(
        'O identificador da importação é obrigatório.',
      )
    }

    const response = await api.get(
      `/importacoes/${id}`,
    )

    return response.data
  },

  async importarArquivo(formData) {
    if (!(formData instanceof FormData)) {
      throw new Error(
        'Os dados da importação devem ser enviados como FormData.',
      )
    }

    /*
     * Não definimos manualmente Content-Type.
     * O navegador adiciona multipart/form-data junto com
     * o boundary correto automaticamente.
     */
    const response = await api.post(
      '/importacoes/arquivo',
      formData,
    )

    return response.data
  },

  async statusIntegracoes() {
    const response = await api.get(
      '/importacoes/integracoes/status',
    )

    return response.data
  },

  async sincronizarMxm(dados = {}) {
    const response = await api.post(
      '/importacoes/mxm/sincronizar',
      dados,
    )

    return response.data
  },

  async reprocessar(id) {
    if (!id) {
      throw new Error(
        'O identificador da importação é obrigatório.',
      )
    }

    const response = await api.post(
      `/importacoes/${id}/reprocessar`,
    )

    return response.data
  },

  async baixarErros(id) {
    if (!id) {
      throw new Error(
        'O identificador da importação é obrigatório.',
      )
    }

    const response = await api.get(
      `/importacoes/${id}/erros`,
      {
        responseType: 'blob',
      },
    )

    const contentType =
      response.headers['content-type'] ||
      'text/csv;charset=utf-8'

    const nomeArquivo = obterNomeArquivo(
      response.headers['content-disposition'],
      `importacao-${id}-erros.csv`,
    )

    return {
      blob: new Blob([response.data], {
        type: contentType,
      }),
      nomeArquivo,
    }
  },

  async excluir(id) {
    if (!id) {
      throw new Error(
        'O identificador da importação é obrigatório.',
      )
    }

    const response = await api.delete(
      `/importacoes/${id}`,
    )

    return response.data
  },

  async calcularRoyalties(dados = {}) {
    const response = await api.post(
      '/importacoes/calcular-royalties',
      dados,
    )

    return response.data
  },
}