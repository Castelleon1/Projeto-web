<?php
declare(strict_types=1);

/* ==========================================================================
   PRODUTOS
   ========================================================================== */

/** Totais para os cartões do painel de produtos. */
function produto_resumo(PDO $pdo): array
{
    $sql = 'SELECT COUNT(*)                                                       AS total,
                   COALESCE(SUM(preco_venda * qtd_atual), 0)                      AS valor_estoque,
                   COALESCE(SUM(CASE WHEN qtd_atual <= qtd_minima THEN 1 ELSE 0 END), 0) AS estoque_baixo
              FROM Produto';

    return $pdo->query($sql)->fetch();
}

/** Lista produtos com busca opcional por nome ou código de barras. */
function produto_listar(PDO $pdo, string $busca = ''): array
{
    $sql = 'SELECT id_produto, nome, descricao, preco_venda, codigo_barras,
                   qtd_minima, qtd_atual, preco_custo
              FROM Produto
             WHERE nome LIKE :busca_nome
                OR codigo_barras LIKE :busca_cb
             ORDER BY nome';

    $stmt = $pdo->prepare($sql);
    $termo = '%' . $busca . '%';
    $stmt->execute([
        'busca_nome' => $termo,
        'busca_cb'   => $termo,
    ]);

    return $stmt->fetchAll();
}

/** Busca um produto pelo ID. Devolve null se não existir. */
function produto_buscar(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM Produto WHERE id_produto = :id');
    $stmt->execute(['id' => $id]);
    $linha = $stmt->fetch();

    return $linha === false ? null : $linha;
}

/** CREATE Produto */
function produto_inserir(PDO $pdo, array $dados): int
{
    $sql = 'INSERT INTO Produto (nome, descricao, preco_venda, codigo_barras, qtd_minima, qtd_atual, preco_custo)
            VALUES (:nome, :descricao, :preco_venda, :codigo_barras, :qtd_minima, :qtd_atual, :preco_custo)';

    $pdo->prepare($sql)->execute($dados);

    return (int) $pdo->lastInsertId();
}

/** UPDATE Produto */
function produto_atualizar(PDO $pdo, int $id, array $dados): void
{
    $sql = 'UPDATE Produto
               SET nome          = :nome,
                   descricao     = :descricao,
                   preco_venda   = :preco_venda,
                   codigo_barras = :codigo_barras,
                   qtd_minima    = :qtd_minima,
                   qtd_atual     = :qtd_atual,
                   preco_custo   = :preco_custo
             WHERE id_produto = :id';

    $pdo->prepare($sql)->execute($dados + ['id' => $id]);
}

/** DELETE Produto: true se apagou alguma linha. */
function produto_excluir(PDO $pdo, int $id): bool
{
    $stmt = $pdo->prepare('DELETE FROM Produto WHERE id_produto = :id');
    $stmt->execute(['id' => $id]);

    return $stmt->rowCount() > 0;
}

/* ==========================================================================
   FORNECEDORES
   ========================================================================== */

/** Totais para os cartões do painel de fornecedores. */
function fornecedor_resumo(PDO $pdo): array
{
    $sql = 'SELECT COUNT(*)                  AS total,
                   COUNT(DISTINCT segmento)  AS segmentos,
                   COUNT(DISTINCT cidade)    AS cidades
              FROM Fornecedor';

    return $pdo->query($sql)->fetch();
}

/** Lista fornecedores com busca opcional por nome, CNPJ ou segmento. */
function fornecedor_listar(PDO $pdo, string $busca = ''): array
{
    $sql = 'SELECT id_fornecedor, nome, cnpj, segmento, telefone, cidade, uf
              FROM Fornecedor
             WHERE nome LIKE :busca_nome
                OR cnpj LIKE :busca_cnpj
                OR segmento LIKE :busca_seg
             ORDER BY nome';

    $stmt = $pdo->prepare($sql);
    $termo = '%' . $busca . '%';
    $stmt->execute([
        'busca_nome' => $termo,
        'busca_cnpj' => $termo,
        'busca_seg'  => $termo,
    ]);

    return $stmt->fetchAll();
}

/** Busca um fornecedor pelo ID. Devolve null se não existir. */
function fornecedor_buscar(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM Fornecedor WHERE id_fornecedor = :id');
    $stmt->execute(['id' => $id]);
    $linha = $stmt->fetch();

    return $linha === false ? null : $linha;
}

/** CREATE Fornecedor */
function fornecedor_inserir(PDO $pdo, array $dados): int
{
    $sql = 'INSERT INTO Fornecedor (telefone, logradouro, bairro, cidade, numero, cep, uf, segmento, cnpj, nome)
            VALUES (:telefone, :logradouro, :bairro, :cidade, :numero, :cep, :uf, :segmento, :cnpj, :nome)';

    $pdo->prepare($sql)->execute($dados);

    return (int) $pdo->lastInsertId();
}

/** UPDATE Fornecedor */
function fornecedor_atualizar(PDO $pdo, int $id, array $dados): void
{
    $sql = 'UPDATE Fornecedor
               SET telefone   = :telefone,
                   logradouro = :logradouro,
                   bairro     = :bairro,
                   cidade     = :cidade,
                   numero     = :numero,
                   cep        = :cep,
                   uf         = :uf,
                   segmento   = :segmento,
                   cnpj       = :cnpj,
                   nome       = :nome
             WHERE id_fornecedor = :id';

    $pdo->prepare($sql)->execute($dados + ['id' => $id]);
}

/** DELETE Fornecedor: true se apagou alguma linha. */
function fornecedor_excluir(PDO $pdo, int $id): bool
{
    $stmt = $pdo->prepare('DELETE FROM Fornecedor WHERE id_fornecedor = :id');
    $stmt->execute(['id' => $id]);

    return $stmt->rowCount() > 0;
}