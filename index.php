<?php

// セッション情報設定 //////////////////////////////////////////////////////////////
// セッション時間設定
$lifetime = 60 * 60 * 24 * 7; // 7日
// サーバ側
ini_set('session.gc_maxlifetime', (string)$lifetime);
// Cookie側
ini_set('session.cookie_lifetime', (string)$lifetime);
session_set_cookie_params([
    'lifetime' => $lifetime,
    'path' => '/',
    'domain' => '', // 必要なら指定
    'secure' => isset($_SERVER['HTTPS']), // httpsならtrue
    'httponly' => true,
    'samesite' => 'Lax', // CSRF対策も考えるなら Lax か Strict
]);
// セッション情報設定終わり //////////////////////////////////////////////////////////////

session_start();

require __DIR__ . '/AltoRouter/AltoRouter.php';
require __DIR__ . '/app/define.php';
require __DIR__ . '/app/config.php';
require __DIR__ . '/app/functions.php';
require __DIR__ . '/model/db.php';
require __DIR__ . "/app/flash.php";

// ルーター設定
$router = new AltoRouter();
$router->setBasePath(BASE_URL);

/**
 * ログインしているならexit
 * @return void
 */
function exit_logined(): void
{
    if (!empty($_SESSION[APP_CODE]['user_id'])) {
        echo "already logined.";
        /*header("Location: " . basePath("/"));*/
        exit;
    }
}

/**
 * ログインしていないならexit
 * @return void
 */
function exit_not_logined(): void
{
    if (empty($_SESSION[APP_CODE]['user_id'])) {
        header("Location: " . basePath("/"));
        exit;
    }

    $pdo = getPDO();
    //guardSession($pdo);
}

// ルート定義 /////////////////////////////////////////////////


// ログインの有無を問わない画面
$router->map('GET', '/callback', function () {

    render('../auth/callback', ['title' => 'callback']);
});
$router->map('GET', '/logout', function () {
    render('../auth/logout', ['title' => 'ログアウト']);
});
$router->map('GET', '/', function () {
    render('top', ['title' => TITLE,'header'=>false]);
});
//


$router->map('GET', '/character', function () {
    render('character', ['title' => '']);
});
$router->map('GET', '/character/[a:uuid]', function ($uuid) {
    render('character', ['title' => '','uuid'=>$uuid]);
});



// ログインしていたら表示できない画面(exit_loginedを呼び出す)
$router->map('GET', '/login', function () {
    exit_logined();
    render('../auth/login', ['title' => 'ログイン']);
});



$match = $router->match();


if ($match && is_callable($match['target'])) {
    call_user_func_array($match['target'], $match['params']);
    // リダイレクトしないときだけトーストを呼び出す
    require_once __DIR__ . "/views/partials/toast.php";
} else {
    header($_SERVER["SERVER_PROTOCOL"] . ' 404 Not Found');
}

