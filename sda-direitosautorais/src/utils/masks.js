/**
 * Remove tudo que não é dígito
 */
function onlyDigits(v) {
  return v.replace(/\D/g, '')
}

/**
 * Remove tudo que não é dígito ou ponto
 */
function onlyDecimal(v) {
  return v.replace(/[^\d.]/g, '')
}

/**
 * Formata CPF: 000.000.000-00
 */
export function formatCPF(v) {
  const digits = onlyDigits(v).slice(0, 11)
  return digits
    .replace(/(\d{3})(\d)/, '$1.$2')
    .replace(/(\d{3})(\d)/, '$1.$2')
    .replace(/(\d{3})(\d{1,2})$/, '$1-$2')
}

/**
 * Formata CNPJ: 00.000.000/0000-00
 */
export function formatCNPJ(v) {
  const digits = onlyDigits(v).slice(0, 14)
  return digits
    .replace(/(\d{2})(\d)/, '$1.$2')
    .replace(/(\d{3})(\d)/, '$1.$2')
    .replace(/(\d{3})(\d)/, '$1/$2')
    .replace(/(\d{4})(\d{1,2})$/, '$1-$2')
}

/**
 * Auto-detects CPF or CNPJ and formats accordingly
 */
export function formatCPF_CNPJ(v) {
  const digits = onlyDigits(v)
  if (digits.length <= 11) return formatCPF(v)
  return formatCNPJ(v)
}

/**
 * Formata telefone: (00) 00000-0000
 */
export function formatPhone(v) {
  const digits = onlyDigits(v).slice(0, 11)
  return digits
    .replace(/(\d{2})(\d)/, '($1) $2')
    .replace(/(\d{5})(\d)/, '$1-$2')
}

/**
 * Formata CEP: 00000-000
 */
export function formatCEP(v) {
  const digits = onlyDigits(v).slice(0, 8)
  return digits.replace(/(\d{5})(\d)/, '$1-$2')
}

/**
 * Formata ISBN: 000-00-000000-0-0
 */
export function formatISBN(v) {
  const digits = onlyDigits(v).slice(0, 13)
  return digits
    .replace(/(\d{3})(\d)/, '$1-$2')
    .replace(/(\d{2})(\d)/, '$1-$2')
    .replace(/(\d{6})(\d)/, '$1-$2')
    .replace(/(\d{1})(\d{1,2})$/, '$1-$2')
}

/**
 * Formata valor monetário brasileiro: 1.234,56
 * Mantém como string com vírgula para exibição
 */
export function formatMoney(v) {
  if (!v && v !== 0) return ''
  const str = String(v).replace(/[^\d,.]/g, '')
  
  // Se já tem vírgula, trabalha com ela
  let numStr = str.replace(/\./g, '').replace(',', '.')
  let num = parseFloat(numStr)
  if (isNaN(num)) return ''
  
  return num.toLocaleString('pt-BR', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  })
}

/**
 * Formata dinheiro para input: remove R$, mantém 2 casas decimais
 */
export function formatMoneyInput(v) {
  const digits = onlyDigits(v).slice(0, 10)
  const padded = digits.padStart(3, '0')
  const intPart = padded.slice(0, -2).replace(/^0+/, '') || '0'
  const decPart = padded.slice(-2)
  
  // Adiciona pontos nos milhares
  const formattedInt = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, '.')
  return `${formattedInt},${decPart}`
}

/**
 * Aceita apenas números (para agência, conta etc)
 */
export function onlyNumbers(v) {
  return onlyDigits(v)
}

/**
 * Formata conta bancária: 00000-0
 */
export function formatConta(v) {
  const digits = onlyDigits(v).slice(0, 7)
  return digits.replace(/(\d{5})(\d)/, '$1-$2')
}

/**
 * Formata agência bancária: 0000
 */
export function formatAgencia(v) {
  return onlyDigits(v).slice(0, 4)
}

/**
 * Formata número do contrato: CT-2026-0001
 */
export function formatNumeroContrato(v) {
  const clean = v.replace(/[^a-zA-Z0-9\-]/g, '').toUpperCase()
  return clean
}

/**
 * Remove formatação para enviar ao backend (limpa pontos, traços, etc)
 */
export function cleanValue(v) {
  if (!v) return v
  return String(v).replace(/[^\w@.\-]/g, '')
}

