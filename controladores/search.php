<?php

require "vendor/autoload.php";

use  GuzzleHttp\Client;
use  Sunra\PhpSimple\HtmlDomParser;

if (!isset($_REQUEST['termo'])) {                 //Se não foi configurado o termo retorna para o index, pesquisa
    Header("location: ../index.php");
}

// instanciando cliente de request do guzzle
$client  =  new  \GuzzleHttp\Client([
    'base_uri' => 'https://www.in.gov.br/',
    'verify' => false,
    'headers' => [
        'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/84.0.4147.89 Safari/537.36'
    ]
]);

$URLBase = "https://www.in.gov.br/consulta";

// TODO; verificar se é setado uma página pelo usuário
if (isset($_REQUEST['pagina'])) {
    $paginaInicial = $_REQUEST['pagina'];
} else {
    $paginaInicial = 1;
}

$required = '';
$placeholder = 'Digite o nome do servidor';

// se termo não existir ou for vazio, obrigo usuário a digitar um termo
if (is_null($_REQUEST['termo']) || $_REQUEST['termo'] == '') {                   //is_null = Variável é vazia  : Requisição http - se for nulo ou se for vazio
    $placelholder = 'termo nulo ou vazio, pesquise novamente';
    $required = 'required=""';
}

// $termo = '"'. $_REQUEST['termo'].'"';   // Perigoso: injeção de SQL
// $termo = "\"{$_REQUEST['termo']}\"";    // para SQL: Isso evita a concatenação explícita.
$termo = '"' . htmlspecialchars($_REQUEST['termo'], ENT_QUOTES, 'UTF-8') . '"';

//echo "URL SENDO PASSADA: ".$termo.PHP_EOL;                                     // Mostrando o que foi digitado por meio do usu

$query = array(              // Coleção de informações da página, Travar o campo de pesquisa definindo com o período já configurado
    'q'             => $termo,
    's'             => "do2",
    'publishFrom'   => "1980-08-07",
    'publishTo'     => "2020-08-07",
    'start'         => $paginaInicial
);

