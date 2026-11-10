<?php
/**
 * tools/create_admin.php — À lancer EN LOCAL : php tools/create_admin.php
 * Ne se connecte à aucune base : il génère le hash du mot de passe, le secret 2FA
 * et affiche l'INSERT SQL à coller dans phpMyAdmin. Aucun mot de passe en clair n'est stocké.
 */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/totp.php';

function ask(string $q, bool $hidden = false): string {
    echo $q;
    if ($hidden && DIRECTORY_SEPARATOR === '/') { shell_exec('stty -echo'); }
    $v = trim((string)fgets(STDIN));
    if ($hidden && DIRECTORY_SEPARATOR === '/') { shell_exec('stty echo'); echo "\n"; }
    return $v;
}

$username = ask('Identifiant admin (lettres/chiffres, 3-50) : ');
if (!preg_match('/^[A-Za-z0-9._-]{3,50}$/', $username)) { exit("Identifiant invalide.\n"); }
$pwd  = ask('Mot de passe (14+ caractères) : ', true);
$errs = password_policy_errors($pwd, $username);
if ($errs) { exit("Mot de passe refusé : " . implode(' ; ', $errs) . "\n"); }
if ($pwd !== ask('Confirmez le mot de passe : ', true)) { exit("Les mots de passe diffèrent.\n"); }

$algo   = defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT;
$hash   = password_hash($pwd, $algo);
$secret = totp_generate_secret();

echo "\n=== 1) Ajoutez ce compte dans votre application d'authentification ===\n";
echo "Saisie manuelle — compte : $username — clé : $secret\n";
echo "ou URI (à transformer en QR code) : " . totp_uri($secret, $username) . "\n";
echo "\n=== 2) Exécutez ce SQL dans phpMyAdmin (une seule fois) ===\n";
printf("INSERT INTO admin_users (username, password_hash, totp_secret, is_active) VALUES (%s, %s, %s, 1);\n",
    "'" . addslashes($username) . "'", "'" . addslashes($hash) . "'", "'" . $secret . "'");
echo "\nConservez la clé 2FA dans un gestionnaire de mots de passe, puis fermez ce terminal.\n";
