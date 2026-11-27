<?php
session_start();

// Se já estiver logado, vai direto para as ferramentas
if (isset($_SESSION['email'])) {
  header('Location: ferramentas.php');
  exit;
}

$erro = '';

// Quando o formulário é enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email']);
  $senha = trim($_POST['senha']);

  // Lê o arquivo de usuários
  if (file_exists('dados/usuarios.txt')) {
    $linhas = file('dados/usuarios.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($linhas as $linha) {
      // Cada linha é: nome,email,senha
      $dados = explode(',', $linha);

      if (count($dados) >= 3) {
        $nome_salvo = $dados[0];
        $email_salvo = $dados[1];
        $senha_salva = $dados[2];

        // Se e-mail e senha baterem, faz o login
        if ($email === $email_salvo && $senha === $senha_salva) {
          $_SESSION['nome'] = $nome_salvo;
          $_SESSION['email'] = $email_salvo;
          header('Location: ferramentas.php');
          exit;
        }
      }
    }
  }

  $erro = 'E-mail ou senha incorretos.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Entrar · BeeWise</title>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/nav.php'; ?>
<main>
  <section class="wrap auth">
    <div class="side">
      <img src="img/mascote.png" alt="Bee-Bud" style="max-height:16rem;margin:0 auto">
      <h2 style="margin-top:1rem;color:var(--navy)">Acesse sua conta BeeWise.</h2>
    </div>
    <form class="card tool-card" method="POST">
      <h1>Entrar</h1>
      <p class="muted">Digite seu e-mail e senha para entrar.</p>

      <?php if ($erro != ''): ?>
        <p class="err"><?= htmlspecialchars($erro) ?></p>
      <?php endif; ?>

      <label class="field">E-mail
        <input name="email" type="email" required>
      </label>
      <label class="field">Senha
        <input name="senha" type="password" required>
      </label>
      <button class="btn" type="submit">Entrar</button>
      <p class="muted">Não tem conta? <a href="cadastro.php"><strong>Cadastre-se</strong></a></p>
    </form>
  </section>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>

