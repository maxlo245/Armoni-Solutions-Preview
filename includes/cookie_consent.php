<?php
/**
 * includes/cookie_consent.php — bandeau de consentement cookies (noir et doré).
 *
 * Le bandeau est injecté automatiquement avant `</body>` sur les pages HTML
 * (voir la fin de bootstrap.php). Il ne touche ni aux pages admin ni aux
 * réponses JSON. Le choix est enregistré côté serveur par api/cookie-consent.php
 * dans la table `cookie_consents`, et côté navigateur par un cookie + localStorage.
 */
declare(strict_types=1);

/* Acces direct interdit : ce fichier est fait pour etre inclus par une page. */
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(404);
    exit;
}

if (defined('ARMONI_COOKIE_CONSENT')) { return; }
define('ARMONI_COOKIE_CONSENT', true);

const COOKIE_CONSENT_NAME = 'armoni_cookie_choice';

/** URL absolue depuis la racine du site, quel que soit le sous-dossier d'appel. */
function cookie_consent_base(): string
{
    $docRoot = rtrim(str_replace('\\', '/', (string)($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
    $appRoot = str_replace('\\', '/', APP_ROOT);
    if ($docRoot !== '' && strpos($appRoot, $docRoot) === 0) {
        return rtrim(substr($appRoot, strlen($docRoot)), '/');
    }
    return '';
}

/** Vrai si le visiteur a déjà choisi (cookie first-party). */
function cookie_consent_done(): bool
{
    $value = $_COOKIE[COOKIE_CONSENT_NAME] ?? '';
    return in_array($value, ['accept', 'refuse'], true);
}

/** Bandeau complet : structure, styles, script. */
function cookie_consent_html(): string
{
    $base = cookie_consent_base();
    $endpoint = $base . '/api/cookie-consent.php';
    $policy = $base . '/Legales/Cookies.php';

    return <<<HTML
<!-- Bandeau cookies Armoni Solutions -->
<div id="armoni-cookie-banner" class="armoni-cookie-banner" role="dialog" aria-modal="false"
     aria-label="Choix des cookies" data-endpoint="{$endpoint}">
  <div class="armoni-cookie-inner">
    <div class="armoni-cookie-text">
      <strong>Vos cookies</strong>
      <p>
        Nous utilisons des cookies techniques nécessaires au fonctionnement du site
        et, avec votre accord, des cookies de mesure d’audience.
        <a href="{$policy}" class="armoni-cookie-link">En savoir plus</a>
      </p>
    </div>
    <div class="armoni-cookie-actions">
      <button type="button" class="armoni-cookie-btn armoni-cookie-btn--refuse" data-choice="refuse">Tout refuser</button>
      <button type="button" class="armoni-cookie-btn armoni-cookie-btn--accept" data-choice="accept">Tout accepter</button>
    </div>
  </div>
</div>
<style>
.armoni-cookie-banner{
  position:fixed;left:50%;bottom:18px;transform:translateX(-50%) translateY(0);
  width:min(1080px,calc(100% - 32px));z-index:9998;
  background:#0a0a0a;color:#f5f5f5;
  border:1px solid #cb9a27;border-radius:16px;
  box-shadow:0 24px 60px rgba(0,0,0,.6),0 0 0 1px rgba(203,154,39,.18) inset;
  padding:18px 22px;font-family:inherit;font-size:14px;line-height:1.5;
  transition:transform .28s ease,opacity .28s ease;
}
.armoni-cookie-banner.is-hidden{transform:translateX(-50%) translateY(140%);opacity:0;pointer-events:none}
.armoni-cookie-inner{display:flex;align-items:center;gap:20px;flex-wrap:wrap}
.armoni-cookie-text{flex:1 1 380px;min-width:0}
.armoni-cookie-text strong{display:block;color:#cb9a27;font-size:13px;letter-spacing:.09em;text-transform:uppercase;margin-bottom:4px}
.armoni-cookie-text p{margin:0;color:#d4d4d4}
.armoni-cookie-link{color:#cb9a27;text-decoration:underline;text-underline-offset:3px;white-space:nowrap}
.armoni-cookie-link:hover{color:#f5d67a}
.armoni-cookie-actions{display:flex;gap:10px;flex:none;flex-wrap:wrap}
.armoni-cookie-btn{
  font:inherit;font-size:13px;letter-spacing:.06em;text-transform:uppercase;
  padding:11px 20px;border-radius:999px;cursor:pointer;
  transition:background-color .22s ease,color .22s ease,transform .22s ease,border-color .22s ease;
}
.armoni-cookie-btn--accept{background:#cb9a27;border:1px solid #cb9a27;color:#0a0a0a;font-weight:600}
.armoni-cookie-btn--accept:hover{background:#e0af34;border-color:#e0af34;transform:translateY(-1px)}
.armoni-cookie-btn--refuse{background:transparent;border:1px solid #cb9a27;color:#f5f5f5}
.armoni-cookie-btn--refuse:hover{background:rgba(203,154,39,.14);transform:translateY(-1px)}
.armoni-cookie-btn:focus-visible{outline:2px solid #f5d67a;outline-offset:3px}
@media (max-width:640px){
  .armoni-cookie-banner{bottom:0;left:0;transform:none;width:100%;border-radius:16px 16px 0 0;padding:16px}
  .armoni-cookie-banner.is-hidden{transform:translateY(140%)}
  .armoni-cookie-actions{width:100%}
  .armoni-cookie-btn{flex:1 1 46%;text-align:center}
}
</style>
<script>
(function () {
  var banner = document.getElementById('armoni-cookie-banner');
  if (!banner) return;
  var KEY = 'armoni_cookie_choice_v1';
  var saved = null;
  try { saved = localStorage.getItem(KEY); } catch (e) { saved = null; }
  if (saved === 'accept' || saved === 'refuse') { banner.remove(); return; }

  function closeBanner(choice) {
    try { localStorage.setItem(KEY, choice); } catch (e) {}
    document.documentElement.setAttribute('data-cookie-choice', choice);
    banner.classList.add('is-hidden');
    setTimeout(function () { banner.remove(); }, 320);
  }

  banner.querySelectorAll('[data-choice]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var choice = btn.getAttribute('data-choice');
      closeBanner(choice);
      try {
        fetch(banner.dataset.endpoint, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ choice: choice }),
          keepalive: true,
          credentials: 'same-origin'
        }).catch(function () {});
      } catch (e) {}
    });
  });
})();
</script>
HTML;
}

/** Injecte le bandeau juste avant `</body>` (jamais sur les réponses non HTML). */
function cookie_consent_inject(string $html): string
{
    if (stripos($html, '</body>') === false) { return $html; }
    if (strpos($html, 'id="armoni-cookie-banner"') !== false) { return $html; }
    $script = strpos((string)($_SERVER['SCRIPT_NAME'] ?? ''), '/Admins/') !== false;
    if ($script || cookie_consent_done()) { return $html; }
    return str_ireplace('</body>', cookie_consent_html() . "\n</body>", $html);
}
