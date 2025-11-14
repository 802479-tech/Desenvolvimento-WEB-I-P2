<?php
class Database
{
    private $conn;

    public function __construct()
    {
        $caminho = __DIR__ . '/../database/biblioteca.db';

        $this->conn = new PDO('sqlite:' . $caminho);
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //atributos basicos do pdo

        $this->criarTabelas(); //chama a criacao de tabelas
    }

    private function criarTabelas()
    {

        $sqlUsers = "
            CREATE TABLE IF NOT EXISTS users ( 
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nome  VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL UNIQUE,
                senha VARCHAR(255) NOT NULL
            );
        "; //tabela obrigatoria, unica mudanca foi colocar o "IF NOT EXISTS"


        $sqlLivros = "
            CREATE TABLE IF NOT EXISTS livros (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                titulo TEXT NOT NULL,
                autor TEXT NOT NULL,
                ano INTEGER,
                categoria TEXT,
                user_id INTEGER NOT NULL,
                FOREIGN KEY (user_id) REFERENCES users(id)
            );
        ";

        $this->conn->exec($sqlUsers); //chama execucao das querys acima
        $this->conn->exec($sqlLivros);
    }

    public function getConnection()
    {
        return $this->conn; //so passa a conexao
    }
}
