@if(isset($success) && $success)
  <div class="alert alert-success">
    Solicita&ccedil;&atilde;o enviada com sucesso! Entraremos em contato em breve.
  </div>
@endif

<form action="{{ $siteUrl }}/send-email-home" method="POST" class="manstec-popup-form">
  <input type="text" name="id" value="form_popup_home" hidden>
  <input type="text" name="subject" value="Popup Site - Contato de emerg&ecirc;ncia" hidden>

  <div class="manstec-popup-grid-2">
    <div class="manstec-popup-field">
      <input id="manstec-popup-name" type="text" name="name" placeholder="Nome" aria-label="Nome" autocomplete="name" required>
    </div>
    <div class="manstec-popup-field">
      <input id="manstec-popup-company" type="text" name="company" placeholder="Empresa" aria-label="Empresa" autocomplete="organization" required>
    </div>
  </div>

  <div class="manstec-popup-field">
    <input id="manstec-popup-address" type="text" name="address" placeholder="Endere&ccedil;o" aria-label="Endere&ccedil;o" autocomplete="street-address" required>
  </div>

  <div class="manstec-popup-grid-2">
    <div class="manstec-popup-field">
      <input id="manstec-popup-phone" type="tel" name="phone" placeholder="Telefone" aria-label="Telefone" autocomplete="tel" required>
    </div>
    <div class="manstec-popup-field">
      <input id="manstec-popup-email" type="email" name="email" placeholder="E-mail" aria-label="E-mail" autocomplete="email" required>
    </div>
  </div>

  <div class="manstec-popup-field">
    <textarea id="manstec-popup-description" name="description" placeholder="Uma breve descri&ccedil;&atilde;o do que precisa" aria-label="Uma breve descri&ccedil;&atilde;o do que precisa" required></textarea>
  </div>
  <button type="submit" class="manstec-popup-submit">Quero falar com um especialista</button>
</form>
<p class="manstec-popup-note">Atendimento comercial: seg. a sex., 7h30 &agrave;s 17h20.</p>
