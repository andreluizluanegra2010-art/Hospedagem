<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ferramentas · BeeWise</title>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/nav.php'; ?>
<main>
  <section class="wrap section">
    <h1 class="center">Ferramentas</h1>
    <p class="muted center" style="max-width:36rem;margin:0.75rem auto 0">
      Cada ferramenta tem uma explicação e depois a parte para você preencher.
    </p>
    <div class="grid3" style="margin-top:1.5rem">
      <article class="card tool-card">
        <h3>Matriz GUT</h3>
        <p class="muted">Nomeie problemas, dê notas e veja a prioridade.</p>
        <a class="btn navy" href="matriz-gut.php">Abrir</a>
      </article>
      <article class="card tool-card">
        <h3>Curva ABC</h3>
        <p class="muted">Cadastre produtos e veja a classe A, B ou C.</p>
        <a class="btn navy" href="curva-abc.php">Abrir</a>
      </article>
      <article class="card tool-card">
        <h3>Canvas BMG</h3>
        <p class="muted">Preencha os 9 blocos do seu negócio.</p>
        <a class="btn navy" href="canvas.php">Abrir</a>
      </article>
    </div>
  </section>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>

