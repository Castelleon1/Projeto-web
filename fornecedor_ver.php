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

$fornecedor = fornecedor_buscar(conectar(), $id);
if ($fornecedor === null) {
    redirecionar('fornecedores.php?msg=inexistente');
}

$titulo      = 'Detalhes do fornecedor';
$paginaAtiva = 'fornecedores';
require __DIR__ . '/topo.php';
?>
<div class="card card-mercado mx-auto" style="max-width: 680px;">
    <div class="card-header card-header-mercado fs-5 d-flex justify-content-between align-items-center">
        <span><?= e($fornecedor['nome']) ?></span>
        <span class="badge badge-segmento"><?= e($fornecedor['segmento']) ?></span>
    </div>
    <div class="card-body p-4">
        <dl class="row mb-0">
            <dt class="col-sm-4">Código interno</dt>
            <dd class="col-sm-8">#<?= (int) $fornecedor['id_fornecedor'] ?></dd>

            <dt class="col-sm-4">CNPJ</dt>
            <dd class="col-sm-8"><span class="codigo-barras"><?= e($fornecedor['cnpj']) ?></span></dd>

            <dt class="col-sm-4">Segmento</dt>
            <dd class="col-sm-8"><?= e($fornecedor['segmento']) ?></dd>

            <dt class="col-sm-4">Telefone</dt>
            <dd class="col-sm-8">
                <?= $fornecedor['telefone'] === null
                    ? '<span class="text-muted">não informado</span>'
                    : e($fornecedor['telefone']) ?>
            </dd>

            <dt class="col-sm-4">Endereço</dt>
            <dd class="col-sm-8">
                <?= e($fornecedor['logradouro']) ?>, nº <?= (int) $fornecedor['numero'] ?> —
                Bairro <?= e($fornecedor['bairro']) ?>
            </dd>

            <dt class="col-sm-4">Cidade / UF</dt>
            <dd class="col-sm-8"><?= e($fornecedor['cidade']) ?> / <?= e($fornecedor['uf']) ?></dd>

            <dt class="col-sm-4">CEP</dt>
            <dd class="col-sm-8"><?= e($fornecedor['cep']) ?></dd>
        </dl>
    </div>
    <div class="card-footer bg-white d-flex gap-2">
        <a href="fornecedores.php" class="btn btn-outline-secondary">Voltar</a>
        <a href="fornecedor_editar.php?id=<?= (int) $fornecedor['id_fornecedor'] ?>" class="btn btn-mercado">Editar</a>
    </div>
</div>
<?php require __DIR__ . '/rodape.php'; ?>