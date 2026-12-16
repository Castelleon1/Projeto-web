<?php
/* Variáveis esperadas: $titulo, $acao, $botao, $valores, $erros */
$v = fn(string $campo): string => e($valores[$campo] ?? '');
$invalido = fn(string $campo): string => isset($erros[$campo]) ? ' is-invalid' : '';
$paginaAtiva = 'produtos';

require __DIR__ . '/topo.php';
?>
<div class="card card-mercado mx-auto" style="max-width: 680px;">
    <div class="card-header card-header-mercado fs-5">
        <i class="bi bi-box-seam me-1"></i> <?= e($titulo) ?>
    </div>
    <div class="card-body p-4">

        <?php if ($erros): ?>
            <div class="alert alert-danger">
                <strong>Corrija os campos abaixo:</strong>
                <ul class="mb-0">
                    <?php foreach ($erros as $mensagem): ?>
                        <li><?= e($mensagem) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= e($acao) ?>" method="post" novalidate>
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label fw-semibold" for="nome">Nome do produto</label>
                    <input type="text" id="nome" name="nome" value="<?= $v('nome') ?>"
                           class="form-control<?= $invalido('nome') ?>" placeholder="Ex: Arroz Branco Tipo 1 5kg">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold" for="codigo_barras">Código de barras</label>
                    <input type="text" id="codigo_barras" name="codigo_barras" maxlength="15"
                           value="<?= $v('codigo_barras') ?>"
                           class="form-control<?= $invalido('codigo_barras') ?>" placeholder="7891234567890">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" for="descricao">Descrição (opcional)</label>
                <textarea id="descricao" name="descricao" rows="2" maxlength="250"
                          class="form-control<?= $invalido('descricao') ?>"
                          placeholder="Marca, peso, embalagem ou observações..."><?= $v('descricao') ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold" for="preco_custo">Preço de custo (R$)</label>
                    <input type="text" id="preco_custo" name="preco_custo" value="<?= $v('preco_custo') ?>"
                           class="form-control<?= $invalido('preco_custo') ?>" placeholder="18,50">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold" for="preco_venda">Preço de venda (R$)</label>
                    <input type="text" id="preco_venda" name="preco_venda" value="<?= $v('preco_venda') ?>"
                           class="form-control<?= $invalido('preco_venda') ?>" placeholder="24,90">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold" for="qtd_atual">Quantidade atual em estoque</label>
                    <input type="number" id="qtd_atual" name="qtd_atual" min="0" value="<?= $v('qtd_atual') ?>"
                           class="form-control<?= $invalido('qtd_atual') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold" for="qtd_minima">Quantidade mínima (alerta)</label>
                    <input type="number" id="qtd_minima" name="qtd_minima" min="0" value="<?= $v('qtd_minima') ?>"
                           class="form-control<?= $invalido('qtd_minima') ?>">
                </div>
            </div>

            <div class="d-flex gap-2 pt-2">
                <button type="submit" class="btn btn-mercado"><?= e($botao) ?></button>
                <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/rodape.php'; ?>