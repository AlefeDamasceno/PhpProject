<?php

date_default_timezone_set('America/Sao_Paulo');

$file = __DIR__ . '/produtos.json';
function carregarProdutos($file) {
    if (!file_exists($file)) {
        file_put_contents($file, "[]");
    }
    $raw = file_get_contents($file);
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function salvarProdutos($file, $produtos) {
    $json = json_encode($produtos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents($file, $json, LOCK_EX);
}

$produtosJson = file_get_contents($file);
$produtos = json_decode($produtosJson, true);
function totalProdutos($produtos){
    $total = 0;
    foreach ($produtos as $produto){
        $total += $produto['preco'];
    }
    return $total;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $preco = (float) str_replace(',', '.', $_POST['preco']);
    $categoria = trim($_POST['categoria']);

    if ($nome && $preco >= 0) {
        $produtos = carregarProdutos($file);
        $produtos[] = [
            'id'        => uniqid(),
            'nome'      => $nome,
            'preco'     => $preco,
            'categoria' => $categoria,
            'criadoEm'  => date('d/m/Y H:i')
        ];
        salvarProdutos($file, $produtos);
        header("Location: index.php");
        exit;
    }
}

$produtos = carregarProdutos($file);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Cadastro de Produtos</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="container">
    <h1>Sistema de Cadastro de Produtos</h1>

    <section class="card">
      <h2>Novo Produto</h2>
      <form method="POST" class="form-grid">
        <label><strong>Nome</strong> <input type="text" name="nome" required></label>
        <label><strong>Preço (R$)</strong> <input type="number" step="0.01" min="0" name="preco" required></label>
        <label><strong>Categoria</strong> <input type="text" name="categoria"></label>
        <button type="submit">Cadastrar</button>
      </form>
    </section>

    <section class="card">
      <h2>Produtos Cadastrados</h2>
      <?php if (empty($produtos)): ?>
        <p class="muted">Nenhum produto cadastrado ainda.</p>
      <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>Nome</th>
              <th>Categoria</th>
              <th>Preço</th>
              <th>Criado em</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach (array_reverse($produtos) as $p): ?>
              <tr>
                <td><?= htmlspecialchars($p['nome']) ?></td>
                <td><?= htmlspecialchars($p['categoria']) ?></td>
                <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
                <td><?= htmlspecialchars($p['criadoEm']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <section class="card total-produtos">
            <h2><strong>Valor Total:</strong></h2>
            <strong>
                <p id="total">R$ <?= number_format(totalProdutos($produtos), 2, ',', '.') ?></p>
            </strong>
        </section>
      <?php endif; ?>
    </section>
  </main>
</body>
</html>
