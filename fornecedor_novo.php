<?php
declare(strict_types=1);

require __DIR__ . '/funcoes.php';
require __DIR__ . '/conexao.php';
require __DIR__ . '/repositorio.php';
require __DIR__ . '/validacao.php';

$pdo     = conectar();
$valores = ['uf' => 'BA'];
$erros   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$dados, $erros] = validar_fornecedor($pdo, $_POST);
    $valores = $_POST;

    if ($erros === []) {
        try {
            fornecedor_inserir($pdo, $dados);
            redirecionar('fornecedores.php?msg=criado');
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $erros['geral'] = 'Não foi possível salvar agora. Tente novamente.';
        }
    }
}

$titulo = 'Novo fornecedor';
$acao   = 'fornecedor_novo.php';
$botao  = 'Cadastrar fornecedor';
require __DIR__ . '/fornecedor_form.php';