$form_params = array(                                  // Coleção de informações/parâmetros referente ao tipo de pesquisa 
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

$response = $client->request('POST', $URLBase, [                      // Todo o conteúdo da matriz  query, form_params e headers
    'query'         => $query,
    'form_params'   => $form_params,
    'debug'         => false,
    'timeout'       => 120
]);

$body = (string) $response->getBody(); // coletando todas as informações da página na variável corpo convertendo para string

$dom = HtmlDomParser::str_get_html($body); // Chamando a solicitação da página, pesquisa avançada  passando o body para o DOM

// se resultados vir nulo
if (is_null($dom->find('.portlet-body', 0))) { // se for nulo, tratar erro, no $dom encontrar o elemento ou atributo, classe. na posição 0
    echo "AVISO: Não encontramos resultados para essa pequisa" . PHP_EOL;
    exit;
}

// verificando se paginacao foi encontrada
if (!is_null($dom->find('ul.pagination', 0))) {

    $pagination = array(
        'atual' => trim($dom->find('ul.pagination', 0)->find('li.active', 0)->plaintext),
        'total' => trim($dom->find('ul.pagination', 0)->find('li', -2)->plaintext)             
    );

    $paginacaoCompleta = $dom->find('ul.pagination', 0)->outertext;

    $paginacaoCompleta = str_replace(['<span class="icon-caret-right"></span>', '<span class="icon-caret-left"></span>', '<a class="dropdown-toggle"', 'https://www.in.gov.br/c/portal/layout?p_l_id=31679&p_v_l_s_g_id=0&start='], ['>', '<', '<a class=""', 'search.php?termo=' . $_REQUEST['termo'] . '&pagina='], $paginacaoCompleta);
} else {

    $paginacaoCompleta = "";

    // default pagination
    $pagination = array(
        'atual' => -1,
        'total' => -1
    );
}

$totalRegistros = explode(' ', trim($dom->find("p.search-total-label", 0)->plaintext)); // Total de registros encontrados

$resultados = [];

// para cada resultado encontrado na página
foreach ($dom->find('div.resultados-wrapper') as $key => $resultado) {  //Para cada resultado referente ao elemento, classe, trata para $resultado

    $urlPortaria = trim($resultado->find('a', 0)->href);        // Encontrar a ancora na 0, no primeiro href

    echo $urlPortaria; exit;

    $html = $client->request('GET', $urlPortaria)->getBody();   // chama via Get a ancora na posição 0 href e transforma em variável
    $domDetalhe = HtmlDomParser::str_get_html($html);           // instância no DOM na variável 

    // tratando titulo
    if (!is_null($domDetalhe->find('h3.titulo-dou', 0))) {  // Se não for nulo a linha na posição 0, trata para a variável titulo
        $titulo = trim($domDetalhe->find('h3.titulo-dou', 0)->plaintext);
    } else {
        $titulo = trim($domDetalhe->find('p.identifica', 0)->plaintext);
    }

    $detalhesitem = trim($domDetalhe->find('div.detalhes-dou', 0)->plaintext);
    $textoconteudo = trim($domDetalhe->find('div.texto-dou', 0)->plaintext);

    // criando objeto com as infos
    $infos = array(
        'url'       => $urlPortaria,
        'titulo'    => $titulo,
        'detalhes'  => $detalhesitem,
        'texto'     => $textoconteudo
    );

    $resultados[] = $infos; //recebe atributos/elementos iniciais e finais para contar a paginação
}


?>

<!Doctype html>
<html lang="pt-br">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../css/bootstrap.min.css">

    <!-- custom CSS -->
    <link rel="stylesheet" href="../css/custom.css">

    <title>Você pesquisou por "<?= $_REQUEST['termo']; ?>" no BuscaDou</title> <!-- Descrição da pagina por php -->
</head>

<body>

    <div class="container">

        <div class="row">

            <div class="col-lg-12 mt-5 mb-5">
                <h2 class="text-center">Pesquisa</h2>
            </div>

            <div class="col-lg-12">
                <form name="search" method="POST" action="search.php">
                    <div class="form-group">
                        <input type="text" <?= $required; ?> class="form-control" id="termo" name="termo" placeholder="<?= $placeholder; ?>" />
                        <!--Variável criada para substituição  -->
                        <button type="submit" class="btn btn-primary btn-sm btn-block">Buscar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="container">

        <div class="row">

            <div class="col-lg-12">

                <h4 class="mb-3">"<?= $totalRegistros[0]; ?>" Resultados obtidos para "<?= $_REQUEST['termo']; ?>" ...</h4> <!-- Descrição de busca   -->

                <?php if (count($resultados) < 1) : ?>

                    <div class="card mb-2">
                        <div class="card-body">
                            <h5 class="card-title">Oops.. nenhum resultado encontrado!</h5>
                            <p class="card-text">Infelizmente não encontramos resultados para este nome "<?= $_REQUEST['termo']; ?>"</p>
                        </div>
                    </div>

                <?php else : ?>

                    <?php foreach ($resultados as $key => $item) : ?>

                        <!-- bloco de repetição -->
                        <div class="card mb-2">
                            <div class="card-body">
                                <h5 class="card-title"><?= $item['titulo']; ?></h5>
                                <p class="card-text"><?= $item['detalhes']; ?></p>
                                <a href="detail.php?url=<?= $item['url']; ?>" class="btn btn-primary" target="_blank">Ver mais >></a>
                            </div>
                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

            <div class="col-lg-4">
            </div>
            <div class="col-lg-4">
                <?= $paginacaoCompleta; ?>
            </div>
            <div class="col-lg-4">
            </div>

        </div>

    </div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="../js/jquery-3.5.1.slim.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
</body>

</html>