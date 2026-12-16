<?php
declare(strict_types=1);

const SEGMENTOS = [
    'Mercearia',
    'Hortifruti',
    'Açougue e Frios',
    'Laticínios',
    'Padaria e Confeitaria',
    'Bebidas',
    'Limpeza',
    'Higiene e Perfumaria',
    'Utilidades e Outros',
];

const UFS = [
    'AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO',
    'MA', 'MT', 'MS', 'MG', 'PA', 'PB', 'PR', 'PE', 'PI',
    'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO',
];

/**
 * Valida o formulário de Produto.
 * Devolve [dados prontos para o banco, erros por campo].
 */
function validar_produto(PDO $pdo, array $post, ?int $idAtual = null): array
{
    $erros = [];

    // Nome: obrigatório, 2 a 100 caracteres
    $nome = limpar($post['nome'] ?? '');
    if (mb_strlen($nome) < 2 || mb_strlen($nome) > 100) {
        $erros['nome'] = 'Informe o nome do produto (de 2 a 100 caracteres).';
    }

    // Descrição: opcional, até 250 caracteres; vazio vira NULL
    $descricao = limpar($post['descricao'] ?? '');
    if ($descricao === '') {
        $descricao = null;
    } elseif (mb_strlen($descricao) > 250) {
        $erros['descricao'] = 'A descrição pode ter no máximo 250 caracteres.';
    }

    // Código de barras: obrigatório, 3 a 15 caracteres, único no banco
    $codigoBarras = preg_replace('/\s+/', '', trim((string) ($post['codigo_barras'] ?? ''))) ?? '';
    if (!preg_match('/^[A-Za-z0-9]{3,15}$/', $codigoBarras)) {
        $erros['codigo_barras'] = 'Código de barras inválido (use de 3 a 15 letras ou números, sem espaços).';
    } else {
        $sql = 'SELECT COUNT(*) FROM Produto WHERE codigo_barras = :cb'
             . ($idAtual !== null ? ' AND id_produto <> :id' : '');
        $stmt = $pdo->prepare($sql);
        $params = ['cb' => $codigoBarras];
        if ($idAtual !== null) {
            $params['id'] = $idAtual;
        }
        $stmt->execute($params);
        if ((int) $stmt->fetchColumn() > 0) {
            $erros['codigo_barras'] = 'Já existe outro produto cadastrado com esse código de barras.';
        }
    }

    // Preço de custo: aceita vírgula ou ponto, de 0 a 99999999,99
    $precoCusto = str_replace(',', '.', limpar($post['preco_custo'] ?? ''));
    if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $precoCusto)) {
        $erros['preco_custo'] = 'Preço de custo inválido. Exemplo: 12,50.';
    }

    // Preço de venda: aceita vírgula ou ponto, de 0 a 99999999,99
    $precoVenda = str_replace(',', '.', limpar($post['preco_venda'] ?? ''));
    if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $precoVenda)) {
        $erros['preco_venda'] = 'Preço de venda inválido. Exemplo: 18,90.';
    }

    // Quantidade atual: inteiro >= 0
    $qtdAtual = filter_var($post['qtd_atual'] ?? '', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0, 'max_range' => 1000000],
    ]);
    if ($qtdAtual === false) {
        $erros['qtd_atual'] = 'Quantidade atual deve ser um número inteiro maior ou igual a 0.';
    }

    // Quantidade mínima: inteiro >= 0
    $qtdMinima = filter_var($post['qtd_minima'] ?? '', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0, 'max_range' => 1000000],
    ]);
    if ($qtdMinima === false) {
        $erros['qtd_minima'] = 'Quantidade mínima deve ser um número inteiro maior ou igual a 0.';
    }

    $dados = [
        'nome'          => $nome,
        'descricao'     => $descricao,
        'preco_venda'   => $precoVenda,
        'codigo_barras' => $codigoBarras,
        'qtd_minima'    => $qtdMinima,
        'qtd_atual'     => $qtdAtual,
        'preco_custo'   => $precoCusto,
    ];

    return [$dados, $erros];
}

/**
 * Valida o formulário de Fornecedor.
 * Devolve [dados prontos para o banco, erros por campo].
 */
