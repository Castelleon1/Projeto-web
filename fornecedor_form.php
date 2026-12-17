<?php
/* Variáveis esperadas: $titulo, $acao, $botao, $valores, $erros */
$v = fn(string $campo): string => e($valores[$campo] ?? '');
$invalido = fn(string $campo): string => isset($erros[$campo]) ? ' is-invalid' : '';
$paginaAtiva = 'fornecedores';

require __DIR__ . '/topo.php';
?>
<div class="card card-mercado mx-auto" style="max-width: 760px;">
    <div class="card-header card-header-mercado fs-5">
        <i class="bi bi-truck me-1"></i> <?= e($titulo) ?>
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
            <h6 class="text-uppercase text-muted fw-bold small mb-3">Dados da empresa</h6>

            <div class="row">
                <div class="col-md-7 mb-3">
                    <label class="form-label fw-semibold" for="nome">Nome / Razão Social</label>
                    <input type="text" id="nome" name="nome" value="<?= $v('nome') ?>"
                           class="form-control<?= $invalido('nome') ?>" placeholder="Ex: Distribuidora Bahia Alimentos Ltda">
                </div>
                <div class="col-md-5 mb-3">
                    <label class="form-label fw-semibold" for="cnpj">CNPJ</label>
                    <input type="text" id="cnpj" name="cnpj" maxlength="20" value="<?= $v('cnpj') ?>"
                           class="form-control<?= $invalido('cnpj') ?>" placeholder="00.000.000/0001-00">
                </div>
            </div>

            <div class="row">
                <div class="col-md-7 mb-3">
                    <label class="form-label fw-semibold" for="segmento">Segmento</label>
                    <select id="segmento" name="segmento" class="form-select<?= $invalido('segmento') ?>">
                        <option value="">Selecione...</option>
                        <?php foreach (SEGMENTOS as $seg): ?>
                            <option value="<?= e($seg) ?>"
                                <?= ($valores['segmento'] ?? '') === $seg ? 'selected' : '' ?>>
                                <?= e($seg) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-5 mb-3">
                    <label class="form-label fw-semibold" for="telefone">Telefone (opcional)</label>
                    <input type="text" id="telefone" name="telefone" maxlength="15" value="<?= $v('telefone') ?>"
                           class="form-control<?= $invalido('telefone') ?>" placeholder="(77) 3421-0000">
                </div>
            </div>

            <hr class="my-3">
            <h6 class="text-uppercase text-muted fw-bold small mb-3">Endereço</h6>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold" for="cep">CEP</label>
                    <input type="text" id="cep" name="cep" maxlength="10" value="<?= $v('cep') ?>"
                           class="form-control<?= $invalido('cep') ?>" placeholder="45000-000">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold" for="logradouro">Logradouro</label>
                    <input type="text" id="logradouro" name="logradouro" value="<?= $v('logradouro') ?>"
                           class="form-control<?= $invalido('logradouro') ?>" placeholder="Av. Integração">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label fw-semibold" for="numero">Número</label>
                    <input type="number" id="numero" name="numero" min="1" max="32767" value="<?= $v('numero') ?>"
                           class="form-control<?= $invalido('numero') ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-5 mb-3">
                    <label class="form-label fw-semibold" for="bairro">Bairro</label>
                    <input type="text" id="bairro" name="bairro" value="<?= $v('bairro') ?>"
                           class="form-control<?= $invalido('bairro') ?>">
                </div>
                <div class="col-md-5 mb-3">
                    <label class="form-label fw-semibold" for="cidade">Cidade</label>
                    <input type="text" id="cidade" name="cidade" value="<?= $v('cidade') ?>"
                           class="form-control<?= $invalido('cidade') ?>">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label fw-semibold" for="uf">UF</label>
                    <select id="uf" name="uf" class="form-select<?= $invalido('uf') ?>">
                        <option value="">--</option>
                        <?php foreach (UFS as $sigla): ?>
                            <option value="<?= e($sigla) ?>"
                                <?= mb_strtoupper((string) ($valores['uf'] ?? '')) === $sigla ? 'selected' : '' ?>>
                                <?= e($sigla) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="d-flex gap-2 pt-2">
                <button type="submit" class="btn btn-mercado"><?= e($botao) ?></button>
                <a href="fornecedores.php" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/rodape.php'; ?>