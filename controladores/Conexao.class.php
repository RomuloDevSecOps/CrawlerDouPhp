<?php

class Conexao extends PDO {

	private static $instancia;

	public function Conexao1($dsn, $username = "", $password = "") {
		
		parent::__construct($dsn, $username, $password, array(
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
			PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
		));
	}

	public static function getInstance() {
		
		if(!isset( self::$instancia )){
			try {
				self::$instancia = new Conexao(DB.":host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
			} catch ( PDOException $e ) {
				$e->getMessage();  
			}
		}
		
		return self::$instancia;
	}
}




class Conexao extends PDO {

    private static $instancia;

    private function __construct($dsn, $username = "", $password = "") {
        parent::__construct($dsn, $username, $password, array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
        ));
    }

    public static function getInstance() {

        if (!isset(self::$instancia)) {
            try {
                self::$instancia = new Conexao(
                    DB . ":host=" . DB_HOST . ";dbname=" . DB_NAME,
                    DB_USER,
                    DB_PASS
                );
            } catch (PDOException $e) {
                die("Erro na conexão: " . $e->getMessage());
            }
        }

        return self::$instancia;
    }
}