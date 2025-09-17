<?php
include "conexao.php";
$stmt = $pdo->query("SELECT * FROM produtos");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produtos - Sabor 2024</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f3f3; text-align: center; }
        table { margin: 20px auto; border-collapse: collapse; width: 80%; background: white; }
        th, td { border: 1px solid #ccc; padding: 12px; }
        th { background: #004aad; color: white; }
        a { text-decoration: none; padding: 6px 12px; border-radius: 5px; }
        .btn-remover { background: red; color: white; }
        .btn-alterar { background: orange; color: white; }
        .btn-cadastrar { background: green; color: white; margin: 20px; display: inline-block; }
    </style>
</head>
<body>
    <h1>🍎 Produtos Cadastrados</h1>
    <a class="btn-cadastrar" href="cadastrar.php">+ Cadastrar Produto</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Preço</th>
            <th>Ações</th>
        </tr>
        <?php foreach ($produtos as $p): ?>
            <tr>
                <td><?= $p["id"] ?></td>
                <td><?= $p["nome"] ?></td>
                <td><?= $p["descricao"] ?></td>
                <td>R$ <?= number_format($p["preco"], 2, ',', '.') ?></td>
                <td>
                    <a class="btn-remover" href="remover.php?id=<?= $p['id'] ?>">Remover</a>
                    <a class="btn-alterar" href="alterar.php?id=<?= $p['id'] ?>">Alterar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
