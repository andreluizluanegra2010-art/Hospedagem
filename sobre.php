<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sobre nós · BeeWise</title>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/nav.php'; ?>
<main>
  <section class="band">
    <div class="wrap">
      <p class="kicker" style="color:var(--orange)">Equipe Teccloggers</p>
      <h1>Quem somos</h1>
      <p style="max-width:36rem;color:var(--cream)">O BeeWise ajuda microempreendedores a organizar a gestão do negócio com ferramentas simples.</p>
    </div>
  </section>

  <section class="wrap section">
    <article class="card tool-card">
      <div class="grid2" style="align-items:center">
        <div>
          <h2>A mascote</h2>
          <p class="muted">O Bee-Bud é a abelha de boné azul. Representa organização, produtividade e trabalho em equipe.</p>
        </div>
        <div style="text-align:center">
          <img src="img/mascote.png" alt="Bee-Bud" style="max-height:14rem;margin:0 auto">
        </div>
      </div>
    </article>

    <article class="card tool-card" style="margin-top:1rem">
      <h2>A equipe</h2>
      <ul class="team-list">
        <li>Alanis</li>
        <li>André Luiz</li>
        <li>Anna Clara</li>
        <li>Davi Siqueira</li>
        <li>Jonathan</li>
      </ul>
      <p class="muted" style="margin-top:1rem">Orientadoras: Prof. Me. Eulaliane Gonçalves e Prof. Esp. Renata Florence.</p>
      <p class="muted">Curso Técnico de Informática para Internet.</p>
    </article>
  </section>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>

