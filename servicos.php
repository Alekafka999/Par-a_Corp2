<?php
$activePage = "servicos";
$currentYear = date("Y");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Servi&ccedil;os | Par&ccedil;a Corp.</title>
  <meta name="description" content="Detalhes dos servicos da Parca Corp em solucoes de IA para empresas." />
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
      <p class="kicker">Servi&ccedil;os</p>
      <h1>Detalhes de cada servi&ccedil;o para acelerar seu uso de IA</h1>
      <p>
        Pacotes modulares para diferentes niveis de maturidade: do primeiro caso de uso ate operacao escalavel.
      </p>
    </section>

    <section class="container section">
      <div class="service-stack">
        <article class="surface service-item">
          <h3>Diagnostico estrategico de IA</h3>
          <p>Entendimento do negocio, mapeamento de dados e priorizacao de oportunidades por impacto e risco.</p>
          <ul class="service-list">
            <li>Workshop com liderancas e times tecnicos</li>
            <li>Backlog priorizado por ROI e complexidade</li>
            <li>Roadmap de 90 dias com entregas validaveis</li>
          </ul>
        </article>

        <article class="surface service-item">
          <h3>Desenvolvimento de solucoes e automacoes</h3>
          <p>Construcao de assistentes, classificadores e fluxos automatizados conectados ao seu ecossistema digital.</p>
          <ul class="service-list">
            <li>Integracao com CRM, ERP, help desk e APIs internas</li>
            <li>Modelos ajustados para contexto e linguagem da operacao</li>
            <li>Testes de qualidade com criterios tecnicos e de negocio</li>
          </ul>
        </article>

        <article class="surface service-item">
          <h3>Implantacao e governanca</h3>
          <p>Entrada em producao segura, observabilidade de modelos e processos de melhoria continua.</p>
          <ul class="service-list">
            <li>Painel de performance e custo operacional</li>
            <li>Politicas de uso, auditoria e controle de risco</li>
            <li>Treinamento do time para autonomia progressiva</li>
          </ul>
        </article>

        <article class="surface service-item">
          <h3>Mentoria para lideranca e times</h3>
          <p>Capacitacao pratica para produto, engenharia e operacao sobre como usar IA com criterio.</p>
          <ul class="service-list">
            <li>Rituais de decisao tecnica orientada por dados</li>
            <li>Playbooks de prompts, avaliacao e melhoria</li>
            <li>Acompanhamento quinzenal com especialistas</li>
          </ul>
        </article>
      </div>
    </section>

    <section class="container section">
      <div class="surface cta-block">
        <h2>Precisa de um formato sob medida?</h2>
        <p>Montamos escopo e cronograma conforme o seu momento de negocio e maturidade em IA.</p>
        <a class="btn btn-primary" href="contato.php">Solicitar proposta</a>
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