function validar_fornecedor(PDO $pdo, array $post, ?int $idAtual = null): array
{
    $erros = [];

    // Nome / Razão Social: obrigatório, 2 a 100 caracteres
    $nome = limpar($post['nome'] ?? '');
    if (mb_strlen($nome) < 2 || mb_strlen($nome) > 100) {
        $erros['nome'] = 'Informe o nome do fornecedor (de 2 a 100 caracteres).';
    }

    // CNPJ: 14 dígitos, formatado e único no banco
    $cnpjDigitos = apenas_digitos((string) ($post['cnpj'] ?? ''));
    $cnpjFormatado = formatar_cnpj($cnpjDigitos);
    if (strlen($cnpjDigitos) !== 14) {
        $erros['cnpj'] = 'Informe um CNPJ válido com 14 dígitos.';
    } else {
        $sql = 'SELECT COUNT(*) FROM Fornecedor WHERE cnpj = :cnpj'
             . ($idAtual !== null ? ' AND id_fornecedor <> :id' : '');
        $stmt = $pdo->prepare($sql);
        $params = ['cnpj' => $cnpjFormatado];
        if ($idAtual !== null) {
            $params['id'] = $idAtual;
        }
        $stmt->execute($params);
        if ((int) $stmt->fetchColumn() > 0) {
            $erros['cnpj'] = 'Já existe um fornecedor cadastrado com esse CNPJ.';
        }
    }

    // Segmento: obrigatório, 2 a 100 caracteres
    $segmento = limpar($post['segmento'] ?? '');
    if (mb_strlen($segmento) < 2 || mb_strlen($segmento) > 100) {
        $erros['segmento'] = 'Escolha ou informe o segmento do fornecedor.';
    }

    // Telefone: opcional, até 15 caracteres
    $telefone = limpar($post['telefone'] ?? '');
    if ($telefone === '') {
        $telefone = null;
    } elseif (mb_strlen($telefone) > 15) {
        $erros['telefone'] = 'O telefone deve ter no máximo 15 caracteres (ex: (77) 99999-0000).';
    }

    // CEP: obrigatório, 8 dígitos
    $cepDigitos = apenas_digitos((string) ($post['cep'] ?? ''));
    $cepFormatado = formatar_cep($cepDigitos);
    if (strlen($cepDigitos) !== 8) {
        $erros['cep'] = 'Informe um CEP válido com 8 dígitos.';
    }

    // Logradouro: obrigatório, 2 a 100 caracteres
    $logradouro = limpar($post['logradouro'] ?? '');
    if (mb_strlen($logradouro) < 2 || mb_strlen($logradouro) > 100) {
        $erros['logradouro'] = 'Informe o logradouro (de 2 a 100 caracteres).';
    }

    // Número: SMALLINT (1 a 32767)
    $numero = filter_var($post['numero'] ?? '', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 32767],
    ]);
    if ($numero === false) {
        $erros['numero'] = 'Informe um número válido (entre 1 e 32767).';
    }

    // Bairro: obrigatório, 2 a 100 caracteres
    $bairro = limpar($post['bairro'] ?? '');
    if (mb_strlen($bairro) < 2 || mb_strlen($bairro) > 100) {
        $erros['bairro'] = 'Informe o bairro (de 2 a 100 caracteres).';
    }

    // Cidade: obrigatório, 2 a 150 caracteres
    $cidade = limpar($post['cidade'] ?? '');
    if (mb_strlen($cidade) < 2 || mb_strlen($cidade) > 150) {
        $erros['cidade'] = 'Informe a cidade (de 2 a 150 caracteres).';
    }

    // UF: obrigatório, 2 letras válidas
    $uf = mb_strtoupper(limpar($post['uf'] ?? ''));
    if (!in_array($uf, UFS, true)) {
        $erros['uf'] = 'Selecione uma UF válida.';
    }

    $dados = [
        'telefone'   => $telefone,
        'logradouro' => $logradouro,
        'bairro'     => $bairro,
        'cidade'     => $cidade,
        'numero'     => $numero,
        'cep'        => $cepFormatado,
        'uf'         => $uf,
        'segmento'   => $segmento,
        'cnpj'       => $cnpjFormatado,
        'nome'       => $nome,
    ];

    return [$dados, $erros];
}