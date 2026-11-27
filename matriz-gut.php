<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Matriz GUT · BeeWise</title>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/nav.php'; ?>
<main>
  <section class="wrap section">
    <a class="back" href="ferramentas.php">← Ferramentas</a>
    <h1>Matriz GUT</h1>

    <!-- EXPLICAÇÃO -->
    <div class="card explain">
      <p>A Matriz GUT ajuda a decidir <strong>qual problema resolver primeiro</strong>.</p>
      <ul>
        <li><strong>G (Gravidade):</strong> quão grave é o problema (1 a 5)</li>
        <li><strong>U (Urgência):</strong> quão urgente é (1 a 5)</li>
        <li><strong>T (Tendência):</strong> se tende a piorar (1 a 5)</li>
      </ul>
      <p>O resultado é <strong>G × U × T</strong>. Quanto maior o número, maior a prioridade.</p>
    </div>

    <div class="tools">
      <button class="btn" type="button" onclick="adicionar()">+ Adicionar problema</button>
    </div>

    <div class="card table-wrap" style="padding:0.75rem">
      <table class="tool-table" id="tabela">
        <thead>
          <tr>
            <th>Problema</th>
            <th>G</th>
            <th>U</th>
            <th>T</th>
            <th>GUT</th>
            <th></th>
          </tr>
        </thead>
        <tbody id="corpo"></tbody>
      </table>
    </div>

    <div class="card priority-list" id="lista" style="display:none;margin-top:1rem"></div>
  </section>
</main>
<?php include 'includes/footer.php'; ?>

<script>
// Lista de problemas (começa vazia)
var problemas = [];

// Cria as opções 1 a 5 do select
function opcoes(valorAtual) {
  var html = '';
  for (var n = 1; n <= 5; n++) {
    if (n === valorAtual) {
      html += '<option value="' + n + '" selected>' + n + '</option>';
    } else {
      html += '<option value="' + n + '">' + n + '</option>';
    }
  }
  return html;
}

// Desenha a tabela na tela
function desenhar() {
  var corpo = document.getElementById('corpo');
  var html = '';

  // Se não tiver nenhum problema
  if (problemas.length === 0) {
    html = '<tr><td colspan="6" class="muted">Nenhum problema ainda. Clique em Adicionar.</td></tr>';
  }

  // Monta uma linha para cada problema
  for (var i = 0; i < problemas.length; i++) {
    var p = problemas[i];
    var resultado = p.g * p.u * p.t;

    html += '<tr>';
    html += '<td><input class="cell-input" value="' + p.nome + '" onchange="mudarNome(' + i + ', this.value)" placeholder="Ex.: atraso na entrega"></td>';
    html += '<td><select class="cell-select" onchange="mudarNota(' + i + ', \'g\', this.value)">' + opcoes(p.g) + '</select></td>';
    html += '<td><select class="cell-select" onchange="mudarNota(' + i + ', \'u\', this.value)">' + opcoes(p.u) + '</select></td>';
    html += '<td><select class="cell-select" onchange="mudarNota(' + i + ', \'t\', this.value)">' + opcoes(p.t) + '</select></td>';
    html += '<td style="font-weight:800;color:var(--navy)">' + resultado + '</td>';
    html += '<td><button class="btn danger" type="button" onclick="remover(' + i + ')">Remover</button></td>';
    html += '</tr>';
  }

  corpo.innerHTML = html;
  mostrarPrioridade();
}

// Mostra a ordem de prioridade
function mostrarPrioridade() {
  var lista = document.getElementById('lista');

  // Copia e ordena do maior GUT para o menor
  var ordenados = problemas.slice();
  ordenados.sort(function (a, b) {
    return (b.g * b.u * b.t) - (a.g * a.u * a.t);
  });

  // Só mostra se tiver algum nome preenchido
  var temNome = false;
  var html = '<strong>Ordem de prioridade</strong><ol>';
  for (var i = 0; i < ordenados.length; i++) {
    if (ordenados[i].nome.trim() !== '') {
      temNome = true;
      var pontos = ordenados[i].g * ordenados[i].u * ordenados[i].t;
      html += '<li>' + ordenados[i].nome + ' — ' + pontos + ' pontos</li>';
    }
  }
  html += '</ol>';

  if (temNome) {
    lista.innerHTML = html;
    lista.style.display = 'block';
  } else {
    lista.style.display = 'none';
  }
}

// Adiciona um problema novo
function adicionar() {
  problemas.push({ nome: '', g: 3, u: 3, t: 3 });
  desenhar();
}

// Remove um problema
function remover(indice) {
  problemas.splice(indice, 1);
  desenhar();
}

// Muda o nome do problema
function mudarNome(indice, valor) {
  problemas[indice].nome = valor;
  mostrarPrioridade();
}

// Muda uma nota (G, U ou T)
function mudarNota(indice, campo, valor) {
  problemas[indice][campo] = Number(valor);
  desenhar();
}

// Começa com 1 linha
adicionar();
</script>
</body>
</html>


