<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pagamento extends Model
{
    protected $table = 'pagamentos';

    protected $primaryKey = 'id_pagamentos';

    protected $fillable = [
        'data_pagamento',
        'valor_pago',
        'forma_pagamento',
        'comprovante',
        'status',
        'royalties_id_royalties',
    ];
}
