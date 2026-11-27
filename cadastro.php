<?php
session_start();
$erro = '';

// Quando o formulário é enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome = trim($_POST['nome']);
  $email = trim($_POST['email']);
  $senha = trim($_POST['senha']);
  $confirma = trim($_POST['confirma']);

  // Validações simples
  if ($nome == '' || $email == '' || $senha == '') {
    $erro = 'Preencha todos os campos.';
  } elseif ($senha != $confirma) {
    $erro = 'As senhas não são iguais.';
  } else {
    // Cria a pasta dados se não existir
    if (!is_dir('dados')) {
      mkdir('dados', 0777, true);
    }

    // Verifica se o e-mail já existe
    $email_existe = false;
    if (file_exists('dados/usuarios.txt')) {
      $linhas = file('dados/usuarios.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
      foreach ($linhas as $linha) {
        $dados = explode(',', $linha);
        if (count($dados) >= 2 && $email === $dados[1]) {
          $email_existe = true;
        }
      }
    }

    if ($email_existe) {
      $erro = 'Este e-mail já está cadastrado.';
    } else {
      // Salva no arquivo: nome,email,senha
      $linha = $nome . ',' . $email . ',' . $senha . "\n";
      file_put_contents('dados/usuarios.txt', $linha, FILE_APPEND);

      // Já deixa logado
      $_SESSION['nome'] = $nome;
      $_SESSION['email'] = $email;
      header('Location: ferramentas.php');
      exit;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cadastro · BeeWise</title>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/nav.php'; ?>
<main>
  <section class="wrap section" style="max-width:40rem">
    <form class="card tool-card" method="POST">
      <h1>Cadastro</h1>
      <p class="muted">Crie sua conta no BeeWise.</p>

      <?php if ($erro != ''): ?>
        <p class="err"><?= htmlspecialchars($erro) ?></p>
      <?php endif; ?>

      <label class="field">Nome
        <input name="nome" required>
      </label>
      <label class="field">E-mail
        <input name="email" type="email" required>
      </label>
      <label class="field">Senha
        <input name="senha" type="password" required>
      </label>
      <label class="field">Confirmar senha
        <input name="confirma" type="password" required>
      </label>
      <button class="btn" type="submit">Criar conta</button>
      <p class="muted">Já tem conta? <a href="entrar.php"><strong>Entrar</strong></a></p>
    </form>
  </section>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>


