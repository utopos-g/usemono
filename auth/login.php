<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

// CSRF対策（state）
$state = bin2hex(random_bytes(16));
$_SESSION[APP_CODE]['oauth2_state'] = $state;

$params = [
    'client_id' => DISCORD_CLIENT_ID,
    'redirect_uri' => getBaseFullPath().'/callback',
    'response_type' => 'code',
    'scope' => DISCORD_SCOPES,
    'state' => $state,
    'prompt' => 'consent', // 既ログインでも毎回同意画面にしたいなら
];

$authorizeUrl = 'https://discord.com/api/oauth2/authorize?' . http_build_query($params);
header('Location: ' . $authorizeUrl);
exit;