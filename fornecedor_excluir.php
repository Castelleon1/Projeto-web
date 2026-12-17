<?php
declare(strict_types=1);

require __DIR__ . '/funcoes.php';
require __DIR__ . '/conexao.php';
require __DIR__ . '/repositorio.php';

$pdo = conectar();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        http_response_code(400);
        exit('Identificador inválido.');
    }

    try {
        $apagou = fornecedor_excluir($pdo, $id);
    } catch (PDOException $ex) {
        if ($ex->getCode() === '23000') {
            redirecionar('fornecedores.php?msg=vinculado');
        }
        error_log($ex->getMessage());
        http_response_code(500);
        exit('Não foi possível excluir agora.');
    }

    redirecionar('fornecedores.php?msg=' . ($apagou ? 'excluido' : 'inexistente'));
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('Identificador inválido.');
}

$fornecedor = fornecedor_buscar($pdo, $id);
if ($fornecedor === null) {
    redirecionar('fornecedores.php?msg=inexistente');
}

$titulo      = 'Excluir fornecedor';
$paginaAtiva = 'fornecedores';
require __DIR__ . '/topo.php';
?>
<div class="card card-mercado border-danger mx-auto" style="max-width: 560px;">
    <div class="card-header bg-danger text-white fw-semibold">Confirmar exclusão de fornecedor</div>
    <div class="card-body">
        <p>Você vai excluir o fornecedor abaixo. <strong>Essa ação não pode ser desfeita.</strong></p>
        <ul>
            <li><strong>Fornecedor:</strong> <?= e($fornecedor['nome']) ?></li>
            <li><strong>CNPJ:</strong> <?= e($fornecedor['cnpj']) ?></li>
            <li><strong>Segmento:</strong> <?= e($fornecedor['segmento']) ?></li>
            <li><strong>Cidade/UF:</strong> <?= e($fornecedor['cidade']) ?> / <?= e($fornecedor['uf']) ?></li>
        </ul>

        <form action="fornecedor_excluir.php" method="post" class="d-flex gap-2">
            <input type="hidden" name="id" value="<?= (int) $fornecedor['id_fornecedor'] ?>">
            <button type="submit" class="btn btn-danger">Sim, excluir</button>
            <a href="fornecedores.php" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</div>
<?php require __DIR__ . '/rodape.php'; ?>