<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Canvas BMG · BeeWise</title>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/nav.php'; ?>
<main>
  <section class="wrap section">
    <a class="back" href="ferramentas.php">← Ferramentas</a>
    <h1>Canvas BMG</h1>

    <!-- EXPLICAÇÃO -->
    <div class="card explain">
      <p>O Canvas BMG é um <strong>mapa do seu negócio em uma página</strong>.</p>
      <p>São 9 blocos. Escreva frases curtas sobre o seu comércio em cada um.</p>
    </div>

    <div class="bmg-grid">
      <div class="card bmg-block">
        <label>
          <span>Parcerias principais</span>
          <span class="hint">Quem ajuda o seu negócio?</span>
          <textarea placeholder="Ex.: fornecedores, parceiros..."></textarea>
        </label>
      </div>
      <div class="card bmg-block">
        <label>
          <span>Atividades principais</span>
          <span class="hint">O que você faz no dia a dia?</span>
          <textarea placeholder="Ex.: produzir, vender, entregar..."></textarea>
        </label>
      </div>
      <div class="card bmg-block">
        <label>
          <span>Recursos principais</span>
          <span class="hint">O que você precisa ter?</span>
          <textarea placeholder="Ex.: estoque, equipamentos, pessoas..."></textarea>
        </label>
      </div>
      <div class="card bmg-block">
        <label>
          <span>Proposta de valor</span>
          <span class="hint">Por que o cliente escolhe você?</span>
          <textarea placeholder="Ex.: preço bom, qualidade, atendimento..."></textarea>
        </label>
      </div>
      <div class="card bmg-block">
        <label>
          <span>Relacionamento</span>
          <span class="hint">Como você trata o cliente?</span>
          <textarea placeholder="Ex.: WhatsApp, loja física..."></textarea>
        </label>
      </div>
      <div class="card bmg-block">
        <label>
          <span>Canais</span>
          <span class="hint">Como o cliente te encontra?</span>
          <textarea placeholder="Ex.: Instagram, indicação..."></textarea>
        </label>
      </div>
      <div class="card bmg-block">
        <label>
          <span>Segmento de clientes</span>
          <span class="hint">Para quem você vende?</span>
          <textarea placeholder="Ex.: moradores do bairro..."></textarea>
        </label>
      </div>
      <div class="card bmg-block">
        <label>
          <span>Estrutura de custos</span>
          <span class="hint">Onde o dinheiro sai?</span>
          <textarea placeholder="Ex.: aluguel, matéria-prima..."></textarea>
        </label>
      </div>
      <div class="card bmg-block">
        <label>
          <span>Fontes de receita</span>
          <span class="hint">De onde o dinheiro entra?</span>
          <textarea placeholder="Ex.: venda de produtos..."></textarea>
        </label>
      </div>
    </div>
  </section>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>

