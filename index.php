<?php
$activePage = "home";
$currentYear = date("Y");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Par&ccedil;a Corp. | Solu&ccedil;&otilde;es em IA</title>
  <meta name="description" content="Parca Corp. Solucoes em IA - Tecnologia com criterio e inteligencia com humanidade." />
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="space-scene" aria-hidden="true">
    <span class="space-ring ring-1"></span>
    <span class="space-ring ring-2"></span>
    <span class="space-ring ring-3"></span>
    <span class="space-shape shape-1"></span>
    <span class="space-shape shape-2"></span>
    <span class="space-shape shape-3"></span>
    <span class="space-shape shape-4"></span>
    <span class="space-particles"></span>
  </div>

  <header class="site-header">
    <div class="container nav-row">
      <a class="brand" href="index.php">
        <img class="brand-logo" src="logo.png" alt="Parca Corp" />
      </a>
      <nav class="nav-links" aria-label="Navegacao principal">
        <a class="<?php echo $activePage === 'home' ? 'active' : ''; ?>" href="index.php">Home</a>
        <a class="<?php echo $activePage === 'quem-somos' ? 'active' : ''; ?>" href="quem-somos.php">Quem Somos</a>
        <a class="<?php echo $activePage === 'servicos' ? 'active' : ''; ?>" href="servicos.php">Servi&ccedil;os</a>
        <a class="<?php echo $activePage === 'blog' ? 'active' : ''; ?>" href="blog.php">Blog</a>
        <a class="<?php echo $activePage === 'contato' ? 'active' : ''; ?>" href="contato.php">Contato</a>
      </nav>
      <a class="btn btn-primary" href="contato.php">Falar com especialista</a>
    </div>
  </header>

  <main>
    <section class="container hero">
      <div class="hero-copy">
        <p class="kicker">Hero</p>
        <h1>Constru&iacute;mos tecnologia que faz sentido.</h1>
        <p>Acreditamos que inova&ccedil;&atilde;o n&atilde;o &eacute; sobre ferramentas.</p>
        <p>&Eacute; sobre clareza, impacto e pessoas.</p>
        <p>
          IA, estrat&eacute;gia digital e desenvolvimento com foco no que realmente importa:
          resultado que conversa com a realidade.
        </p>
        <div class="hero-actions">
          <a class="btn btn-primary" href="contato.php">&rarr; Vamos conversar</a>
          <a class="btn" href="quem-somos.php">Conhecer a equipe</a>
        </div>
      </div>

      <aside class="surface hero-panel">
        <h3>Estrat&eacute;gia + execu&ccedil;&atilde;o</h3>
        <p>Projetos de IA entregues com etapas claras, m&eacute;tricas de valor e suporte continuo.</p>
        <ul class="metric-list">
          <li>Mapeamento de oportunidades por impacto</li>
          <li>Prototipos validos em semanas, nao em meses</li>
          <li>Operacao com monitoramento e melhoria continua</li>
        </ul>
      </aside>
    </section>

    <section class="container section" id="sobre">
      <div class="section-head">
        <p class="kicker">Quem Somos</p>
        <h2>A Par&ccedil;a Corp nasceu da inquieta&ccedil;&atilde;o.</h2>
      </div>
      <p>
        Da vontade de usar tecnologia n&atilde;o para impressionar &mdash;
        mas para organizar, estruturar e ampliar possibilidades.
      </p>
      <p>
        N&atilde;o acreditamos em solu&ccedil;&otilde;es m&aacute;gicas.
        Acreditamos em processos bem pensados.
      </p>
      <p>
        Aqui, a Intelig&ecirc;ncia Artificial n&atilde;o substitui ningu&eacute;m.
        Ela trabalha junto.
      </p>
    </section>

    <section class="container section" id="servicos">
      <div class="section-head">
        <p class="kicker">O Que Fazemos</p>
        <h2>Transformamos dire&ccedil;&atilde;o em execu&ccedil;&atilde;o consistente.</h2>
      </div>
      <div class="grid-3">
        <article class="surface card">
          <h3>Estrat&eacute;gia Digital com Clareza</h3>
          <p>Organizamos ideias, produtos e servi&ccedil;os em estruturas que funcionam.</p>
        </article>
        <article class="surface card">
          <h3>Projetos de Tecnologia sob Medida</h3>
          <p>Criamos solu&ccedil;&otilde;es digitais que resolvem problemas reais &mdash; n&atilde;o apenas est&eacute;ticos.</p>
        </article>
        <article class="surface card">
          <h3>IA como Ferramenta de Pensamento</h3>
          <p>Ensinamos e implementamos o uso da IA como apoio estrat&eacute;gico, n&atilde;o como atalho pregui&ccedil;oso.</p>
        </article>
        <article class="surface card">
          <h3>Marca com Consist&ecirc;ncia</h3>
          <p>Design, posicionamento e experi&ecirc;ncia alinhados ao prop&oacute;sito do neg&oacute;cio.</p>
        </article>
      </div>
    </section>

    <section class="container section">
      <div class="surface cta-block">
        <p class="kicker">Nosso Manifesto</p>
        <h2>N&oacute;s acreditamos que:</h2>
        <p>Simplicidade &eacute; uma forma de intelig&ecirc;ncia.</p>
        <p>Clareza &eacute; uma vantagem competitiva.</p>
        <p>Toda tecnologia precisa servir a algu&eacute;m.</p>
        <p>Estrat&eacute;gia &eacute; mais importante que tend&ecirc;ncia.</p>
        <p>E que, no fim das contas, tudo come&ccedil;a com uma boa conversa.</p>
        <a class="btn btn-primary" href="contato.php">Vamos conversar</a>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-row">
      <p>
        Par&ccedil;a Corp Solu&ccedil;&otilde;es em IA<br />
        Tecnologia com Crit&eacute;rio | Intelig&ecirc;ncia com Humanidade
      </p>
      <div class="footer-links">
        <a href="index.php">Home</a>
        <a href="servicos.php">Servi&ccedil;os</a>
        <a href="blog.php">Blog</a>
        <a href="contato.php">Contato</a>
      </div>
    </div>
  </footer>
</body>
</html>

