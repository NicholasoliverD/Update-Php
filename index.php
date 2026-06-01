<?php

require_once("Pessoa.php");
require_once("PessoaDAO.php");

$pessoa = new Pessoa(
    "João Pedro",
    "123.456.789-00",
    "joao@email.com",
    20,
    1
);

$dao = new PessoaDAO();

$dao->update($pessoa);