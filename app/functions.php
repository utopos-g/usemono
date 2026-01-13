<?php
///
/// @brief 汎用関数
///

require_once __DIR__ . "/../app/define.php";
require_once __DIR__ . '/../app/config.php';
/**
 * 部分ビューを描画して文字列として返す
 * @param string $path
 * @param array $vars
 * @return bool|string
 */
function view(string $path, array $vars = []): string
{
    extract($vars, EXTR_SKIP);
    ob_start();
    require __DIR__ . '/../views/' . $path . '.php';
    return ob_get_clean();
}

/**
 * レイアウトに流し込んで完成HTMLを出力
 * @param string $viewPath
 * @param bool $visibleHeader
 * @param array $vars
 * @return void
 */
function render(string $viewPath,  array $vars = []): void
{
    $pageCss = $viewPath . '.css';

    // CSSファイル存在チェック
    $cssFile = __DIR__ . '/../css/' . $pageCss;
    if (!file_exists($cssFile)) {
        $pageCss = ''; // 存在しないなら読み込まない
    }

    $isHeaderView = $vars['header'] ?? true;
    $header = $isHeaderView?view('partials/header', $vars):'';
    $content = view($viewPath, $vars);
    $title = $vars['title'] ?? '';
    $id = $vars['id'] ?? '';
    $basePath = $vars['basePath'] ?? '';
    // layout へ渡す変数を用意
    extract(
        [
            'title' => $title,
            'id' => $id,
            'header' => $header,
            'content' => $content,
            'pageCss' => $pageCss,
            'basePath' => $basePath,
        ],
        EXTR_SKIP
    );
    require __DIR__ . '/../views/partials/_layout.php';
}

/**
 * 部分ビュー出力
 * @param string $path
 * @param array $vars
 * @return void
 */
function renderPartials(string $path, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    require __DIR__ . '/../views/' . $path . '.php';
}

/**
 * ベースパス合成
 * @param string $path
 * @return string
 */
function basePath(string $path): string
{
    return htmlspecialchars(BASE_URL . $path);
}


/**
 * フルベースパス取得
 * @return string
 */
function getBaseFullPath(): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        ? 'https'
        : 'http';

    return $scheme . '://' . $_SERVER['HTTP_HOST'] . BASE_URL;
}



// 再帰的にディレクトリを削除する関数
function remove_directory($dir) {
    $files = array_diff(scandir($dir), array('.','..'));
    foreach ($files as $file) {
        // ファイルかディレクトリによって処理を分ける
        if (is_dir("$dir/$file")) {
            // ディレクトリなら再度同じ関数を呼び出す
            remove_directory("$dir/$file");
        } else {
            // ファイルなら削除
            unlink("$dir/$file");
            echo "ファイル:" . $dir . "/" . $file . "を削除n";
        }
    }
    // 指定したディレクトリを削除
    echo "ディレクトリ:" . $dir . "を削除n";
    return rmdir($dir);
}