<?php
$activePage = "quem-somos";
$currentYear = date("Y");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Quem Somos | Par&ccedil;a Corp.</title>
  <meta name="description" content="Conheca a Parca Corp e nosso manifesto: tecnologia com criterio e inteligencia com humanidade." />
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
    <section class="container page-hero">
      <p class="kicker">Quem Somos</p>
      <h1>Especialistas em IA aplicada com responsabilidade tecnica</h1>
      <p>
        A Par&ccedil;a Corp. nasceu para ajudar empresas a usar IA com criterios claros de negocio,
        qualidade de engenharia e impacto humano positivo.
      </p>
    </section>

    <section class="container section">
      <div class="section-head">
        <p class="kicker">Sobre</p>
        <h2>Nosso jeito de trabalhar</h2>
      </div>
      <p>
        Atuamos em parceria com liderancas e times de produto para estruturar iniciativas de IA que possam escalar.
        Entregamos diagnostico, prototipo, implementacao e evolucao continua com transferencia de conhecimento.
      </p>
    </section>

    <section class="container section">
      <div class="section-head">
        <p class="kicker">Manifesto</p>
        <h2>Tecnologia com crit&eacute;rio | Intelig&ecirc;ncia com humanidade</h2>
      </div>
      <div class="manifesto-grid">
        <article class="surface manifesto-item">
          <h3>1. Valor antes de volume</h3>
          <p>Toda iniciativa de IA precisa responder a um problema de negocio real e mensuravel.</p>
        </article>
        <article class="surface manifesto-item">
          <h3>2. Engenharia sem atalho</h3>
          <p>Arquitetura, seguranca e manutencao sao partes obrigatorias desde o primeiro sprint.</p>
        </article>
        <article class="surface manifesto-item">
          <h3>3. Decisao orientada por dados</h3>
          <p>Sem medicao, nao existe melhoria. Definimos metricas antes de escalar qualquer solucao.</p>
        </article>
        <article class="surface manifesto-item">
          <h3>4. Pessoas no centro</h3>
          <p>IA deve ampliar capacidade humana, nao criar dependencia opaca ou substituir criterio.</p>
        </article>
        <article class="surface manifesto-item">
          <h3>5. Evolucao continua</h3>
          <p>Projetos de IA nao terminam no deploy. Mantemos ciclos de revisao, ajuste e governanca.</p>
        </article>
        <article class="surface manifesto-item">
          <h3>6. Transparencia tecnica</h3>
          <p>Explicamos trade-offs, riscos e limites de cada modelo para decisao consciente.</p>
        </article>
      </div>
    </section>

    <section class="container section">
      <div class="surface cta-block">
        <h2>Vamos construir seu plano de IA?</h2>
        <p>Se seu time busca consistencia tecnica e velocidade de entrega, a conversa comeca aqui.</p>
        <a class="btn btn-primary" href="contato.php">Entrar em contato</a>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-row">
      <p>&copy; <?php echo $currentYear; ?> Par&ccedil;a Corp. Solu&ccedil;&otilde;es em IA.</p>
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

