<?php

require "vendor/autoload.php";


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


function makeRequest($anoInicial) {
    $client  =  new  \GuzzleHttp\Client ([
        'base_uri' => 'https://pesquisa.in.gov.br/',
        'verify' => false,
        'headers' => [
            'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/84.0.4147.89 Safari/537.36'
        ]                                                        
    ]);    
   
  //  $URLBase = "https://pesquisa.in.gov.br/imprensa/core/consulta.action";

    $URLBase = "https://www.in.gov.br/consulta"; 

    
// TODO; verificar se é setado uma página pelo usuário
    if (isset($_REQUEST['pagina'])) {
        $paginaInicial = $_REQUEST['pagina'];
    } else {
        $paginaInicial = 1;
    }
/*
    $query = [
        "edicao.dtInicio"   => "01/01",
        "edicao.dtFim"      => "31/12",
        "edicao.ano"        => $anoInicial
    ];
*/
    
$query = array(             // Coleção de informações da página, Travar o campo de pesquisa definindo com o período já configurado
    'q'             => "*",
    's'             => "do2",
    'publishFrom'   => "1980-08-07",
    'publishTo'     => "2020-08-07",
    'start'         => $paginaInicial
);
/*
$form_params = array(              // Coleção de informações/parâmetros referente ao tipo de pesquisa 
    'search-bar' => $_REQUEST['termo'],
    'tipo-pesquisa' => 1,
    'sistema-busca' => 0,
    'termo-pesquisado' => 0,
    'data' => 2,
    'jornal' => 'do2',
    't' => 'com.liferay.journal.model.JournalArticle',
    'g' => 68942,
    'edicao-fonetica' => 'null'
);
*/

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

//$totalRegistros = explode(' ', trim($dom->find("p.search-total-label", 0)->plaintext)); // Total de registros encontrados

$resultados = [];

$anoInicial = date('Y');

do {

   // echo "AVISO: estamos no ano de {$anoInicial}".PHP_EOL;
  // echo "AVISO: Buscando todo o conteúdo por meio dos anos".PHP_EOL;
   echo "<CENTER><FONT COLOR=BLUE SIZE=6>.......:::::::: AVISO : Buscando todo o conteúdo por meio dos anos ::::::::..........</FONT></CENTER>".PHP_EOL;

     
    $dom = makeRequest($anoInicial);

         // se resultados vir nulo
if (is_null($dom->find('div.portlet-body', 0))) { // se for nulo, tratar erro, no $dom encontrar o elemento ou atributo, classe. na posição 0
    echo "AVISO: Não encontramos resultados para essa pequisa" . PHP_EOL;
    exit;
}

   // para cada resultado encontrado na página
    foreach ($dom->find('div.resultados-wrapper') as $key => $resultado) {  //Para cada resultado referente ao elemento, classe, trata para $resultado

    $urlPortaria = trim($resultado->find('a', 0)->href);        // Encontrar a ancora na 0, no primeiro href   

    $htmlt = $client->request('GET', $urlPortaria)->getBody();   // chama via Get a ancora na posição 0 href e transforma em variável
    $domDetalhe = HtmlDomParser::str_get_html($htmlt);           // instância no DOM na variável 

    /*
   
   // tratando titulo
    if (!is_null($domDetalhe->find('h3.titulo-dou', 0))) {  // Se não for nulo a linha na posição 0, trata para a variável titulo
        $titulo = trim($$domDetalhe->find('h3.titulo-dou', 0)->plaintext);
    } else {
        $titulo = trim($dom->find('p.identifica', 0)->plaintext);
    }
*/
    $tituloo = trim($domDetalhe->find('h3.titulo-dou', 0)->plaintext);    

    $detalhesitem = trim($domDetalhe->find('div.detalhes-dou', 0)->plaintext);
   
    $textoconteudo = trim($domDetalhe->find('div.texto-dou', 0)->plaintext);
    /*
     $publicado = (!is_null($domDetalhe->find(".publicado-dou-data", 0))) ? trim($dom->find(".publicado-dou-data", 0)->plaintext) : NULL;

    $edicao = (!is_null($domDetalhe->find(".edicao-dou-data", 0))) ? trim($dom->find(".edicao-dou-data", 0)->plaintext) : NULL;
    
    $secao = (!is_null($domDetalhe->find(".secao-dou", 0))) ? trim($dom->find(".secao-dou", 0)->plaintext) : NULL;
    $separadorsecao = explode(':', $secao);
    $secao = trim($separadorsecao[1]);
    
    $pagina = (!is_null($domDetalhe->find(".secao-dou-data", 0))) ? trim($dom->find(".secao-dou-data", 0)->plaintext) : NULL;
    
    $orgao = (!is_null($domDetalhe->find(".orgao-dou-data", 0))) ? trim($dom->find(".orgao-dou-data", 0)->plaintext) : NULL;
    
    $titulo = (!is_null($domDetalhe->find(".titulo-dou", 0))) ? trim($dom->find(".titulo-dou", 0)->plaintext) : NULL;
    $titulo2 = (!is_null($domDetalhe->find(".identifica", 0))) ? trim($dom->find(".identifica", 0)->plaintext) : NULL;
    $titulo = (!is_null($titulo)) ? $titulo : $titulo2;
    */

    $publicado = ($domDetalhe->find(".publicado-dou-data", 0)->plaintext);

    $edicao = ($domDetalhe->find(".edicao-dou-data", 0)->plaintext);
    
    $secao = ($domDetalhe->find(".secao-dou", 0)->plaintext);
    $separadorsecao = explode(':', $secao);
    $secao = trim($separadorsecao[1]);
    
    $pagina = ($domDetalhe->find(".secao-dou-data", 0)->plaintext);
    
    $orgao = ($domDetalhe->find(".orgao-dou-data", 0)->plaintext);
    
    $titulo = ($domDetalhe->find(".titulo-dou", 0)->plaintext);
    //$titulo2 = ($domDetalhe->find(".identifica", 0)->plaintext);
    //$titulo = ($titulo) ? $titulo : $titulo2;

    echo "<br>";
    echo "Portaria ".$tituloo.PHP_EOL;
    echo "<br>";
    echo "Publicado ".$publicado.PHP_EOL;
    echo "<br>";
    echo "Edição ".$edicao.PHP_EOL;
    echo "<br>";
    echo "Seção ".$secao.PHP_EOL;
    echo "<br>";
    echo "Pagina ".$pagina.PHP_EOL;
    echo "<br>";
    echo "Órgao ".$orgao.PHP_EOL;
    echo "<br>";
   // echo $titulo.PHP_EOL;
    echo "<br>";
   // echo $detalhesitem.PHP_EOL;
    //echo "<br>";
    echo $textoconteudo.PHP_EOL;
    echo "<br>";echo "<br>";

    echo "<hr>";
    
/*
    
    // criando objeto com as infos
    $infos = array(
        'url'       => $urlPortaria,
        'publicado' => $publicado,
        'edicao'    => $edicao,
        'secao'     => $secao,
        'pagina'    => $pagina,
        'orgao'     => $orgao,
        'titulo'    => $titulo,
        'detalhes'  => $detalhesitem,
        'texto'     => $textoconteudo
    );


    print_r($infos).PHP_EOL.PHP_EOL.PHP_EOL;
    */
    //echo $infos.PHP_EOL;

    //$resultados[] = $infos; //recebe atributos/elementos iniciais e finais para contar a paginação
}

    $totalRegistros = explode(' ', $dom->find("ul.pagination", 0)->plaintext);
    $totalRegistros = trim($totalRegistros[0]);

    echo "totalRegistros: {$totalRegistros}".PHP_EOL;
   // echo "$resultados";

   
    
    $anoInicial--;

} while ($anoInicial >= 2010);

$sql = "INSERT INTO  ato (pessoa_id_pessoa, publicacao_id_publicacao, tipoato_id_tipoato, orgao_id_orgao) VALUES ('".$_POST["$"]."''".$_POST["$"]."''".$_POST[""]."''".$_POST[""]."')";

$sql1 = "INSERT INTO  historico (data_hora, cod_usuario, acao_historico) VALUES ('".$_POST["$"]."''".$_POST["$"]."''".$_POST[""]."''".$_POST[""]."')";

$sql2 = "INSERT INTO orgao (uorg, nome_orgao, sigla_orgao, coo_pai) VALUES ('".$_POST["$"]."''".$_POST["$"]."''".$_POST[""]."''".$_POST[""]."')";

$sql3 = "INSERT INTO  pessoa (nome_pessoa, cpf_pessoa, siape) VALUES ('".$_POST["$"]."''".$_POST["$"]."''".$_POST[""]."''".$_POST[""]."')";

$sql4 = "INSERT INTO  publicacao (data_publicacao, pagina_publicacao, secao) VALUES ('".$_POST["$"]."''".$_POST["$"]."''".$_POST[""]."''".$_POST[""]."')";

$sql5 = "INSERT INTO  tipoato (nome_tipoato) VALUES ('".$_POST["$"]."''".$_POST["$"]."''".$_POST[""]."''".$_POST[""]."')";

			
$res = $conn->query($sql);



?>