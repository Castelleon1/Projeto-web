<?php
declare(strict_types=1);

require __DIR__ . '/funcoes.php';
require __DIR__ . '/conexao.php';
require __DIR__ . '/repositorio.php';
require __DIR__ . '/validacao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('Identificador inválido.');
}

$pdo        = conectar();
$fornecedor = fornecedor_buscar($pdo, $id);
if ($fornecedor === null) {
    redirecionar('fornecedores.php?msg=inexistente');
}

$valores = $fornecedor;
$erros   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$dados, $erros] = validar_fornecedor($pdo, $_POST, $id);
    $valores = $_POST;

    if ($erros === []) {
        try {
            fornecedor_atualizar($pdo, $id, $dados);
            redirecionar('fornecedores.php?msg=atualizado');
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $erros['geral'] = 'Não foi possível salvar agora. Tente novamente.';
        }
    }
}

$titulo = 'Editar fornecedor';
$acao   = 'fornecedor_editar.php?id=' . $id;
$botao  = 'Salvar alterações';
require __DIR__ . '/fornecedor_form.php';