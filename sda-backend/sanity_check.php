<?php
$base = 'http://127.0.0.1:8000/api';
$paths = [
    'autores','obras','contratos','documentos','importacoes','apuracoes','notificacoes','logs-sistema','clausulas-contratuais','categorias','canal-venda','royalties','pagamentos','saldos-retidos','usuarios','vendas','user'
];
foreach ($paths as $p) {
    $url = $base . '/' . $p;
    $opts = [
        'http' => [
            'method' => 'GET',
            'timeout' => 15,
            'header' => "Accept: application/json\r\n"
        ]
    ];
    $context = stream_context_create($opts);
    $result = @file_get_contents($url, false, $context);
    if ($result === false) {
        echo "$p ERROR\n";
        continue;
    }
    $status = 0;
    if (isset($http_response_header[0]) && preg_match('#HTTP/\d+\.\d+\s+(\d+)#', $http_response_header[0], $m)) {
        $status = $m[1];
    }
    echo "$p $status\n";
}
