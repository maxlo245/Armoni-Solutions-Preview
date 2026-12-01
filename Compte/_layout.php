<?php
/**
 * Compte/_layout.php — en-tête et pied communs à l'espace client.
 * Style noir et doré, cohérent avec le bandeau cookies et le logo.
 */
declare(strict_types=1);

/* Acces direct interdit : fichier inclus uniquement. */
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(404);
    exit;
}

function compte_header(string $title, bool $authed = false): void
{
    $home = '../index.php';
    ?><!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($title) ?> — Armoni Solutions</title>
<meta name="robots" content="noindex, nofollow">
<style>
:root{--gold:#cb9a27;--gold-soft:#e0af34;--noir:#0a0a0a;--txt:#f5f5f5;--muted:#a3a3a3;--line:rgba(203,154,39,.35);}
*{box-sizing:border-box}
body{margin:0;background:var(--noir);color:var(--txt);font-family:"Segoe UI",system-ui,-apple-system,sans-serif;line-height:1.55;min-height:100vh;display:flex;flex-direction:column}
a{color:var(--gold)}
header.compte-top{border-bottom:1px solid var(--line);padding:18px 24px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap}
header.compte-top .brand{display:flex;align-items:center;gap:12px;text-decoration:none;color:var(--txt)}
header.compte-top img{height:48px;width:auto;display:block}
header.compte-top .brand span{font-size:13px;letter-spacing:.16em;text-transform:uppercase;color:var(--gold)}
header.compte-top nav{display:flex;gap:18px;font-size:14px;flex-wrap:wrap}
header.compte-top nav a{text-decoration:none;color:var(--txt);opacity:.85}
header.compte-top nav a:hover{opacity:1;color:var(--gold)}
main.compte-main{flex:1;width:100%;max-width:760px;margin:0 auto;padding:40px 20px 60px}
h1{font-size:clamp(22px,3.4vw,30px);margin:0 0 8px;font-weight:600;letter-spacing:-.01em}
.lead{color:var(--muted);margin:0 0 26px;font-size:15px}
.card{background:#111;border:1px solid var(--line);border-radius:16px;padding:26px;box-shadow:0 18px 44px rgba(0,0,0,.45)}
.card + .card{margin-top:18px}
label{display:block;font-size:13px;letter-spacing:.04em;color:var(--muted);margin:16px 0 6px;text-transform:uppercase}
label:first-of-type{margin-top:0}
input[type=text],input[type=email],input[type=password],input[type=tel]{
  width:100%;padding:13px 15px;border-radius:10px;border:1px solid #333;background:#0d0d0d;color:var(--txt);font-size:15px;font-family:inherit}
input:focus{outline:none;border-color:var(--gold);box-shadow:0 0 0 3px rgba(203,154,39,.18)}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:13px 26px;border-radius:999px;font-size:14px;letter-spacing:.06em;text-transform:uppercase;cursor:pointer;border:1px solid var(--gold);background:var(--gold);color:#0a0a0a;font-weight:600;font-family:inherit;transition:background .2s,transform .2s}
.btn:hover{background:var(--gold-soft);transform:translateY(-1px)}
.btn--ghost{background:transparent;color:var(--txt)}
.btn--ghost:hover{background:rgba(203,154,39,.12)}
.btn--danger{background:transparent;border-color:#c0392b;color:#ff8f80}
.btn--danger:hover{background:rgba(192,57,43,.14)}
.btn-row{display:flex;gap:12px;flex-wrap:wrap;align-items:center;margin-top:22px}
.alert{border-radius:10px;padding:13px 16px;font-size:14px;margin-bottom:18px;border:1px solid}
.alert--error{background:rgba(192,57,43,.12);border-color:#c0392b;color:#ffb3a7}
.alert--ok{background:rgba(203,154,39,.12);border-color:var(--gold);color:var(--gold-soft)}
.alert--info{background:#141414;border-color:#333;color:var(--muted)}
.field-error{color:#ff9c8f;font-size:13px;margin-top:6px}
.hint{color:var(--muted);font-size:13px;margin-top:8px}
table{width:100%;border-collapse:collapse;font-size:14px}
th,td{text-align:left;padding:12px 10px;border-bottom:1px solid #1f1f1f;vertical-align:top}
th{font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);font-weight:600}
.badge{display:inline-block;padding:4px 10px;border-radius:999px;font-size:12px;border:1px solid var(--line);color:var(--gold-soft);white-space:nowrap}
.badge--done{border-color:#2e7d32;color:#8fd694}
.empty{color:var(--muted);font-size:14px;text-align:center;padding:26px 0}
footer.compte-foot{border-top:1px solid var(--line);padding:18px 24px;font-size:12px;color:var(--muted);display:flex;gap:16px;flex-wrap:wrap;justify-content:center}
footer.compte-foot a{color:var(--muted);text-decoration:underline;text-underline-offset:3px}
footer.compte-foot a:hover{color:var(--gold)}
@media(max-width:520px){main.compte-main{padding:28px 14px 44px}.card{padding:20px}}
</style>
</head>
<body>
<header class="compte-top">
  <a class="brand" href="<?= e($home) ?>">
    <img src="../images/svg/logo-armoni-carre.svg" alt="Armoni Solutions">
    <span>Espace client</span>
  </a>
  <nav>
    <a href="<?= e($home) ?>">Accueil</a>
    <a href="<?= $authed ? 'index.php' : 'connexion.php' ?>"><?= $authed ? 'Mon espace' : 'Se connecter' ?></a>
    <?php if ($authed): ?><a href="deconnexion.php">Déconnexion</a><?php endif; ?>
  </nav>
</header>
<main class="compte-main">
<?php
}

function compte_footer(): void
{
    ?>
</main>
<footer class="compte-foot">
  <span>© <?= date('Y') ?> Armoni Solutions</span>
  <a href="../Legales/mentions-legales.php">Mentions légales</a>
  <a href="../Legales/Confidentialite.php">Confidentialité</a>
  <a href="../Legales/Cookies.php">Cookies</a>
</footer>
</body>
</html><?php
}

/** Affiche une alerte. */
function compte_alert(string $type, string $message): void
{
    $map = ['error' => 'alert--error', 'ok' => 'alert--ok', 'info' => 'alert--info'];
    $cls = $map[$type] ?? 'alert--info';
    echo '<div class="alert ' . e($cls) . '" role="status">' . e($message) . '</div>';
}
