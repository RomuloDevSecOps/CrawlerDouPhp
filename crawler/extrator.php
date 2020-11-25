<?php

require "vendor/autoload.php";

// seta limite de tempo
set_time_limit(0);

use  GuzzleHttp\Client;
use  Sunra\PhpSimple\HtmlDomParser;

$client  =  new  \GuzzleHttp\Client ([
    'base_uri' => 'https://pesquisa.in.gov.br/',
    'verify' => false,
    'headers' => [
        'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/84.0.4147.89 Safari/537.36'
    ]                                                        
]);    

// função para fazer request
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

    $headers = [
        'Cookie'            => 'JSESSIONID=wfE00ZvT7Z1h8ktuQHnK7UX5.bad11c44-cad1-3401-adcc-0fff68f06500; GUEST_LANGUAGE_ID=pt_BR',
        'Origin'            => 'https://pesquisa.in.gov.br',
        'Referer'           => 'https://pesquisa.in.gov.br/imprensa/core/consulta.action',
        'Content-Length'    =>  1053,
        'Accept'            => '*/*',
        'Host'              => 'pesquisa.in.gov.br',
        'Accept-Encoding'   => 'gzip, deflate, br',
        'Connection'        => 'keep-alive'
    ];

    $response = $client->request("POST", $URLBase, [
        'query'     => $query,
        'headers'   => $headers,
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

# 1 - loop nos anos que queremos buscar

$anoInicial = date('Y');

    do {

        echo "AVISO: estamos no ano de {$anoInicial}".PHP_EOL;
        
        $dom = makeRequest($anoInicial);

       file_put_contents("estranho.html", $dom);

        $tableDOM = $dom->find('table#ResultadoConsulta', 0);

        $urls = [];

        foreach ($dom->find('a') as $key => $resultado) {

            $url = trim($resultado->href);
            
            $urls[] = $url;
    
            $htmlx = $client->request('GET', $url)->getBody();   // chama via Get a ancora na posição 0 href e transforma em variável
            $domDetalhe = HtmlDomParser::str_get_html($htmlx);    
    
            echo $domDetalhe.PHP_EOL;
        }
        print_r($urls);

        # 2 - um loop nas páginas que forem exibidas
        $totalRegistros = explode(' ', $dom->find("ul.pagination", 0)->plaintext);
        $totalRegistros = trim($totalRegistros[0]);

        echo "totalRegistros: {$totalRegistros}".PHP_EOL;

        $anoInicial--;

    } while ($anoInicial >= 2017);




