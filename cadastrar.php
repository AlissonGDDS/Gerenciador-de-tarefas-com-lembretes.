<?php
include "conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST["nome"];
    $descricao = $_POST["descricao"];
    $preco = $_POST["preco"];

    $stmt = $pdo->prepare("INSERT INTO produtos (nome, descricao, preco) VALUES (?, ?, ?)");
    $stmt->execute([$nome, $descricao, $preco]);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f3f3; text-align: center; }
        form { background: white; padding: 20px; margin: 40px auto; width: 400px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        input, textarea { width: 90%; padding: 10px; margin: 8px 0; border-radius: 5px; border: 1px solid #ccc; }
        button { padding: 10px 20px; background: green; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: darkgreen; }
        a { display: inline-block; margin-top: 15px; color: #004aad; }
    </style>
</head>
<body>
    <h1>+ Cadastrar Produto</h1>
    <form method="POST">
        <input type="text" name="nome" placeholder="Nome do produto" required><br>
        <textarea name="descricao" placeholder="Descrição" required></textarea><br>
        <input type="number" step="0.01" name="preco" placeholder="Preço" required><br>
        <button type="submit">Salvar</button>
    </form>
    <a href="index.php">⬅ Voltar</a>
</body>
</html>
