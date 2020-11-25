<?php

define("DB", "mysql");

define("DB_NAME", "diario_oficial");
define("DB_USER", "root");
define("DB_HOST", "localhost");
define("DB_PASS", "");

// INSTANCIA DE CONEXAO DO PDO
include_once('Conexao.class.php');

$Conexao = Conexao::getInstance();
