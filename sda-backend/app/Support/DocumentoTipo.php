<?php

namespace App\Support;

final class DocumentoTipo
{
    public const DEMONSTRATIVO_VENDA = 'demonstrativo_venda';

    public const PEDIDO_PAGAMENTO = 'pedido_pagamento';

    public const CARTA_SOLICITACAO = 'carta_solicitacao';

    public static function todos(): array
    {
        return [
            self::DEMONSTRATIVO_VENDA,
            self::PEDIDO_PAGAMENTO,
            self::CARTA_SOLICITACAO,
        ];
    }
}