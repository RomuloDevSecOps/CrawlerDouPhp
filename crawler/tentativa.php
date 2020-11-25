<?php


foreach ($dom->find('div.resultados-wrapper') as $key => $resultado){

    $urlPortaria = trim($resultado->find('a', 0)->href);        // Encontrar a ancora na 0, no primeiro href

    $html = $client->request('GET', $urlPortaria)->getBody();   // chama via Get a ancora na posição 0 href e transforma em variável
    $domDetalhe = HtmlDomParser::str_get_html($html);           // instância no DOM na variável 

    // tratando titulo
    if (!is_null($domDetalhe->find('h3.titulo-dou', 0))) {  // Se não for nulo a linha na posição 0, trata para a variável titulo
        $titulo = trim($domDetalhe->find('h3.titulo-dou', 0)->plaintext);
    } else {
        $titulo = trim($domDetalhe->find('p.identifica', 0)->plaintext);
    }

    $detalhesitem = trim($domDetalhe->find('div.detalhes-dou', 0)->plaintext);
   /* $publicado = trim($$domDetalhe->find('div.detalhes-dou', 0)->plaintext);
    $edicao = trim($$domDetalhe->find('div.detalhes-dou', 0)->plaintext);
    $secao = trim($$domDetalhe->find('div.detalhes-dou', 0)->plaintext);
    $pagina = trim($$domDetalhe->find('div.detalhes-dou', 0)->plaintext);
    $data = trim($$domDetalhe->find('div.detalhes-dou', 0)->plaintext);
    $orgao = trim($$domDetalhe->find('div.detalhes-dou', 0)->plaintext);
    $portaria = trim($$domDetalhe->find('div.detalhes-dou', 0)->plaintext);*/
    $textoconteudo = trim($domDetalhe->find('div.texto-dou', 0)->plaintext);

    // criando objeto com as infos
$infos = array(
    'url' => $urlPortaria,
    'titulo' => $titulo,
    'publicado' => $publicado,
    'edicao' => $edicao,
    'secao' => $secao,
    'pagina' => $pagina,
    'data' => $data,
    'orgao' => $orgao,
    'portaria' => $portaria,
    'detalhes' => $detalhesitem,
    'texto' => $textoconteudo
    
);

$conteudo[] = $infos;  

}





?>