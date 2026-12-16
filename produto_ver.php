<?php
declare(strict_types=1);

require __DIR__ . '/funcoes.php';
require __DIR__ . '/conexao.php';
require __DIR__ . '/repositorio.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('Identificador inválido.');
}

$produto = produto_buscar(conectar(), $id);
if ($produto === null) {
    redirecionar('index.php?msg=inexistente');
}

$lucroUnit = (float) $produto['preco_venda'] - (float) $produto['preco_custo'];
$baixo     = (int) $produto['qtd_atual'] <= (int) $produto['qtd_minima'];

$titulo      = 'Detalhes do produto';
$paginaAtiva = 'produtos';
require __DIR__ . '/topo.php';
?>
<div class="card card-mercado mx-auto" style="max-width: 680px;">
    <div class="card-header card-header-mercado fs-5 d-flex justify-content-between align-items-center">
        <span><?= e($produto['nome']) ?></span>
        <span class="codigo-barras"><?= e($produto['codigo_barras']) ?></span>
    </div>
    <div class="card-body p-4">
        <dl class="row mb-0">
            <dt class="col-sm-4">Código interno</dt>
            <dd class="col-sm-8">#<?= (int) $produto['id_produto'] ?></dd>

            <dt class="col-sm-4">Descrição</dt>
            <dd class="col-sm-8">
                <?= $produto['descricao'] === null
                    ? '<span class="text-muted">não informada</span>'
                    : e($produto['descricao']) ?>
            </dd>

            <dt class="col-sm-4">Preço de custo</dt>
            <dd class="col-sm-8"><?= e(moeda($produto['preco_custo'])) ?></dd>

            <dt class="col-sm-4">Preço de venda</dt>
            <dd class="col-sm-8"><span class="etiqueta-preco"><?= e(moeda($produto['preco_venda'])) ?></span></dd>

            <dt class="col-sm-4">Margem unitária</dt>
            <dd class="col-sm-8"><?= e(moeda($lucroUnit)) ?></dd>

            <dt class="col-sm-4">Estoque atual</dt>
            <dd class="col-sm-8">
                <?= (int) $produto['qtd_atual'] ?> unidade(s)
                <?php if ($baixo): ?>
                    <span class="badge text-bg-danger ms-2">Abaixo ou no mínimo</span>
                <?php endif; ?>
            </dd>

            <dt class="col-sm-4">Estoque mínimo</dt>
            <dd class="col-sm-8"><?= (int) $produto['qtd_minima'] ?> unidade(s)</dd>
        </dl>
    </div>
    <div class="card-footer bg-white d-flex gap-2">
        <a href="index.php" class="btn btn-outline-secondary">Voltar</a>
        <a href="produto_editar.php?id=<?= (int) $produto['id_produto'] ?>" class="btn btn-mercado">Editar</a>
    </div>
</div>
<?php require __DIR__ . '/rodape.php'; ?>