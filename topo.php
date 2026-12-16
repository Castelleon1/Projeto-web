<?php
/* Variáveis esperadas: $titulo, $paginaAtiva ('produtos' ou 'fornecedores') */
$paginaAtiva = $paginaAtiva ?? 'produtos';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> | Mercadinho São Miguel</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="estilo.css">
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-md navbar-mercado mb-4 py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 text-white text-decoration-none" href="index.php">
            <span class="marca-icone"><i class="bi bi-basket2-fill"></i></span>
            <span class="d-flex flex-column lh-sm">
                <span class="fw-bold fs-5">Mercadinho São Miguel</span>
                <span class="marca-subtitulo">Controle de Estoque &amp; Parceiros</span>
            </span>
        </a>

        <div class="navbar-nav nav-mercado flex-row gap-2 mt-2 mt-md-0">
            <a class="nav-link <?= $paginaAtiva === 'produtos' ? 'active' : '' ?>" href="index.php">
                <i class="bi bi-box-seam me-1"></i> Produtos
            </a>
            <a class="nav-link <?= $paginaAtiva === 'fornecedores' ? 'active' : '' ?>" href="fornecedores.php">
                <i class="bi bi-truck me-1"></i> Fornecedores
            </a>
        </div>
    </div>
</nav>
<main class="container pb-5 flex-grow-1">