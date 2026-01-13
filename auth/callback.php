<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../model/db.php';
function httpPostFrom(string $url, array $data): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
        CURLOPT_POSTFIELDS => http_build_query($data),
    ]);
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($res === false) {
        throw new RuntimeException('cURL error: ' . curl_error($ch));
    }
    curl_close($ch);

    $json = json_decode($res, true);
    if (!is_array($json))
        $json = ['raw' => $res];

    if ($code < 200 || $code >= 300) {
        throw new RuntimeException("HTTP $code: " . ($json['error_description'] ?? $json['error'] ?? $res));
    }
    return $json;
}

function httpGetJson(string $url, string $bearer): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $bearer],
    ]);
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($res === false) {
        throw new RuntimeException('cURL error: ' . curl_error($ch));
    }
    curl_close($ch);

    $json = json_decode($res, true);
    if (!is_array($json))
        $json = ['raw' => $res];

    if ($code < 200 || $code >= 300) {
        throw new RuntimeException("HTTP $code: " . ($json['message'] ?? $res));
    }
    return $json;
}

function insertUser(array $user)
{
    $pdo = getPDO();
    $discordId = (string) ($user['id'] ?? '');
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE discord_id = ? LIMIT 1");
    $stmt->execute([$discordId]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$u) {
        $ins = $pdo->prepare("INSERT INTO users (discord_id) VALUES (?)");
        $ins->execute([
            $discordId,
            //$user['global_name'] ?? $user['username'] ?? 'DiscordUser',
            //$user['email'] ?? null,
        ]);
        $userId = (int) $pdo->lastInsertId();
    } else {
        $userId = (int) $u['user_id'];
    }

    $_SESSION[APP_CODE]['user_id'] = $userId;
}

// エラーパラメータ処理
if (isset($_GET['error'])) {
    http_response_code(400);
    echo 'OAuth error: ' . htmlspecialchars((string) $_GET['error'], ENT_QUOTES, 'UTF-8');
    exit;
}

// state検証（CSRF対策）
$state = (string) ($_GET['state'] ?? '');
if ($state === '' || !hash_equals($_SESSION[APP_CODE]['oauth2_state'] ?? '', $state)) {
    http_response_code(400);
    echo 'Invalid state';
    exit;
}
unset($_SESSION[APP_CODE]['oauth2_state']);

// code受け取り
$code = (string) ($_GET['code'] ?? '');
if ($code === '') {
    http_response_code(400);
    echo 'Missing code';
    exit;
}

try {
    // 1) code → access_token
    $token = httpPostFrom('https://discord.com/api/oauth2/token', [
        'client_id' => DISCORD_CLIENT_ID,
        'client_secret' => DISCORD_CLIENT_SECRET,
        'grant_type' => 'authorization_code',
        'code' => $code,
        'redirect_uri' => getBaseFullPath().'/callback',
    ]);

    $accessToken = $token['access_token'] ?? null;
    if (!is_string($accessToken) || $accessToken === '') {
        throw new RuntimeException('No access_token');
    }

    // 2) ユーザー情報取得
    $user = httpGetJson('https://discord.com/api/users/@me', $accessToken);

    // 3) ログインセッション確立（必要最低限を保存）
    $_SESSION[APP_CODE]['user'] = [
        'provider' => 'discord',
        'discord_id' => $user['id'] ?? null,
        'username' => $user['username'] ?? null,
        'global_name' => $user['global_name'] ?? null,
        'email' => $user['email'] ?? null,
        'avatar' => $user['avatar'] ?? null,
    ];

    insertUser($user);
    header("Location: " . basePath("/"));
    exit;

} catch (Throwable $e) {
    http_response_code(500);
    echo 'Login failed: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    exit;
}