<?php

require "vendor/autoload.php";


set_time_limit(0);

use  GuzzleHttp\Client;
use  Sunra\PhpSimple\HtmlDomParser;


function makeRequest($anoInicial) {
    $client  =  new  \GuzzleHttp\Client ([
        'base_uri' => 'https://pesquisa.in.gov.br/',
        'verify' => false,
        'headers' => [
            'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/84.0.4147.89 Safari/537.36'
        ]                                                        
    ]);    
   
    $URLBase = "https://pesquisa.in.gov.br/imprensa/core/consulta.action";

    $query = [
        "edicao.dtInicio"   => "01/01",
        "edicao.dtFim"      => "31/12",
        "edicao.ano"        => $anoInicial
    ];

    $response = $client->request("POST", $URLBase, [
        'query'     => $query,
        'debug'     => false,
        'timeout'   => 120
    ]);
        
    $html = (string) $response->getBody();
    $dom = HtmlDomParser::str_get_html($html);

    if(is_null($dom->find("ul.pagination", 0))) {
        echo "ERRO: problemas no request da página {$anoInicial}, reprocessando..".PHP_EOL;
        $dom = makeRequest($anoInicial);
    }

    return $dom;

}

$anoInicial = date('Y');

do {

    echo "AVISO: estamos no ano de {$anoInicial}".PHP_EOL;
    
    $dom = makeRequest($anoInicial);

    $totalRegistros = explode(' ', $dom->find("ul.pagination", 0)->plaintext);
    $totalRegistros = trim($totalRegistros[0]);

    echo "totalRegistros: {$totalRegistros}".PHP_EOL;

    $anoInicial--;

} while ($anoInicial >= 2017);

