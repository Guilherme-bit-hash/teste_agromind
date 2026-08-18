/**
 * Converte diferentes representações de status em booleano.
 *
 * Aceita:
 * true, false
 * 1, 0
 * "1", "0"
 * "ativo", "inativo"
 * "ativa", "inativa"
 */
export function normalizarBooleano(valor, padrao = true) {
  if (valor === undefined || valor === null || valor === '') {
    return padrao
  }

  if (typeof valor === 'boolean') {
    return valor
  }

  if (typeof valor === 'number') {
    return valor === 1
  }

  const texto = String(valor)
    .trim()
    .toLocaleLowerCase('pt-BR')

  if (
    [
      '1',
      'true',
      'ativo',
      'ativa',
      'sim',
      'yes',
    ].includes(texto)
  ) {
    return true
  }

  if (
    [
      '0',
      'false',
      'inativo',
      'inativa',
      'não',
      'nao',
      'no',
    ].includes(texto)
  ) {
    return false
  }

  return padrao
}