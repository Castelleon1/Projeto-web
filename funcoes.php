<?php
declare(strict_types=1);

/** Escapa um valor para exibir dentro do HTML. */
function e(mixed $valor): string
{
    return is_scalar($valor)
        ? htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
        : '';
}

/** Manda o navegador para outra página e encerra o script. */
function redirecionar(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/** Tira espaços das pontas e espaços repetidos. Valor que não é texto vira ''. */
function limpar(mixed $valor): string
{
    if (!is_string($valor)) {
        return '';
    }
    return preg_replace('/\s+/u', ' ', trim($valor)) ?? '';
}

/** 29.9 -> "R$ 29,90" */
function moeda(mixed $valor): string
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

/** Deixa apenas dígitos em uma string. */
function apenas_digitos(string $valor): string
{
    return preg_replace('/\D+/', '', $valor) ?? '';
}

/** Formata 14 dígitos para 00.000.000/0000-00 (cabe em VARCHAR(20)). */
function formatar_cnpj(string $valor): string
{
    $d = apenas_digitos($valor);
    if (strlen($d) !== 14) {
        return $valor;
    }
    return sprintf(
        '%s.%s.%s/%s-%s',
        substr($d, 0, 2),
        substr($d, 2, 3),
        substr($d, 5, 3),
        substr($d, 8, 4),
        substr($d, 12, 2)
    );
}

/** Formata 8 dígitos para 00000-000 (cabe em VARCHAR(10)). */
function formatar_cep(string $valor): string
{
    $d = apenas_digitos($valor);
    if (strlen($d) !== 8) {
        return $valor;
    }
    return substr($d, 0, 5) . '-' . substr($d, 5, 3);
}