<?php
// Inicia a sessão se ainda não estiver iniciada
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Verifica se o usuário está logado
$esta_logado = isset($_SESSION['nome']);

// Se estiver logado, pega só o primeiro nome
if ($esta_logado) {
  $partes = explode(' ', $_SESSION['nome']);
  $primeiro_nome = $partes[0];
}
?>
<header class="site-header">
  <div class="wrap header-inner">
    <a class="logo" href="index.php">
      <svg class="logo-mark" viewBox="0 0 64 64" aria-hidden="true">
        <path d="M32 4 56 18v28L32 60 8 46V18Z" fill="#ff9100"/>
        <path d="M32 10 50 20.5v23L32 54 14 43.5v-23Z" fill="#124092"/>
        <text x="32" y="42" text-anchor="middle" font-family="Nunito,sans-serif" font-size="28" font-weight="800" fill="#fffdf8">b</text>
      </svg>
      <span><span class="bee">bee</span><span class="wise">wise</span></span>
    </a>

    <nav class="nav">
      <a href="index.php">Início</a>
      <a href="ferramentas.php">Ferramentas</a>
      <a href="sobre.php">Sobre nós</a>
    </nav>

    <div class="nav-actions">
      <?php if ($esta_logado): ?>
        <span style="font-weight:800;color:var(--navy);">Olá, <?= htmlspecialchars($primeiro_nome) ?></span>
        <a class="btn ghost" href="sair.php">Sair</a>
      <?php else: ?>
        <a class="btn" href="entrar.php">Entrar</a>
      <?php endif; ?>
    </div>

    <button class="menu-btn" type="button" id="menuBtn">Menu</button>
  </div>

  <div class="wrap mobile-nav" id="mobileNav">
    <a href="index.php">Início</a>
    <a href="ferramentas.php">Ferramentas</a>
    <a href="sobre.php">Sobre nós</a>
    <?php if ($esta_logado): ?>
      <a class="btn ghost" href="sair.php">Sair</a>
    <?php else: ?>
      <a class="btn" href="entrar.php">Entrar</a>
    <?php endif; ?>
  </div>
</header>

<script>
// Menu mobile: abre e fecha ao clicar
var botaoMenu = document.getElementById('menuBtn');
var menuMobile = document.getElementById('mobileNav');
botaoMenu.onclick = function () {
  menuMobile.classList.toggle('open');
};
</script>


