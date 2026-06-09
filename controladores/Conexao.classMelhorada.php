<?php

class Conexao extends PDO {
    private static ?self $instancia = null;

    private function __construct(string $dsn, string $usuario, string $senha) {
        parent::__construct(
            $dsn,
            $usuario,
            $senha,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
            ]
        );
    }

    public static function getInstance(): self {
        if (self::$instancia === null) {
            try {
                $dsn = sprintf(
                    'mysql:host=%s;dbname=%s;charset=utf8mb4',
                    DB_HOST,
                    DB_NAME
                );

                self::$instancia = new self($dsn, DB_USER, DB_PASS);
            } catch (PDOException $e) {
                // Aqui você pode logar o erro ou tomar outra ação
                throw new RuntimeException('Erro ao conectar ao banco de dados: ' . $e->getMessage());
            }
        }

        return self::$instancia;
    }

    private function __clone() {}  // PHP possui um método mágico chamado __clone() que é invocado quando alguém tenta clonar um objeto com o operador clone $obj2 = clone $obj1;
    private function __wakeup() {} // Evita que alguém desserializa a instância e, assim, crie uma nova instância indireta da classe, violando a regra de que só deve existir uma única instância.
}


/*
Situação	O que acontece
__clone() público	Instância pode ser clonada
__clone() privado	Não permite clonagem externa
__clone() protegido	Só métodos da própria classe/filhas podem clonar
*/

/*
Método	Quando é chamado	Propósito principal
__sleep()	Antes de serializar um objeto	Preparar o objeto para serialização
__wakeup()	Após desserializar um objeto	Restaurar recursos e reinicializar estado
*/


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
