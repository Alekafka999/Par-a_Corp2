<?php
$activePage = "contato";
$currentYear = date("Y");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contato | Par&ccedil;a Corp.</title>
  <meta name="description" content="Fale com a Parca Corp: formulario simples, WhatsApp e newsletter." />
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
      <p class="kicker">Contato</p>
      <h1>Fale com a Par&ccedil;a Corp.</h1>
      <p>
        Preencha o formulario simples, chame no WhatsApp ou entre na newsletter para acompanhar conteudos sobre IA.
      </p>
    </section>

    <section class="container section">
      <div class="contact-grid">
        <article class="surface contact-panel">
          <h3>Formulario</h3>
          <form class="form-grid" action="https://formsubmit.co/contato@parcacorp.com.br" method="post" data-async-form>
            <input type="hidden" name="_subject" value="Novo contato pelo site - Parca Corp" />
            <input type="hidden" name="_captcha" value="false" />
            <input type="hidden" name="_template" value="table" />
            <input type="text" name="_honey" tabindex="-1" autocomplete="off" class="honeypot" />
            <div>
              <label for="nome">Nome</label>
              <input id="nome" name="nome" type="text" placeholder="Seu nome" required />
            </div>
            <div>
              <label for="email">Email</label>
              <input id="email" name="email" type="email" placeholder="voce@empresa.com" required />
            </div>
            <div>
              <label for="mensagem">Mensagem</label>
              <textarea id="mensagem" name="mensagem" placeholder="Conte brevemente o desafio que voce quer resolver" required></textarea>
            </div>
            <button class="btn btn-primary" type="submit">Enviar mensagem</button>
            <p class="form-status" aria-live="polite"></p>
          </form>
        </article>

        <div class="service-stack">
          <article class="surface contact-panel">
            <h3>WhatsApp</h3>
            <p>Atendimento rapido para tirar duvidas e alinhar escopo inicial.</p>
            <a class="btn btn-primary" href="https://wa.me/5519999619205?text=Ol%C3%A1%21%20Voc%C3%AA%20pode%20me%20ajudar%20com%20IA%3F" target="_blank" rel="noopener noreferrer">Chamar no WhatsApp</a>
          </article>

          <article class="surface contact-panel">
            <h3>Newsletter</h3>
            <p>Receba insights de tecnologia com criterio e inteligencia com humanidade.</p>
            <form class="inline-form" action="https://formsubmit.co/contato@parcacorp.com.br" method="post" data-async-form>
              <input type="hidden" name="_subject" value="Nova inscricao na newsletter - Parca Corp" />
              <input type="hidden" name="_captcha" value="false" />
              <input type="hidden" name="_template" value="table" />
              <input type="hidden" name="origem" value="newsletter site Parca Corp" />
              <input type="text" name="_honey" tabindex="-1" autocomplete="off" class="honeypot" />
              <input type="email" name="newsletter_email" placeholder="Seu melhor email" required />
              <button class="btn" type="submit">Assinar</button>
              <p class="form-status" aria-live="polite"></p>
            </form>
          </article>
        </div>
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
  <script src="script.js"></script>
</body>
</html>

