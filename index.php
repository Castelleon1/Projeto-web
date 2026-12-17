<!-- Dupla: CARLOS HENRIQUE MOREIRA DOS ANJOS
            JOÃO VICTOR CASTELLEONI BAPTISTA XAVIER
    Tema: script_mercadinho_sao_miguel.sql   PRODUTO E FORNECEDOR
-->

<?php
declare(strict_types=1);

require __DIR__ . '/funcoes.php';
require __DIR__ . '/conexao.php';
require __DIR__ . '/repositorio.php';

$busca    = trim((string) ($_GET['busca'] ?? ''));
$pdo      = conectar();
$resumo   = produto_resumo($pdo);
$produtos = produto_listar($pdo, $busca);

$mensagens = [
    'criado'      => ['tipo' => 'success', 'texto' => 'Produto cadastrado com sucesso.'],
    'atualizado'  => ['tipo' => 'success', 'texto' => 'Produto atualizado com sucesso.'],
    'excluido'    => ['tipo' => 'success', 'texto' => 'Produto excluído do catálogo.'],
    'inexistente' => ['tipo' => 'warning', 'texto' => 'Esse produto não existe mais.'],
    'vinculado'   => ['tipo' => 'danger',  'texto' => 'Não é possível excluir: o produto possui vendas ou entradas registradas.'],
];
$aviso = $mensagens[$_GET['msg'] ?? ''] ?? null;

$titulo      = 'Produtos';
$paginaAtiva = 'produtos';
require __DIR__ . '/topo.php';
?>
<?php if ($aviso !== null): ?>
    <div class="alert alert-<?= e($aviso['tipo']) ?>"><?= e($aviso['texto']) ?></div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-mercado card-kpi h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-icone"><i class="bi bi-upc-scan"></i></div>
                <div>
                    <div class="text-muted small fw-semibold">Produtos no catálogo</div>
                    <div class="fs-3 fw-bold"><?= (int) $resumo['total'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-mercado card-kpi kpi-laranja h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-icone laranja"><i class="bi bi-cash-coin"></i></div>
                <div>
                    <div class="text-muted small fw-semibold">Valor de venda em gôndola</div>
                    <div class="fs-3 fw-bold"><?= e(moeda($resumo['valor_estoque'])) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-mercado card-kpi <?= (int) $resumo['estoque_baixo'] > 0 ? 'kpi-alerta' : '' ?> h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-icone <?= (int) $resumo['estoque_baixo'] > 0 ? 'alerta' : '' ?>">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold">Itens em estoque mínimo</div>
                    <div class="fs-3 fw-bold"><?= (int) $resumo['estoque_baixo'] ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card card-mercado">
    <div class="card-header bg-white py-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <form method="get" class="d-flex gap-2">
            <input type="text" name="busca" value="<?= e($busca) ?>"
                   class="form-control" placeholder="Nome ou código de barras">
            <button class="btn btn-outline-success"><i class="bi bi-search"></i> Buscar</button>
            <?php if ($busca !== ''): ?>
                <a href="index.php" class="btn btn-outline-secondary">Limpar</a>
            <?php endif; ?>
        </form>
        <a href="produto_novo.php" class="btn btn-mercado">
            <i class="bi bi-plus-circle me-1"></i> Novo produto
        </a>
    </div>

    <?php if ($produtos === []): ?>
        <div class="card-body text-muted py-4 text-center">Nenhum produto encontrado.</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 tabela-mercado">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Produto</th>
                    <th>Cód. Barras</th>
                    <th class="text-end">Custo</th>
                    <th class="text-end">Venda</th>
                    <th class="text-center">Estoque</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($produtos as $p): ?>
                <?php $baixo = (int) $p['qtd_atual'] <= (int) $p['qtd_minima']; ?>
                <tr>
                    <td class="text-muted"><?= (int) $p['id_produto'] ?></td>
                    <td>
                        <div class="fw-semibold"><?= e($p['nome']) ?></div>
                        <?php if ($p['descricao']): ?>
                            <div class="small text-muted text-truncate" style="max-width: 280px;">
                                <?= e($p['descricao']) ?>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td><span class="codigo-barras"><?= e($p['codigo_barras']) ?></span></td>
                    <td class="text-end text-muted"><?= e(moeda($p['preco_custo'])) ?></td>
                    <td class="text-end"><span class="etiqueta-preco"><?= e(moeda($p['preco_venda'])) ?></span></td>
                    <td class="text-center">
                        <?php if ($baixo): ?>
                            <span class="badge text-bg-danger" title="Mínimo: <?= (int) $p['qtd_minima'] ?>">
                                <?= (int) $p['qtd_atual'] ?> un. (Baixo)
                            </span>
                        <?php else: ?>
                            <span class="badge text-bg-success-subtle text-success-emphasis border border-success-subtle">
                                <?= (int) $p['qtd_atual'] ?> un.
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="produto_ver.php?id=<?= (int) $p['id_produto'] ?>" class="btn btn-sm btn-outline-secondary">Ver</a>
                        <a href="produto_editar.php?id=<?= (int) $p['id_produto'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                        <a href="produto_excluir.php?id=<?= (int) $p['id_produto'] ?>" class="btn btn-sm btn-outline-danger">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/rodape.php'; ?>