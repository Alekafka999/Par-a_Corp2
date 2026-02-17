(() => {
  const forms = document.querySelectorAll("form[data-async-form]");

  if (!forms.length) {
    return;
  }

  const setStatus = (statusEl, kind, text) => {
    if (!statusEl) {
      return;
    }
    statusEl.classList.remove("is-success", "is-error");
    if (kind) {
      statusEl.classList.add(kind);
    }
    statusEl.textContent = text;
  };

  forms.forEach((form) => {
    form.addEventListener("submit", async (event) => {
      event.preventDefault();

      const submitBtn = form.querySelector('button[type="submit"]');
      const statusEl = form.querySelector(".form-status");
      const isNewsletter = form.querySelector('input[name="newsletter_email"]') !== null;
      const originalLabel = submitBtn ? submitBtn.textContent : "";
      let endpoint = form.getAttribute("action") || "";

      if (!endpoint) {
        setStatus(statusEl, "is-error", "Nao foi possivel enviar agora. Tente novamente.");
        return;
      }

      endpoint = endpoint.replace("formsubmit.co/", "formsubmit.co/ajax/");

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = "Enviando...";
      }
      setStatus(statusEl, "", "Enviando...");

      try {
        const response = await fetch(endpoint, {
          method: "POST",
          body: new FormData(form),
          headers: {
            Accept: "application/json",
          },
        });

        if (!response.ok) {
          throw new Error("Falha no envio.");
        }

        form.reset();
        setStatus(
          statusEl,
          "is-success",
          isNewsletter
            ? "Inscricao recebida. Obrigado por assinar a newsletter."
            : "Mensagem enviada com sucesso. Retornaremos em breve."
        );
      } catch (error) {
        setStatus(
          statusEl,
          "is-error",
          "Nao conseguimos enviar agora. Verifique sua conexao e tente novamente."
        );
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = originalLabel;
        }
      }
    });
  });
})();
