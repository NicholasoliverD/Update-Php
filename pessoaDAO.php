<?php

require_once("Conexao.php");
require_once("Pessoa.php");

class PessoaDAO {

    private $conn;

    public function __construct() {
        $this->conn = Conexao::getConexao();
    }

    public function update(Pessoa $p) {

        $sql = "UPDATE pessoa
                   SET nome = ?,
                       email = ?,
                       idade = ?,
                       cpf = ?
                 WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $dados = [
            $p->getNome(),
            $p->getEmail(),
            $p->getIdade(),
            $p->getCpf(),
            $p->getId()
        ];

        return $stmt->execute($dados);
    }
}