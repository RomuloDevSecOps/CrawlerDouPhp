<?php

require "vendor/autoload.php";

use  GuzzleHttp\Client;
use  Sunra\PhpSimple\HtmlDomParser;

function convertDataEN($data) {

    if(is_null($data) || $data == '') {
        return '1900-01-01';
    }

    $separa = explode('/', $data);
    $data = "{$separa[2]}-{$separa[1]}-{$separa[0]}";
    
    return $data;
}

// instanciando cliente de request do guzzle
$client  =  new  \GuzzleHttp\Client([
    'base_uri' => 'https://www.in.gov.br/',
    'verify' => false,
    'headers' => [
        'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/84.0.4147.89 Safari/537.36'
    ]
]);

# 1 - temos que ter a URL do detalhe
if (!isset($_REQUEST['url'])) {
    Header("location: ../index.php");
}

# 2 - fazer requesição de informações do detalhe
$response = $client->request('GET', $_REQUEST['url'], [
    'debug'         => false,
    'timeout'       => 120
]);

$body = (string) $response->getBody();
$dom = HtmlDomParser::str_get_html($body);

# 3 - extração dos dados
$publicado = (!is_null($dom->find(".publicado-dou-data", 0))) ? trim($dom->find(".publicado-dou-data", 0)->plaintext) : NULL;

$edicao = (!is_null($dom->find(".edicao-dou-data", 0))) ? trim($dom->find(".edicao-dou-data", 0)->plaintext) : NULL;

$secao = (!is_null($dom->find(".secao-dou", 0))) ? trim($dom->find(".secao-dou", 0)->plaintext) : NULL;
$separadorsecao = explode(':', $secao);
$secao = trim($separadorsecao[1]);

$pagina = (!is_null($dom->find(".secao-dou-data", 0))) ? trim($dom->find(".secao-dou-data", 0)->plaintext) : NULL;

$orgao = (!is_null($dom->find(".orgao-dou-data", 0))) ? trim($dom->find(".orgao-dou-data", 0)->plaintext) : NULL;

$titulo = (!is_null($dom->find(".titulo-dou", 0))) ? trim($dom->find(".titulo-dou", 0)->plaintext) : NULL;
$titulo2 = (!is_null($dom->find(".identifica", 0))) ? trim($dom->find(".identifica", 0)->plaintext) : NULL;
$titulo = (!is_null($titulo)) ? $titulo : $titulo2;

$assinantes = [];

$textoAssinantes = "";

// procurando por multiplos assinantes
if (!is_null($dom->find(".assina", 0))) {
    foreach ($dom->find(".assina") as $key => $assinante) {
        $assinantes[] = trim($assinante->plaintext);
        $textoAssinantes .= trim($assinante);
    }
}

$texto = (!is_null($dom->find(".texto-dou", 0))) ? trim(str_replace([$textoAssinantes, $titulo2], [NULL, NULL], $dom->find(".texto-dou", 0)->outertext)) : NULL;

// criacao do array
$dou = array(
    'publicado' => $publicado,
    'edicao'    => $edicao,
    'secao'     => $secao,
    'pagina'    => $pagina,
    'orgao'     => $orgao,
    'titulo'    => $titulo,
    'texto'     => $texto,
    'assina'    => $assinantes,
    'url'       => $_REQUEST['url']
);

// instanciando DB
include_once("config.php");
$Conexao = Conexao::getInstance();

# 1 - verificar se o DOU já existe na BD
$SQL = "SELECT * FROM dou WHERE `url` = ?";
$dados = $Conexao->prepare($SQL);
$dados->bindValue(1, $dou['url'], PDO::PARAM_STR);
$dados->execute();

$lista = $dados->fetchAll(PDO::FETCH_ASSOC);

