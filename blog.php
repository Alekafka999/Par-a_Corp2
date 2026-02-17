<?php
$activePage = "blog";
$currentYear = date("Y");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Blog | Par&ccedil;a Corp.</title>
  <meta name="description" content="Conteudo util sobre IA empresarial: tecnologia com criterio e inteligencia com humanidade." />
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
      <p class="kicker">Blog</p>
      <h1>Conteudo util para liderancas e times que estao aplicando IA</h1>
      <p>
        Artigos praticos sobre produto, engenharia e operacao. Nosso foco: tecnologia com criterio e inteligencia com humanidade.
      </p>
    </section>

    <section class="container section">
      <div class="blog-grid">
        <article class="surface blog-item">
          <time datetime="2026-02-01">01 Fev 2026</time>
          <h3>Tecnologia com crit&eacute;rio: como escolher seu primeiro caso de IA</h3>
          <p>
            Guia para avaliar viabilidade, risco e retorno antes de investir em modelos. Evite projetos de IA sem impacto real.
          </p>
        </article>

        <article class="surface blog-item">
          <time datetime="2026-01-21">21 Jan 2026</time>
          <h3>Intelig&ecirc;ncia com humanidade no atendimento ao cliente</h3>
          <p>
            Como desenhar assistentes com contexto, linguagem adequada e escalonamento humano para casos sensiveis.
          </p>
        </article>

        <article class="surface blog-item">
          <time datetime="2026-01-10">10 Jan 2026</time>
          <h3>Solu&ccedil;&otilde;es em IA para opera&ccedil;&otilde;es: onde gerar ganho rapido</h3>
          <p>
            Padroes de automacao que reduzem retrabalho em operacao, financeiro e suporte sem comprometer qualidade.
          </p>
        </article>

        <article class="surface blog-item">
          <time datetime="2025-12-12">12 Dez 2025</time>
          <h3>Governanca em IA: o que acompanhar apos o deploy</h3>
          <p>
            Metrica, custo e seguranca precisam estar no painel desde o primeiro dia de producao. Veja um checklist objetivo.
          </p>
        </article>

        <article class="surface blog-item">
          <time datetime="2025-11-30">30 Nov 2025</time>
          <h3>Tecnologia com crit&eacute;rio na pratica de produto</h3>
          <p>
            Como alinhar roadmap de IA com metas de negocio, capacidade tecnica e experiencia do usuario.
          </p>
        </article>

        <article class="surface blog-item">
          <time datetime="2025-11-18">18 Nov 2025</time>
          <h3>Intelig&ecirc;ncia com humanidade para times internos</h3>
          <p>
            IA para apoio de decisao, nao para substituicao cega: principios de adocao responsavel dentro da empresa.
          </p>
        </article>
      </div>
    </section>

    <section class="container section">
      <div class="surface cta-block">
        <h2>Quer receber novos conteudos da Par&ccedil;a Corp.?</h2>
        <p>Acesse nossa pagina de contato e entre na newsletter para receber artigos e guias praticos.</p>
        <a class="btn btn-primary" href="contato.php">Ir para contato</a>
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

