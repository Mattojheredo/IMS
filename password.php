<?php
// Sa terminal po gagawa ng password - php password.php

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

function ask(string $label, bool $hidden = false): string {
    echo $label;
    $canHide = $hidden && stripos(PHP_OS, 'WIN') === false;
    if ($canHide) system('stty -echo');
    $v = rtrim((string)fgets(STDIN), "\r\n");
    if ($canHide) { system('stty echo'); echo "\n"; }
    return $v;
}

$user = trim(ask('Username [admin]: ')) ?: 'admin';
$pass = ask('New password (at least 8 characters): ', true);
if (strlen($pass) < 8) { echo "Too short. Nothing was saved.\n"; exit(1); }
if ($pass !== ask('Type the New Password again: ', true)) { echo "Passwords do not match. Nothing was saved.\n"; exit(1); }

$config = ['username' => $user, 'password_hash' => password_hash($pass, PASSWORD_DEFAULT)];
$file = __DIR__ . '/includes/auth-config.php';
file_put_contents($file, "<?php\n// galing sa password.php. Never share or upload this file please!!.\nreturn " . var_export($config, true) . ";\n");
@chmod($file, 0600);

echo "Saved. You can now sign in as \"$user\".\n";