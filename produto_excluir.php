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
        $apagou = produto_excluir($pdo, $id);
    } catch (PDOException $ex) {
        if ($ex->getCode() === '23000') {
            redirecionar('index.php?msg=vinculado');
        }
        error_log($ex->getMessage());
        http_response_code(500);
        exit('Não foi possível excluir agora.');
    }

    redirecionar('index.php?msg=' . ($apagou ? 'excluido' : 'inexistente'));
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('Identificador inválido.');
}

$produto = produto_buscar($pdo, $id);
if ($produto === null) {
    redirecionar('index.php?msg=inexistente');
}

$titulo      = 'Excluir produto';
$paginaAtiva = 'produtos';
require __DIR__ . '/topo.php';
?>
<div class="card card-mercado border-danger mx-auto" style="max-width: 560px;">
    <div class="card-header bg-danger text-white fw-semibold">Confirmar exclusão de produto</div>
    <div class="card-body">
        <p>Você vai excluir o produto abaixo. <strong>Essa ação não pode ser desfeita.</strong></p>
        <ul>
            <li><strong>Produto:</strong> <?= e($produto['nome']) ?></li>
            <li><strong>Código de barras:</strong> <?= e($produto['codigo_barras']) ?></li>
            <li><strong>Preço de venda:</strong> <?= e(moeda($produto['preco_venda'])) ?></li>
            <li><strong>Estoque atual:</strong> <?= (int) $produto['qtd_atual'] ?> unidade(s)</li>
        </ul>

        <form action="produto_excluir.php" method="post" class="d-flex gap-2">
            <input type="hidden" name="id" value="<?= (int) $produto['id_produto'] ?>">
            <button type="submit" class="btn btn-danger">Sim, excluir</button>
            <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</div>
<?php require __DIR__ . '/rodape.php'; ?>