if(!is_null($lista)) {

    # 2 - se não existir, adicionar
    $SQL = "INSERT INTO dou (publicado, edicao, secao, pagina, orgao, titulo, texto, `url`) VALUES (?,?,?,?,?,?,?,?)";
    $dados = $Conexao->prepare($SQL);
    $dados->bindValue(1, convertDataEN($dou['publicado']),  PDO::PARAM_STR);
    $dados->bindValue(2, $dou['edicao'],                    PDO::PARAM_INT);
    $dados->bindValue(3, $dou['secao'],                     PDO::PARAM_INT);
    $dados->bindValue(4, $dou['pagina'],                    PDO::PARAM_INT);
    $dados->bindValue(5, utf8_decode($dou['orgao']),        PDO::PARAM_STR);
    $dados->bindValue(6, utf8_decode($dou['titulo']),       PDO::PARAM_STR);
    $dados->bindValue(7, utf8_decode($dou['texto']),        PDO::PARAM_STR);
    $dados->bindValue(8, $dou['url'],                       PDO::PARAM_STR);
    
    $dados->execute();

    $lastID = $Conexao->lastInsertId();

    # inserir assinatura relacionada ao dou
    foreach ($assinantes as $key => $assinatura) {
        
        $SQL = "SELECT * FROM assinatura WHERE dou_id = ? AND titulo = ?";
        $dados = $Conexao->prepare($SQL);
        $dados->bindValue(1, $lastID,       PDO::PARAM_INT);
        $dados->bindValue(2, $assinatura,   PDO::PARAM_STR);
        $dados->execute();
        
        $checkAssinatura = $dados->fetch(PDO::FETCH_ASSOC);

       // var_dump($checkAssinatura);

        if($checkAssinatura === FALSE) {

            $SQL = "INSERT INTO assinatura (dou_id, titulo) VALUES (?,?)";
            $dados = $Conexao->prepare($SQL);
            $dados->bindValue(1, $lastID,       PDO::PARAM_INT);
            $dados->bindValue(2, utf8_decode($assinatura),   PDO::PARAM_STR);
            
            $dados->execute();

        }

    }

    // outra insercao
    // $SQL = "INSERT INTO teste (titulo, descricao) VALUES (?,?)";
    // $dados = $Conexao->prepare($SQL);
    // $dados->bindValue(1, 'titulo',      PDO::PARAM_STR);
    // $dados->bindValue(2, 'descricao',   PDO::PARAM_STR);

    // $dados->execute();

}
    

?>

<!Doctype html>
<html lang="pt-BR">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../css/bootstrap.min.css">

    <!-- custom CSS -->
    <link rel="stylesheet" href="../css/custom.css">

    <title><?= $dou['titulo']; ?>" | BuscaDou</title>

</head>

<body>

    <!-- buscador -->
    <div class="container">

        <div class="row">

            <div class="col-lg-12 mt-3 mb-4">
                <h2 class="text-center">Pesquisa</h2>
            </div>

            <div class="col-lg-12">
                <form name="search" method="POST" action="search.php">
                    <div class="form-group">
                        <input type="text" class="form-control" id="termo" name="termo" placeholder="pesquisa um termo" />
                        <!--Variável criada para substituição  -->
                        <button type="submit" class="btn btn-primary btn-sm btn-block">Buscar</button>
                    </div>
                </form>
                <hr class="mt-5" />
            </div>
        </div>
    </div>

    <!-- detail -->
    <div class="container">
    
        <div class="row">

            <div class="col-lg-12 mt-2 mb-2 text-center">
                <div class="brasao" alt="Brasão do Brasil" title="Brasão do Brasil"></div>
                <h2 class="text-center titulo">DIÁRIO OFICIAL DA UNIÃO</h2>
            </div>
            
            <div class="col-lg-12">

                <!-- detalhes -->
                <div class="detalhes-dou">
                    <p class="text-center interno">
                        <span class="strong">Publicado em: </span>
                        <span><?= $dou['publicado']; ?></span>
                        <span class="pipe"> | </span>
                        <span class="strong">Edição: </span>
                        <span><?= $dou['edicao']; ?></span>
                        <span class="pipe"> | </span>
                        <span class="strong">Seção: </span>
                        <span><?= $dou['secao']; ?></span>
                        <span class="pipe"> | </span>
                        <span class="strong">Página: </span>
                        <span><?= $dou['pagina']; ?></span>
                    </p>
                    <p class="text-center interno">
                        <span class="strong">Órgão: </span>
                        <span><?= $dou['orgao']; ?></span>
                    </p>
                    <a href="organograma.php" id="">OverView</a>
                </div>

                <hr class="mt-4" />

                <h1 class="identifica"><?= $dou['titulo']; ?></h1>

                <div class="texto"><?= $dou['texto']; ?></div>

                <div class="mb-5">
                    <?php foreach ($assinantes as $key => $assinante) : ?>
                        <div class="assina text-right"><?= $assinante; ?></div>
                    <?php endforeach; ?>
                </div>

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