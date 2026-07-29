# TODO — Correção dos Form Requests e Controllers ✅ COMPLETO

## FASE 1 — CORREÇÃO DE BUGS ✅
- [x] DocumentoController: adicionado `$documento->delete()` no destroy()
- [x] LogSistemaController: corrigido `if(!$id)` → `if(!$log)` no update()
- [x] NotificacaoController: corrigido `notificacao::all()` → `Notificacao::all()` no index()
- [x] SaldoRetidoController: corrigido `saldoRetido::all()` → `SaldoRetido::all()` no index()

## FASE 2 — CORREÇÃO DE IMPORTS FALTANTES ✅
- [x] PagamentoController: adicionados use Store/UpdatePagamentoRequest
- [x] RoyaltyController: adicionados use Store/UpdateRoyaltyRequest
- [x] UsuarioController: adicionados use Store/UpdateUsuarioRequest
- [x] VendaController: adicionados use Store/UpdateVendaRequest

## FASE 3 — INTEGRAÇÃO COMPLETA (12 controllers) ✅
- [x] ApuracaoController, CanalVendaController, ClausulaContratualController
- [x] DocumentoController, ImportacaoController, LogSistemaController
- [x] NotificacaoController, SaldoRetidoController
- [x] PagamentoController, RoyaltyController, UsuarioController, VendaController

**Resultado final: 17/17 controllers integrados com Form Requests e validated()**

