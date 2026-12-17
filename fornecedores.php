<?php
declare(strict_types=1);

require __DIR__ . '/funcoes.php';
require __DIR__ . '/conexao.php';
require __DIR__ . '/repositorio.php';

$busca        = trim((string) ($_GET['busca'] ?? ''));
$pdo          = conectar();
$resumo       = fornecedor_resumo($pdo);
$fornecedores = fornecedor_listar($pdo, $busca);

$mensagens = [
    'criado'      => ['tipo' => 'success', 'texto' => 'Fornecedor cadastrado com sucesso.'],
    'atualizado'  => ['tipo' => 'success', 'texto' => 'Fornecedor atualizado com sucesso.'],
    'excluido'    => ['tipo' => 'success', 'texto' => 'Fornecedor excluído.'],
    'inexistente' => ['tipo' => 'warning', 'texto' => 'Esse fornecedor não existe mais.'],
    'vinculado'   => ['tipo' => 'danger',  'texto' => 'Não é possível excluir: existem entradas de mercadoria vinculadas a este fornecedor.'],
];
$aviso = $mensagens[$_GET['msg'] ?? ''] ?? null;

$titulo      = 'Fornecedores';
$paginaAtiva = 'fornecedores';
require __DIR__ . '/topo.php';
?>
<?php if ($aviso !== null): ?>
    <div class="alert alert-<?= e($aviso['tipo']) ?>"><?= e($aviso['texto']) ?></div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-mercado card-kpi h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-icone"><i class="bi bi-truck"></i></div>
                <div>
                    <div class="text-muted small fw-semibold">Fornecedores ativos</div>
                    <div class="fs-3 fw-bold"><?= (int) $resumo['total'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-mercado card-kpi kpi-laranja h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-icone laranja"><i class="bi bi-tags"></i></div>
                <div>
                    <div class="text-muted small fw-semibold">Segmentos atendidos</div>
                    <div class="fs-3 fw-bold"><?= (int) $resumo['segmentos'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-mercado card-kpi h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-icone"><i class="bi bi-geo-alt"></i></div>
                <div>
                    <div class="text-muted small fw-semibold">Cidades de origem</div>
                    <div class="fs-3 fw-bold"><?= (int) $resumo['cidades'] ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card card-mercado">
    <div class="card-header bg-white py-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <form method="get" class="d-flex gap-2">
            <input type="text" name="busca" value="<?= e($busca) ?>"
                   class="form-control" placeholder="Nome, CNPJ ou segmento">
            <button class="btn btn-outline-success"><i class="bi bi-search"></i> Buscar</button>
            <?php if ($busca !== ''): ?>
                <a href="fornecedores.php" class="btn btn-outline-secondary">Limpar</a>
            <?php endif; ?>
        </form>
        <a href="fornecedor_novo.php" class="btn btn-destaque">
            <i class="bi bi-plus-circle me-1"></i> Novo fornecedor
        </a>
    </div>

    <?php if ($fornecedores === []): ?>
        <div class="card-body text-muted py-4 text-center">Nenhum fornecedor encontrado.</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 tabela-mercado">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Fornecedor</th>
                    <th>CNPJ</th>
                    <th>Segmento</th>
                    <th>Telefone</th>
                    <th>Cidade / UF</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($fornecedores as $f): ?>
                <tr>
                    <td class="text-muted"><?= (int) $f['id_fornecedor'] ?></td>
                    <td class="fw-semibold"><?= e($f['nome']) ?></td>
                    <td><span class="codigo-barras"><?= e($f['cnpj']) ?></span></td>
                    <td><span class="badge badge-segmento"><?= e($f['segmento']) ?></span></td>
                    <td><?= $f['telefone'] ? e($f['telefone']) : '<span class="text-muted">—</span>' ?></td>
                    <td><?= e($f['cidade']) ?> / <?= e($f['uf']) ?></td>
                    <td class="text-end text-nowrap">
                        <a href="fornecedor_ver.php?id=<?= (int) $f['id_fornecedor'] ?>" class="btn btn-sm btn-outline-secondary">Ver</a>
                        <a href="fornecedor_editar.php?id=<?= (int) $f['id_fornecedor'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                        <a href="fornecedor_excluir.php?id=<?= (int) $f['id_fornecedor'] ?>" class="btn btn-sm btn-outline-danger">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/rodape.php'; ?>