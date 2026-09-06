# Regra de R$ 50,00 - Sistema de Direitos Autorais

## Visão Geral

A **Regra de R$ 50,00** implementa um requisito crítico de conformidade legal que garante um pagamento mínimo por obra de **R$ 50,00**. Valores menores são **retidos** e acumulados até atingir o mínimo, com **liberação obrigatória até 31 de janeiro**.

## Fluxo de Funcionamento

### 1. Cálculo de Royalties
Quando a apuração é calculada (trimestral), cada royalty é verificado:

- ✓ **Valor ≥ R$ 50,00**: Royalty é marcado como `nao_retido` e segue para pagamento
- ✗ **Valor < R$ 50,00**: Royalty é `retido`, valor movido para saldo retido

### 2. Armazenamento de Retenções
Os royalties retidos são armazenados na tabela `saldos_retidos`:

```sql
CREATE TABLE saldos_retidos (
    id_saldos_retidos BIGINT PRIMARY KEY,
    autores_id_autores BIGINT,
    obras_id_obras BIGINT,
    saldo_retido DECIMAL(10,2),
    ano_retencao YEAR,
    trimestre_retencao INT,
    data_liberacao_obrigatoria DATETIME,
    status ENUM('retido', 'parcialmente_liberado', 'liberado'),
    historico_movimentacoes JSON,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### 3. Liberação Obrigatória
Todos os saldos retidos **devem ser liberados até 31 de janeiro** do ano seguinte, independentemente do valor.

## Estrutura de Banco de Dados

### Campos Adicionados à Tabela `royalties`

| Campo | Tipo | Descrição |
|-------|------|-----------|
| `valor_retido` | DECIMAL(10,2) | Valor que foi retido |
| `status_retencao` | ENUM | `nao_retido`, `retido` ou `liberado` |
| `data_liberacao_obrigatoria` | DATETIME | Data até quando o valor deve ser liberado |
| `motivo_retencao` | TEXT | Motivo da retenção |

## Endpoints da API

### Listar Retenções
```bash
GET /api/retencoes?status=retido&ano=2026&paginar=true
```

**Resposta:**
```json
{
  "data": [
    {
      "id_saldos_retidos": 1,
      "autores_id_autores": 5,
      "obras_id_obras": 3,
      "saldo_retido": 35.50,
      "ano_retencao": 2026,
      "trimestre_retencao": 1,
      "data_liberacao_obrigatoria": "2027-01-31 23:59:59",
      "status": "retido",
      "historico_movimentacoes": [...]
    }
  ],
  "resumo": {
    "total_registros": 15,
    "saldo_total_retido": 450.75,
    "retencoes_ativas": 10
  }
}
```

### Saldos por Autor
```bash
GET /api/retencoes/autor/{autor_id}
```

### Resumo de Retenções
```bash
GET /api/retencoes/resumo?ano=2026
```

**Resposta:**
```json
{
  "total_retido": 1250.50,
  "quantidade_retencoes": 8,
  "retencoes_ativas": 5,
  "retencoes_liberadas": 3,
  "proximas_liberacao_31_janeiro": 2
}
```

### Liberar Royalties Retidos (Uso Administrativo)
```bash
POST /api/retencoes/liberar-obrigatorio
```

## Uso via Artisan Command

Para liberar royalties retidos automaticamente (recomendado via cron job):

```bash
php artisan royalties:liberar-retidos
```

## Modelos

### Model: Royalty
```php
$royalty->estaRetido(); // bool
$royalty->foiLiberado(); // bool
$royalty->obterValorLiquido(); // float - valor_final - valor_retido
```

### Model: SaldoRetido
```php
$saldo->estaRetido(); // bool
$saldo->foiLiberado(); // bool
$saldo->adicionarMovimentacao(string $descricao, float $valor); // void
```

## Service: RetencaoRoyaltyService

### Métodos Principais

```php
// Aplica a regra de 50 a uma coleção de royalties calculados
$service->aplicarRegraDe50($royaltiesCalculados, $ano, $trimestre);

// Obtém todos os royalties retidos de um autor
$service->obterRoyaltiesRetidosPorAutor($autorId);

// Libera saldos retidos que passaram da data de liberação obrigatória
$service->liberarSaldoRetidoObrigatorio();
```

## Fluxo Completo de Exemplo

### 1. Trimestre Q1/2026
Venda gera royalty de R$ 35,00:
- Status: `retido`
- Motivo: "Valor de R$ 35,00 é inferior ao mínimo de R$ 50,00"
- Armazenado em `saldos_retidos` com `data_liberacao_obrigatoria = 2027-01-31`

### 2. Trimestre Q2/2026
Venda gera outro royalty de R$ 20,00:
- Status: `retido`
- Acumulado no mesmo `saldo_retido`: R$ 55,00 total (≥ 50)
- Ainda marcado como `retido` até liberação forçada

### 3. 31 de Janeiro de 2027
- Command `royalties:liberar-retidos` é executado
- Saldo de R$ 55,00 é marcado como `liberado`
- Autor recebe o pagamento acumulado

## Conformidade Legal

Esta implementação garante:

- ✓ Pagamento mínimo de R$ 50,00 por obra
- ✓ Retenção transparente com motivo documentado
- ✓ Liberação obrigatória até 31 de janeiro
- ✓ Histórico completo de movimentações
- ✓ Rastreabilidade para auditoria LGPD

## Configurações

Para alterar o valor mínimo, edite em `RetencaoRoyaltyService`:

```php
private const VALOR_MINIMO_PAGAMENTO = 50.00; // Alterar aqui
```

## Testes

Execute os testes da regra de 50:

```bash
php artisan test --filter=Retencao
```
