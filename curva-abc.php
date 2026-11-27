<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Curva ABC · BeeWise</title>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/nav.php'; ?>
<main>
  <section class="wrap section">
    <a class="back" href="ferramentas.php">← Ferramentas</a>
    <h1>Curva ABC</h1>

    <!-- EXPLICAÇÃO -->
    <div class="card explain">
      <p>A Curva ABC mostra <strong>quais produtos mais geram dinheiro</strong>.</p>
      <ul>
        <li><strong>Classe A:</strong> os mais importantes (cerca de 80% do valor)</li>
        <li><strong>Classe B:</strong> importância média (até cerca de 95%)</li>
        <li><strong>Classe C:</strong> o restante</li>
      </ul>
      <p>Você coloca nome, valor e quantidade. O site calcula o total e a classe.</p>
    </div>

    <!-- FORMULÁRIO PARA ADICIONAR -->
    <div class="card tool-card" style="margin-bottom:1rem">
      <h3>Adicionar produto</h3>
      <div class="row">
        <label class="field">Nome
          <input type="text" id="nome" placeholder="Ex.: Farinha">
        </label>
        <label class="field">Valor (R$)
          <input type="number" id="valor" step="0.01" placeholder="10.00">
        </label>
        <label class="field">Quantidade
          <input type="number" id="qtd" placeholder="5">
        </label>
      </div>
      <button class="btn" type="button" onclick="adicionar()" style="margin-top:0.75rem">Adicionar</button>
    </div>

    <div class="card table-wrap" style="padding:0.75rem">
      <table class="tool-table">
        <thead>
          <tr>
            <th>Nome</th>
            <th>Valor</th>
            <th>Qtd</th>
            <th>Total</th>
            <th>%</th>
            <th>Classe</th>
            <th></th>
          </tr>
        </thead>
        <tbody id="corpo"></tbody>
      </table>
    </div>
  </section>
</main>
<?php include 'includes/footer.php'; ?>

<script>
// Lista de produtos (começa vazia)
var produtos = [];

// Adiciona um produto
function adicionar() {
  var nome = document.getElementById('nome').value.trim();
  var valor = parseFloat(document.getElementById('valor').value);
  var qtd = parseInt(document.getElementById('qtd').value);

  // Verifica se preencheu certo
  if (nome === '' || isNaN(valor) || isNaN(qtd)) {
    alert('Preencha nome, valor e quantidade.');
    return;
  }

  produtos.push({ nome: nome, valor: valor, qtd: qtd });

  // Limpa os campos
  document.getElementById('nome').value = '';
  document.getElementById('valor').value = '';
  document.getElementById('qtd').value = '';

  desenhar();
}

// Remove um produto
function remover(indice) {
  produtos.splice(indice, 1);
  desenhar();
}

// Calcula e desenha a tabela
function desenhar() {
  var corpo = document.getElementById('corpo');

  if (produtos.length === 0) {
    corpo.innerHTML = '<tr><td colspan="7" class="muted">Nenhum produto ainda. Adicione o primeiro acima.</td></tr>';
    return;
  }

  // 1) Calcula o total de cada produto e a soma geral
  var somaGeral = 0;
  for (var i = 0; i < produtos.length; i++) {
    produtos[i].total = produtos[i].valor * produtos[i].qtd;
    somaGeral = somaGeral + produtos[i].total;
  }

  // 2) Ordena do maior total para o menor
  var ordenados = produtos.slice();
  ordenados.sort(function (a, b) {
    return b.total - a.total;
  });

  // 3) Calcula porcentagem e classe
  var acumulado = 0;
  var html = '';

  for (var i = 0; i < ordenados.length; i++) {
    var p = ordenados[i];
    var porcentagem = 0;
    if (somaGeral > 0) {
      porcentagem = (p.total / somaGeral) * 100;
    }

    var antes = acumulado;
    acumulado = acumulado + porcentagem;

    // Define a classe A, B ou C
    var classe = 'C';
    if (antes < 80) {
      classe = 'A';
    } else if (antes < 95) {
      classe = 'B';
    }

    // Descobre o índice original para o botão remover
    var indiceOriginal = produtos.indexOf(p);

    html += '<tr>';
    html += '<td>' + p.nome + '</td>';
    html += '<td>R$ ' + p.valor.toFixed(2).replace('.', ',') + '</td>';
    html += '<td>' + p.qtd + '</td>';
    html += '<td>R$ ' + p.total.toFixed(2).replace('.', ',') + '</td>';
    html += '<td>' + porcentagem.toFixed(1).replace('.', ',') + '%</td>';
    html += '<td><span class="badge ' + classe.toLowerCase() + '">' + classe + '</span></td>';
    html += '<td><button class="btn danger" type="button" onclick="remover(' + indiceOriginal + ')">Remover</button></td>';
    html += '</tr>';
  }

  corpo.innerHTML = html;
}

// Desenha a tabela vazia no início
desenhar();
</script>
</body>
</html>

