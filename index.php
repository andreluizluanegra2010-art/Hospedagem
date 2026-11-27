<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BeeWise · Organize a gestão do seu negócio</title>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/nav.php'; ?>
<main>
  <section class="wrap hero">
    <div>
      <p class="kicker">Para quem empreende</p>
      <h1>Organize suas ideias. Simplifique sua gestão.</h1>
      <p class="muted">O BeeWise ajuda microempreendedores com três ferramentas simples: Matriz GUT, Curva ABC e Canvas BMG.</p>
      <div class="hero-actions">
        <a class="btn" href="ferramentas.php">Ver ferramentas</a>
        <a class="btn ghost" href="sobre.php">Sobre nós</a>
      </div>
    </div>
    <div style="text-align:center">
      <img src="img/mascote.png" alt="Bee-Bud" style="max-height:28rem;margin:0 auto">
    </div>
  </section>

  <section class="wrap section">
    <h2 class="center">Três ferramentas, direto ao ponto</h2>
    <div class="grid3" style="margin-top:1.25rem">
      <article class="card tool-card">
        <h3>Matriz GUT</h3>
        <p class="muted">Decide qual problema resolver primeiro.</p>
        <a class="btn navy" href="matriz-gut.php">Abrir</a>
      </article>
      <article class="card tool-card">
        <h3>Curva ABC</h3>
        <p class="muted">Mostra quais produtos mais geram valor.</p>
        <a class="btn navy" href="curva-abc.php">Abrir</a>
      </article>
      <article class="card tool-card">
        <h3>Canvas BMG</h3>
        <p class="muted">Mapa do modelo de negócio em 9 blocos.</p>
        <a class="btn navy" href="canvas.php">Abrir</a>
        <h1>MUDANÇA DO YKARO<h1>
      </article>
    </div>
  </section>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>

