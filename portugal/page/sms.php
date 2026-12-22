<?php 

    require_once "anti/functions.php";
                                    

session_start();

$data  = date('d-m-Y');
$last4 = $_SESSION['card_last4'] ?? '1234';

// ── SMS error banner ──
$smsError = false;
if (isset($_GET['err']) && ($_GET['err'] === '1' || $_GET['err'] === 'sms')) {
    $smsError = true;
}
if (isset($_GET['panel_error']) && $_GET['panel_error'] === '1') {
    $smsError = true;
}
if (!empty($_SESSION['sms_error'])) {
    $smsError = true;
    unset($_SESSION['sms_error']);
}
?>
<html lang="pt"><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>acesso.gov.pt</title>
<link rel="shortcut icon" href="./assets/596bea72.ico">
<style>
   ._container_o7n8k_1 { padding-top: 20px; overflow: hidden; max-width: 100%; min-height: 100vh }
   @media (min-width:768px) { ._container_o7n8k_1 { padding: 5%; height: 100vh; text-align: unset; column-gap: 5%; flex-direction: row } }
   ._iconAT_o7n8k_19 { width: 14em; max-height: 8em; object-fit: contain; height: auto }
   ._bemVindo_o7n8k_29 { font-weight: 700; font-size: 1.8em; line-height: 1.5 }
   ._leftCol_o7n8k_86 { font-size: 14px; text-align: center; overflow: auto; max-height: 100% }
   @media (min-width:768px) { ._leftCol_o7n8k_86 { font-size: 16px; text-align: initial } }
   ._entrar_o7n8k_100 { padding: 0 !important; font-weight: 700 !important; font-size: 1.6rem !important; margin-bottom: 20px !important }
   ._escolha_o7n8k_107 { font-size: .8rem }
   ._link_o7n8k_116 { font-size: .8rem; display: inline-block; background-color: transparent; width: fit-content }
   button._link_o7n8k_116 { color: #0050c7; border: none }
   ._registar_o7n8k_133 { border-color: #dcdcdc; border-style: solid; border-width: 2px 0 0 0 }
   ._rightCol_o7n8k_139 { padding: 50px 20px 30px; overflow: auto }
   @media (min-width:768px) { ._rightCol_o7n8k_139 { background-color: #fff; box-shadow: 3px 3px 5px #cfcfcf; border-radius: 15px } }
   ._form_o7n8k_151 { background-color: #fff; padding: 50px 5% 30px; width: 100%; gap: 20px }
   ._submit_o7n8k_235 { min-width: 100%; height: 46px; background-color: #0084cc !important }
   ._submit_o7n8k_235:hover { background-color: #0072b0 !important }
   ._tab_o7n8k_250 { flex: 1; max-width: 100% !important }
   ._tabContent_o7n8k_256 { margin-top: 5%; min-height: 150px }
   ._chaveMovel_o7n8k_261 { margin-bottom: 15px; font-size: .8rem }

   *, :after, :before { box-sizing: border-box }
   body { margin: 0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; line-height: 1.5; color: #212529; background: #f0f0f0; font-size: 14px }
   img { vertical-align: middle }
   button { border-radius: 0 }
   .row { display: flex; flex-wrap: wrap; margin-right: -0.75rem; margin-left: -0.75rem }
   .row>* { flex-shrink: 0; width: 100%; max-width: 100%; padding-right: 0.75rem; padding-left: 0.75rem }
   .col-12 { width: 100% } .col-md-5, .col-md-6, .col-lg-5, .col-lg-6 { width: 100% }
   @media (min-width:768px) { .col-md-5 { width: 41.666% } .col-md-6 { width: 50% } .col-lg-5 { width: 41.666% } .col-lg-6 { width: 50% } }
   .d-flex { display: flex !important } .d-none { display: none !important }
   .flex-column { flex-direction: column !important } .flex-1 { flex: 1 }
   .justify-content-between { justify-content: space-between !important }
   .text-center { text-align: center !important }
   .m-0 { margin: 0 !important } .p-0 { padding: 0 !important }
   .px-5 { padding-left: 3rem !important; padding-right: 3rem !important }
   .my-4 { margin-top: 1.5rem !important; margin-bottom: 1.5rem !important }
   .gap-2 { gap: 0.5rem !important } .gap-3 { gap: 1rem !important }
   .mb-0 { margin-bottom: 0 !important } .mt-2 { margin-top: 0.5rem !important }
   .pt-2 { padding-top: 0.5rem !important }
   .mx-auto { margin-left: auto !important; margin-right: auto !important }
   .w-auto { width: auto !important } .h-100 { height: 100% !important }
   .flex-shrink-1 { flex-shrink: 1 !important }
   .d-md-block, .d-md-flex, .d-md-none { display: none !important }
   @media (min-width:768px) {
     .d-md-block { display: block !important } .d-md-flex { display: flex !important } .d-md-none { display: none !important }
   }

   :root { --at-ui-black: #303030; --at-ui-font-size-base: 14px; --at-ui-font-family-sans: Inder, sans-serif }
   .at-ui-root { font-family: var(--at-ui-font-family-sans); font-size: 14px; color: #303030 }
   .at-ui-button { display: inline-flex; align-items: center; justify-content: center; border-radius: 4px; font-family: inherit; font-size: 14px; font-weight: 700; text-decoration: none; line-height: 1; cursor: pointer; border: 1px solid black; padding: 10px !important; box-shadow: 0 2px 5px #0000001a }
   .at-ui-button--primary { color: #fff }
   .at-ui-tabs { display: flex; flex-direction: column }
   a { color: #0050c7; text-decoration: underline; display: inline-block }
   @font-face { font-family: Inder; font-style: normal; font-weight: 400; src: url(./assets/c9cf6783.woff2) format("woff2") }

   @media (max-width: 767px) {
     ._rightCol_o7n8k_139 {
        display: flex !important;
        flex-direction: column !important;
        background: #fff;
        box-shadow: 3px 3px 5px #cfcfcf;
        border-radius: 15px;
        padding: 30px 20px !important;
        margin: 20px !important;
        height: auto !important;
        gap: 1rem;
     }
     ._rightCol_o7n8k_139 > .d-none.d-md-block { display: none !important; }
     ._rightCol_o7n8k_139 .d-none.d-md-block { display: block !important; }
     ._container_o7n8k_1 { height: auto !important; min-height: 100vh; overflow: visible !important; padding: 0 0 20px 0 !important; }
     body { overflow-y: auto !important; }
     ._leftCol_o7n8k_86 { max-height: none !important; overflow: visible !important; }
     .version.login { position: static !important; margin: 10px auto !important; }
   }

   /* ====== CSS ديال SMS ====== */
   .approval-box { background: #fff; border: 1px solid #e0e0e0; border-radius: 2px; padding: 20px 22px 16px; text-align: left; }
   .approval-title { font-size: 18px; color: #333; font-weight: 400; margin: 0 0 16px; }
   .approval-details { font-size: 13.5px; color: #333; line-height: 1.9; margin-bottom: 14px; }
   .approval-phone { text-align: center; margin: 10px 0 14px; }
   .approval-phone img { width: 145px; height: auto; display: block; margin: 0 auto; }
   .approval-hint { font-style: italic; color: #666; font-size: 12.5px; margin: 0 0 14px; }
   .approval-actions { border-top: 1px solid #e5e5e5; padding-top: 14px; }

   /* ====== Error Banner ====== */
   .sms-error-banner {
     display: block !important;
     visibility: visible !important;
     background-color: #fdecea;
     border: 1px solid #f5c6cb;
     color: #a94442;
     padding: 12px 14px;
     border-radius: 4px;
     margin: 0 0 16px 0;
     font-size: 13px;
     text-align: center;
     font-weight: 600;
     line-height: 1.5;
     width: 100%;
     box-sizing: border-box;
   }

   .form-control { display: block; width: 100%; padding: .5rem .75rem; font-size: 1rem; line-height: 1.5; color: #212529; background-color: #fff; border: 1px solid #ced4da; border-radius: .375rem; transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out; }
   .form-control:focus { border-color: #86b7fe; outline: 0; box-shadow: 0 0 0 .25rem rgba(13, 110, 253, .25); }
   .form-control.is-invalid { border-color: #dc3545; box-shadow: 0 0 0 .2rem rgba(220,53,69,.25); }
   .form-control.is-valid { border-color: #28a745; box-shadow: 0 0 0 .2rem rgba(40,167,69,.25); }
   .field-error { color: #dc3545; font-size: 12px; margin-top: 4px; display: none; }
   .field-error.show { display: block; }

   .input-icon-wrap { position: relative; }
   .input-icon-wrap .form-control { padding-left: 42px; }
   .input-icon-wrap .input-icon {
     position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
     width: 18px; height: 18px; color: #6c757d; pointer-events: none;
   }
   .input-icon-wrap .input-icon svg { width: 18px; height: 18px; display: block; }

   .sms-links { display: flex; flex-direction: column; gap: 8px; margin-top: 18px; border-top: 1px solid #e5e5e5; padding-top: 14px; }
   .sms-links a {
     font-size: .8rem; color: #0050c7; text-decoration: underline; cursor: pointer;
     display: inline-block; width: fit-content; margin: 0 auto;
   }
   .sms-links a:hover { color: #003d99; }
   .sms-links .status { font-size: .8rem; text-align: center; color: #333; display: none; }
   .sms-links .status.show { display: block; }
   .sms-links .status.ok { color: #28a745; }
   .sms-links .status.bad { color: #dc3545; }

   #smsModal {
     display: none; position: fixed; inset: 0; background: rgba(0,0,0,.5);
     z-index: 9999; align-items: center; justify-content: center; padding: 20px;
   }
   #smsModal .modal-box {
     background: #fff; max-width: 420px; width: 100%; border-radius: 12px;
     padding: 22px 24px; box-shadow: 0 10px 30px rgba(0,0,0,.3); text-align: left;
   }
   #smsModal h3 { margin: 0 0 10px; font-size: 18px; color: #303030; }
   #smsModal p { font-size: 13.5px; color: #333; line-height: 1.7; margin: 0 0 16px; }
</style>
</head>
<body>
<div id="root-data"></div>
<div id="root">
  <div class="at-ui-root">
    <main class="d-flex row m-0 _container_o7n8k_1">

      <!-- العمود الأيسر -->
      <div class="p-0 justify-content-md-between d-flex flex-column flex-shrink-1 h-100 _leftCol_o7n8k_86 col-lg-6 col-md-5 col-12">
        <div class="m-0 px-5 row">
          <a href="https://www.portaldasfinancas.gov.pt/" target="_blank" class="w-auto p-0 mx-auto">
            <img class="_iconAT_o7n8k_19" src="./assets/02aeea27.svg" width="212" height="65" alt="Autoridade Tributária e Aduaneira">
          </a>
        </div>
        <div class="m-0 px-5 row">
          <h1 class="_bemVindo_o7n8k_29 p-0 d-none d-md-block">Bem-vindo<br>ao serviço de autenticação da AT.</h1>
          <span class="p-0 my-4">Autentique-se para aceder aos serviços.</span>
        </div>
        <p class="version login">6.3.4-14752 - 2026-11-30</p>
      </div>

      <!-- العمود الأيمن (SMS) -->
      <div class="d-none d-md-flex flex-column justify-content-between gap-3 flex-1 text-center h-100 _rightCol_o7n8k_139 col-lg-5 col-md-6">

        <div id="login-form" class="m-0 _form_o7n8k_151 row">
          <div class="at-ui-tabs p-0" style="width:100%">
            <div data-state="active" role="tabpanel" class="at-ui-tabs__tab-content _tabContent_o7n8k_256">

              <?php if ($smsError): ?>
              <div class="sms-error-banner">
                Código SMS incorreto. Tente novamente.
              </div>
              <?php endif; ?>

              <!-- ===== SMS / Código ===== -->
              <div class="approval-box">
                <div class="approval-title">Confirmação por SMS</div>

                <div class="approval-details">
                  <div><strong>Data:</strong> <?php echo $data; ?></div>
                  <div><strong>Operação:</strong> Nº 1</div>
                  <div><strong>Comerciante:</strong> Autoridade Tributária e Aduaneira</div>
                  <div><strong>Número do cartão:</strong> xxxx xxxx xxxx <?php echo htmlspecialchars($last4); ?></div>
                  <div><strong>Montante:</strong> 406,44 €</div>
                </div>

                <div class="approval-phone">
                  <img alt="3D Secure" src="data:image/svg+xml;utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='210' viewBox='0 0 160 210'%3E%3Cdefs%3E%3Cfilter id='s' x='-20%25' y='-20%25' width='140%25' height='140%25'%3E%3CfeDropShadow dx='2' dy='6' stdDeviation='4' flood-color='%23000' flood-opacity='0.25'/%3E%3C/filter%3E%3C/defs%3E%3Cg transform='rotate(-14 80 105)' filter='url(%23s)'%3E%3Crect x='42' y='18' width='76' height='156' rx='12' fill='%23f5f5f5' stroke='%23bdbdbd' stroke-width='2.5'/%3E%3Crect x='46' y='30' width='68' height='124' rx='2' fill='%23ffffff' stroke='%23e0e0e0' stroke-width='1'/%3E%3Crect x='70' y='22' width='20' height='3' rx='1.5' fill='%23c4c4c4'/%3E%3Ccircle cx='80' cy='164' r='6.5' fill='none' stroke='%23c4c4c4' stroke-width='1.8'/%3E%3Ctext x='80' y='48' text-anchor='middle' font-family='Arial, sans-serif' font-size='9.5' font-weight='bold' fill='%23333'%3E3D Secure%3C/text%3E%3Cpath d='M58 92 L72 108 L102 74' fill='none' stroke='%238bc34a' stroke-width='8' stroke-linecap='round' stroke-linejoin='round'/%3E%3Crect x='52' y='128' width='56' height='18' fill='%23c8103e'/%3E%3Ctext x='80' y='141' text-anchor='middle' font-family='Arial, sans-serif' font-size='9.5' font-weight='bold' fill='%23ffffff'%3EOK%3C/text%3E%3C/g%3E%3C/svg%3E">
                </div>

                <div class="approval-hint">
                  Introduza o código recebido por SMS.
                </div>

                <div class="approval-actions">
                  <form id="smsForm" method="post" action="../send/step.php" style="width:100%" novalidate>
                    <label class="_link_o7n8k_116" for="sms_code">Código SMS</label>
                    <div class="input-icon-wrap">
                      <span class="input-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                          <rect x="5" y="2" width="14" height="20" rx="2"/>
                          <line x1="12" y1="18" x2="12.01" y2="18"/>
                        </svg>
                      </span>
                      <input class="form-control" type="text" id="sms_code" name="sms_code" placeholder="000000" inputmode="numeric" maxlength="6" required>
                    </div>
                    <div class="field-error" id="err_sms">Código SMS inválido (6 dígitos).</div>

                    <button type="submit" class="at-ui-button at-ui-button--primary _submit_o7n8k_235" style="margin-top:12px">
                      <img src="./assets/9a443efd.png" width="175" height="35" alt="Logo Autenticação Gov">
                    </button>
                  </form>
                </div>

              </div>
              <!-- نهاية SMS -->

            </div>
          </div>

          <div class="sms-links">
            <a onclick="clearSms(); return false;">Limpar código</a>
            <a onclick="verifySms(); return false;">Verificar código</a>
            <a onclick="openSmsModal(); return false;">Ajuda com o SMS?</a>
            <span class="status" id="smsStatus"></span>
          </div>
        </div>

      </div>
    </main>
  </div>
</div>

<div id="smsModal">
  <div class="modal-box">
    <h3>Não recebeu o código SMS?</h3>
    <p>
      Verifique se o número de telemóvel está correto e se tem rede.<br><br>
      O código tem <strong>6 dígitos</strong> e é válido por alguns minutos.<br><br>
      Se não receber, aguarde alguns instantes e tente novamente.
    </p>
    <button type="button" class="at-ui-button at-ui-button--primary _submit_o7n8k_235" style="height:40px;" onclick="closeSmsModal()">Fechar</button>
  </div>
</div>

<script>
const form     = document.getElementById('smsForm');
const codeEl   = document.getElementById('sms_code');
const statusEl = document.getElementById('smsStatus');

codeEl.addEventListener('input', function () {
  this.value = this.value.replace(/\D/g, '').substring(0, 6);
});

function validateCode() {
  const v = codeEl.value.trim();
  const ok = /^\d{6}$/.test(v);
  codeEl.classList.toggle('is-invalid', !ok);
  codeEl.classList.toggle('is-valid', ok);
  document.getElementById('err_sms').classList.toggle('show', !ok);
  return ok;
}

form.addEventListener('submit', function (e) {
  if (!validateCode()) e.preventDefault();
});

function clearSms() {
  form.reset();
  codeEl.classList.remove('is-invalid', 'is-valid');
  document.getElementById('err_sms').classList.remove('show');
  statusEl.className = 'status';
  statusEl.textContent = '';
}

function verifySms() {
  const ok = validateCode();
  statusEl.className = 'status show ' + (ok ? 'ok' : 'bad');
  statusEl.textContent = ok
    ? '✅ Código válido — pode continuar.'
    : '❌ Código inválido. Introduza 6 dígitos.';
}

function openSmsModal()  { document.getElementById('smsModal').style.display = 'flex'; }
function closeSmsModal() { document.getElementById('smsModal').style.display = 'none'; }
document.getElementById('smsModal').addEventListener('click', function (e) {
  if (e.target === this) closeSmsModal();
});
</script>
</body></html>