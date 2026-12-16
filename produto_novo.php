<?php
declare(strict_types=1);

require __DIR__ . '/funcoes.php';
require __DIR__ . '/conexao.php';
require __DIR__ . '/repositorio.php';
require __DIR__ . '/validacao.php';

$pdo     = conectar();
$valores = [];
$erros   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$dados, $erros] = validar_produto($pdo, $_POST);
    $valores = $_POST;

    if ($erros === []) {
        try {
            produto_inserir($pdo, $dados);
            redirecionar('index.php?msg=criado');
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $erros['geral'] = 'Não foi possível salvar agora. Tente novamente.';
        }
    }
}

$titulo = 'Novo produto';
$acao   = 'produto_novo.php';
$botao  = 'Cadastrar produto';
require __DIR__ . '/produto_form.php';